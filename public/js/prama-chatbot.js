/**
 * PRAMA AI Chatbot — Standalone Alpine Component
 * Registered once via `alpine:init` to avoid fragile inline x-data Blade quoting.
 * Renders all messages safely as typed DOM nodes (ZERO x-html / ZERO innerHTML).
 */
(function () {
    'use strict';

    if (window.__pramaChatbotRegistered) {
        return;
    }
    window.__pramaChatbotRegistered = true;

    const MAX_HISTORY_TURNS = 6;
    const SAFE_RELATIVE_PREFIXES = [
        '/cost-estimator',
        '/ai-estimator',
        '/ai-room-planner',
        '/services',
        '/portfolio',
        '/contact',
        '/consultation',
    ];

    function getSiteLang() {
        return document.documentElement.getAttribute('data-lang') === 'en' ? 'en' : 'id';
    }

    function greetingFor(lang) {
        return lang === 'en'
            ? 'Hello! I am Prama, the virtual assistant of Pratama Design Studio. How can I help you with interior design, cost estimates, or site surveys?'
            : 'Halo! Saya Prama, asisten virtual Pratama Design Studio. Ada yang bisa saya bantu seputar desain interior, estimasi biaya, atau jadwal survei?';
    }

    function isSafeUrl(url) {
        if (!url || typeof url !== 'string') return false;
        const trimmed = url.trim();
        if (/^https?:\/\//i.test(trimmed)) return true;
        return SAFE_RELATIVE_PREFIXES.some(function (prefix) {
            return trimmed === prefix || trimmed.startsWith(prefix + '/') || trimmed.startsWith(prefix + '?');
        });
    }

    /**
     * Parse inline **bold** and [label](url) safely without stripping standalone asterisks
     * (preserves "18 mm", "3,5 m", "3 × 3 m", "Rp3.200.000", percentages, brands, URLs).
     */
    function parseInlineSpans(line) {
        const spans = [];
        const tokenRe = /(\*\*[^*\n]+?\*\*|\[[^\]]+\]\(([^)\s]+)\))/g;
        let lastIndex = 0;
        let match;

        while ((match = tokenRe.exec(line)) !== null) {
            if (match.index > lastIndex) {
                spans.push({ type: 'text', text: line.slice(lastIndex, match.index) });
            }
            const full = match[0];
            if (full.startsWith('**') && full.endsWith('**') && full.length > 4) {
                spans.push({ type: 'bold', text: full.slice(2, -2) });
            } else {
                const linkMatch = /^\[([^\]]+)\]\(([^)\s]+)\)$/.exec(full);
                if (linkMatch && isSafeUrl(linkMatch[2])) {
                    spans.push({ type: 'link', text: linkMatch[1], href: linkMatch[2].trim() });
                } else {
                    spans.push({ type: 'text', text: linkMatch ? linkMatch[1] : full });
                }
            }
            lastIndex = match.index + full.length;
        }

        if (lastIndex < line.length) {
            spans.push({ type: 'text', text: line.slice(lastIndex) });
        }
        return spans.length ? spans : [{ type: 'text', text: line }];
    }

    /**
     * Split jammed inline numbered sequences (e.g. "Intro: 1. One 2. Two") safely
     * while preserving decimals, currency, units, and URLs.
     */
    function normalizeText(raw) {
        let out = String(raw ?? '').replace(/\r\n|\r/g, '\n').trim();
        if (!out) return '';
        return out.split('\n').map(function (line) {
            if (/(?:^|\s)1\.\s+\S+.*?\s2\.\s+\S+/.test(line) && !/https?:\/\//i.test(line)) {
                let expected = 1;
                let result = '';
                let offset = 0;
                const re = /(?:^|(?<=[:.;!?\s]))(\d{1,2})\.\s+(?=[A-Za-z])/g;
                let m;
                while ((m = re.exec(line)) !== null) {
                    const num = parseInt(m[1], 10);
                    const fullStart = m.index;
                    if (num === expected) {
                        const prefix = line.slice(offset, fullStart);
                        if (expected === 1) {
                            const tp = prefix.trimEnd();
                            result += tp ? (tp + '\n\n') : '';
                        } else {
                            result += prefix.trimEnd() + '\n';
                        }
                        result += m[1] + '. ';
                        offset = re.lastIndex;
                        expected++;
                    }
                }
                result += line.slice(offset);
                return result;
            }
            return line;
        }).join('\n');
    }

    function parseBlocks(rawText, role) {
        if (role === 'user') {
            return [{ type: 'plain', text: String(rawText ?? '') }];
        }

        const normalized = normalizeText(rawText);
        if (!normalized) return [];

        const lines = normalized.split('\n');
        const blocks = [];
        let listType = null;
        let listItems = [];
        let paraLines = [];

        function flushPara() {
            if (paraLines.length) {
                blocks.push({ type: 'p', spans: parseInlineSpans(paraLines.join('\n')) });
                paraLines = [];
            }
        }
        function flushList() {
            if (listItems.length) {
                blocks.push({ type: listType, items: listItems });
                listItems = [];
                listType = null;
            }
        }

                for (let i = 0; i < lines.length; i++) {
                    const trimmed = lines[i].trim();
                    if (!trimmed) {
                        flushPara();
                        flushList();
                        continue;
                    }

                    const olMatch = /^(\d{1,2})\.\s+(.+)$/.exec(trimmed);
                    const ulMatch = /^[-•*]\s+(.+)$/.exec(trimmed);

                    if (olMatch) {
                        flushPara();
                        if (listType !== 'ol') {
                            flushList();
                            listType = 'ol';
                        }
                        listItems.push({ num: olMatch[1], spans: parseInlineSpans(olMatch[2]) });
                    } else if (ulMatch) {
                        flushPara();
                        if (listType !== 'ul') {
                            flushList();
                            listType = 'ul';
                        }
                        listItems.push({ spans: parseInlineSpans(ulMatch[1]) });
                    } else {
                        flushList();
                        flushPara();
                        blocks.push({ type: 'p', spans: parseInlineSpans(trimmed) });
                    }
                }
        flushPara();
        flushList();

        return blocks;
    }

    function createPramaChatbot() {
        let langObserver = null;
        let msgSeq = 1;

        return {
            open: false,
            lang: getSiteLang(),
            userInput: '',
            isLoading: false,
            hasUnreadBelow: false,
            liveAnnouncement: '',
            lastFailedMessage: null,
            lastFailedLang: null,
            messages: [],

            init: function () {
                const self = this;
                this.lang = getSiteLang();
                this.resetMessagesOnly();

                langObserver = new MutationObserver(function () {
                    const next = getSiteLang();
                    if (next !== self.lang) {
                        self.lang = next;
                        // Perbarui sapaan awal yang belum dipakai saja; pertahankan riwayat pesan lama sesuai bahasa aslinya
                        if (self.messages.length === 1 && self.messages[0].isGreeting) {
                            self.messages[0].text = greetingFor(next);
                            self.messages[0].blocks = parseBlocks(self.messages[0].text, 'ai');
                        }
                    }
                });
                langObserver.observe(document.documentElement, {
                    attributes: true,
                    attributeFilter: ['data-lang'],
                });
            },

            destroy: function () {
                if (langObserver) {
                    langObserver.disconnect();
                    langObserver = null;
                }
            },

            resetMessagesOnly: function () {
                const text = greetingFor(this.lang);
                this.messages = [{
                    id: msgSeq++,
                    role: 'ai',
                    isGreeting: true,
                    isError: false,
                    text: text,
                    blocks: parseBlocks(text, 'ai'),
                    handover: false,
                    whatsapp_url: null,
                    handover_reason: null,
                    schedule_note: null,
                    source: null,
                    msgLang: this.lang,
                }];
                this.hasUnreadBelow = false;
                this.lastFailedMessage = null;
                this.lastFailedLang = null;
            },

            newConversation: function () {
                if (this.isLoading) return;
                this.resetMessagesOnly();
                this.liveAnnouncement = this.lang === 'en'
                    ? 'Started a new conversation.'
                    : 'Percakapan baru dimulai.';
                this.$nextTick(() => {
                    this.$refs.messageInput?.focus();
                    this.scrollToBottom();
                });
            },

            togglePanel: function () {
                if (this.open) {
                    this.closePanel();
                } else {
                    this.open = true;
                    this.hasUnreadBelow = false;
                    this.$nextTick(() => {
                        this.$refs.messageInput?.focus();
                    });
                }
            },

            closePanel: function () {
                if (!this.open) return;
                this.open = false;
                this.$nextTick(() => {
                    this.$refs.toggleBtn?.focus();
                });
            },

            onKeydown: function (event) {
                if (event.isComposing || event.keyCode === 229) {
                    return;
                }
                if (event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    this.sendMessage();
                }
            },

            resize: function (e) {
                e.target.style.height = 'auto';
                const nextH = Math.min(e.target.scrollHeight, 112);
                e.target.style.height = nextH + 'px';
                e.target.style.overflowY = e.target.scrollHeight > 112 ? 'auto' : 'hidden';
            },

            quickAsk: function (textId, textEn) {
                if (this.isLoading) return;
                this.userInput = (this.lang === 'en' && textEn) ? textEn : textId;
                this.sendMessage();
            },

            buildHistoryPayload: function () {
                // Kecualikan sapaan awal sistem dan bubble error klien agar 6 slot benar-benar riwayat percakapan nyata
                return this.messages
                    .filter(function (m) { return !m.isGreeting && !m.isError; })
                    .slice(-MAX_HISTORY_TURNS)
                    .map(function (m) { return { role: m.role, text: m.text }; });
            },

            isNearBottom: function () {
                const c = this.$refs.chatContainer;
                if (!c) return true;
                return (c.scrollHeight - c.scrollTop - c.clientHeight) < 80;
            },

            handleScroll: function () {
                if (this.isNearBottom()) {
                    this.hasUnreadBelow = false;
                }
            },

            scrollToBottom: function () {
                const c = this.$refs.chatContainer;
                if (c) {
                    c.scrollTop = c.scrollHeight;
                    this.hasUnreadBelow = false;
                }
            },

            scrollToMessageTop: function (msgId, wasNearBottom) {
                if (!wasNearBottom) {
                    this.hasUnreadBelow = true;
                    return;
                }
                const c = this.$refs.chatContainer;
                const el = document.getElementById('prama-msg-' + msgId);
                if (c && el) {
                    const offsetTop = el.offsetTop - c.offsetTop - 10;
                    c.scrollTop = Math.max(0, offsetTop);
                    this.hasUnreadBelow = false;
                } else {
                    this.scrollToBottom();
                }
            },

            sendMessage: async function () {
                if (this.isLoading) return;
                const message = String(this.userInput || '').trim();
                if (!message) return;

                if (this.$refs.messageInput) {
                    this.$refs.messageInput.style.height = 'auto';
                    this.$refs.messageInput.style.overflowY = 'hidden';
                }

                const reqLang = getSiteLang();
                const historyPayload = this.buildHistoryPayload();

                const userMsgId = msgSeq++;
                this.messages.push({
                    id: userMsgId,
                    role: 'user',
                    isGreeting: false,
                    isError: false,
                    text: message,
                    blocks: parseBlocks(message, 'user'),
                    handover: false,
                    whatsapp_url: null,
                    handover_reason: null,
                    schedule_note: null,
                    msgLang: reqLang,
                });

                this.userInput = '';
                this.lastFailedMessage = null;
                this.lastFailedLang = null;

                await this.$nextTick();
                this.scrollToBottom();
                await this.dispatchRequest(message, reqLang, historyPayload, true);
            },

            retryLast: async function () {
                if (this.isLoading || !this.lastFailedMessage) return;
                const retryText = this.lastFailedMessage;
                const retryLang = this.lastFailedLang || getSiteLang();

                // Hapus bubble error terakhir agar tidak menumpuk & tidak menduplikasi pesan pelanggan
                const last = this.messages[this.messages.length - 1];
                if (last && last.isError) {
                    this.messages.pop();
                }

                // Bangun riwayat TANPA menyertakan pesan user terakhir (akan dikirim terpisah sebagai `message`)
                const realTurns = this.messages.filter(function (m) { return !m.isGreeting && !m.isError; });
                const historyWithoutLastUser = realTurns.slice(0, -1).slice(-MAX_HISTORY_TURNS).map(function (m) {
                    return { role: m.role, text: m.text };
                });

                this.lastFailedMessage = null;
                this.lastFailedLang = null;
                await this.dispatchRequest(retryText, retryLang, historyWithoutLastUser, false);
            },

            dispatchRequest: async function (message, reqLang, historyPayload, restoreDraftOnError) {
                const wasNearBottom = this.isNearBottom();
                this.isLoading = true;

                try {
                    const csrfEl = document.querySelector('meta[name="csrf-token"]');
                    const response = await fetch('/chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfEl ? csrfEl.getAttribute('content') : '',
                        },
                        body: JSON.stringify({
                            message: message,
                            lang: reqLang,
                            history: historyPayload,
                        }),
                    });

                    let data = null;
                    try {
                        data = await response.json();
                    } catch (e) {
                        data = null;
                    }

                    const aiMsgId = msgSeq++;
                    if (response.ok && data && typeof data.reply === 'string' && data.reply.trim() !== '') {
                        const replyText = data.reply;
                        this.messages.push({
                            id: aiMsgId,
                            role: 'ai',
                            isGreeting: false,
                            isError: false,
                            text: replyText,
                            blocks: parseBlocks(replyText, 'ai'),
                            handover: Boolean(data.handover),
                            handover_reason: data.handover_reason || null,
                            whatsapp_url: data.whatsapp_url || null,
                            schedule_note: data.schedule_note || null,
                            source: data.source || null,
                            msgLang: reqLang,
                        });
                        this.liveAnnouncement = replyText.slice(0, 260);
                        this.$nextTick(() => this.scrollToMessageTop(aiMsgId, wasNearBottom));
                    } else {
                        const errText = (data && (data.reply || data.error)) || (reqLang === 'en'
                            ? 'Sorry, something went wrong. Please retry or contact our team on WhatsApp.'
                            : 'Maaf, permintaan belum dapat diproses. Silakan coba lagi atau hubungi tim kami via WhatsApp.');
                        this.lastFailedMessage = message;
                        this.lastFailedLang = reqLang;
                        if (restoreDraftOnError && !this.userInput) {
                            this.userInput = message;
                        }
                        this.messages.push({
                            id: aiMsgId,
                            role: 'ai',
                            isGreeting: false,
                            isError: true,
                            text: errText,
                            blocks: parseBlocks(errText, 'ai'),
                            handover: Boolean(data && data.whatsapp_url),
                            handover_reason: (data && data.handover_reason) || null,
                            whatsapp_url: (data && data.whatsapp_url) || null,
                            schedule_note: null,
                            msgLang: reqLang,
                        });
                        this.liveAnnouncement = errText;
                        this.$nextTick(() => this.scrollToMessageTop(aiMsgId, wasNearBottom));
                    }
                } catch (err) {
                    const aiMsgId = msgSeq++;
                    const errText = reqLang === 'en'
                        ? 'Connection lost. Your message draft is preserved — please try again.'
                        : 'Koneksi terputus. Draf pesan Anda tetap tersimpan — silakan coba lagi.';
                    this.lastFailedMessage = message;
                    this.lastFailedLang = reqLang;
                    if (restoreDraftOnError && !this.userInput) {
                        this.userInput = message;
                    }
                    this.messages.push({
                        id: aiMsgId,
                        role: 'ai',
                        isGreeting: false,
                        isError: true,
                        text: errText,
                        blocks: parseBlocks(errText, 'ai'),
                        handover: false,
                        whatsapp_url: null,
                        handover_reason: null,
                        schedule_note: null,
                        msgLang: reqLang,
                    });
                    this.liveAnnouncement = errText;
                    this.$nextTick(() => this.scrollToMessageTop(aiMsgId, wasNearBottom));
                } finally {
                    this.isLoading = false;
                }
            },
        };
    }

    window.pramaChatbot = createPramaChatbot;
    document.addEventListener('alpine:init', function () {
        if (window.Alpine && typeof window.Alpine.data === 'function') {
            window.Alpine.data('pramaChatbot', createPramaChatbot);
        }
    });
})();
