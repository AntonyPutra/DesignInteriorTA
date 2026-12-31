<div id="pramaChatbotWidget"
    x-data="{
        open: false,
        messages: [{
            role: 'ai',
            text: (document.documentElement.getAttribute('data-lang') === 'en')
                ? 'Hello! I am Prama, the virtual assistant of Pratama Design Studio. How can I help you with interior design, cost estimates, or site surveys?'
                : 'Halo! Saya Prama, asisten virtual Pratama Design Studio. Ada yang bisa saya bantu seputar desain interior, estimasi biaya, atau jadwal survei?',
            handover: false,
            whatsapp_url: null,
            handover_reason: null
        }],
        userInput: '',
        isLoading: false,
        currentLang() {
            return document.documentElement.getAttribute('data-lang') === 'en' ? 'en' : 'id';
        },
        resize(e) {
            e.target.style.height = 'auto';
            const nextH = Math.min(e.target.scrollHeight, 112);
            e.target.style.height = nextH + 'px';
            e.target.style.overflowY = e.target.scrollHeight > 112 ? 'auto' : 'hidden';
        },
        quickAsk(textId, textEn) {
            this.userInput = (this.currentLang() === 'en' && textEn) ? textEn : textId;
            this.sendMessage();
        },
        async sendMessage() {
            if (this.userInput.trim() === '') return;

            if (this.$refs.messageInput) {
                this.$refs.messageInput.style.height = 'auto';
            }

            const lang = this.currentLang();
            const message = this.userInput.trim();
            const historyPayload = this.messages.slice(-6).map(m => ({ role: m.role, text: m.text }));

            this.messages.push({ role: 'user', text: message, handover: false, whatsapp_url: null });
            this.userInput = '';
            this.isLoading = true;

            this.$nextTick(() => { this.scrollToBottom() });

            try {
                const response = await fetch('/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content')
                    },
                    body: JSON.stringify({
                        message: message,
                        lang: lang,
                        history: historyPayload
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    this.messages.push({
                        role: 'ai',
                        text: data.reply,
                        handover: Boolean(data.handover),
                        handover_reason: data.handover_reason || null,
                        whatsapp_url: data.whatsapp_url || null
                    });
                } else {
                    this.messages.push({
                        role: 'ai',
                        text: data.reply || data.error || (lang === 'en' ? 'Sorry, something went wrong. You can reach our admin directly on WhatsApp.' : 'Maaf, terjadi kesalahan. Anda dapat menghubungi admin langsung via WhatsApp.'),
                        handover: Boolean(data.whatsapp_url),
                        whatsapp_url: data.whatsapp_url || null
                    });
                }
            } catch (error) {
                this.messages.push({
                    role: 'ai',
                    text: lang === 'en' ? 'Connection lost. Please try again.' : 'Koneksi terputus. Silakan coba lagi.',
                    handover: false,
                    whatsapp_url: null
                });
            } finally {
                this.isLoading = false;
                this.$nextTick(() => { this.scrollToBottom() });
            }
        },
        scrollToBottom() {
            const container = this.$refs.chatContainer;
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        },
        formatMessage(text) {
            if (!text) return '';
            const escaped = String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
            return escaped
                .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                .replace(/\n/g, '<br>');
        }
    }"
    :class="{ 'is-open': open }"
    class="prama-chatbot-widget">

    <!-- Toggle Button -->
    <button @click="open = !open"
        class="prama-chat-toggle"
        aria-label="Tanya Prama AI">
        <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <!-- Chat Box -->
    <div x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="prama-chat-box"
        style="display: none;">

        <!-- Header -->
        <div class="prama-chat-header">
            <div class="flex items-center gap-3">
                <div class="prama-chat-logo">
                    <img src="{{ asset('assets/images/logo-mark.png') }}" alt="Prama AI"
                        class="w-full h-full object-contain">
                </div>
                <div>
                    <h3 class="font-bold text-sm tracking-wide leading-tight" style="color: #ffffff; margin: 0;">Prama AI</h3>
                    <p class="text-[11px] flex items-center gap-1.5" style="color: rgba(255,255,255,0.72); margin: 2px 0 0;">
                        <span style="display:inline-block; width:7px; height:7px; border-radius:999px; background:#4ade80;"></span>
                        <span data-i18n="chat.subtitle">Asisten Studio Pratama</span>
                    </p>
                </div>
            </div>
            <button @click="open = false" class="prama-chat-close" aria-label="Tutup Chat">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <!-- Messages -->
        <div x-ref="chatContainer" class="flex-1 p-4 overflow-y-auto flex flex-col gap-3"
            style="background-color: var(--paper);">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.role === 'user' ? 'self-end' : 'self-start'"
                     :style="msg.role === 'user' ? 'max-width: 82%;' : 'max-width: 86%;'"
                     class="flex flex-col gap-1.5">
                    <div :style="msg.role === 'user' 
                            ? 'background-color: var(--accent); color: #fff; border-radius: 16px 16px 4px 16px; padding: 10px 14px;' 
                            : 'background-color: var(--card-bg); border: 1px solid var(--card-border); color: var(--text-heading); border-radius: 16px 16px 16px 4px; padding: 10px 14px;'"
                        class="shadow-sm text-sm leading-relaxed" x-html="formatMessage(msg.text)">
                    </div>
                    <template x-if="msg.role === 'ai' && msg.handover && msg.whatsapp_url">
                        <div class="p-2.5 rounded-xl border flex flex-col gap-1.5"
                             style="background-color: rgba(37, 211, 102, 0.08); border-color: rgba(37, 211, 102, 0.30);">
                            <span x-show="msg.handover_reason" class="text-[11px] font-medium leading-tight"
                                  style="color: var(--text-lead);" x-text="msg.handover_reason"></span>
                            <a :href="msg.whatsapp_url" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold text-white transition-opacity hover:opacity-90"
                               style="background-color: #25D366; text-decoration: none;">
                                <i class="fab fa-whatsapp text-sm"></i>
                                <span x-text="currentLang() === 'en' ? 'Contact Pratama Team on WhatsApp' : 'Hubungi Tim Pratama via WhatsApp'"></span>
                            </a>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Quick Topic Chips (shown before first user message) -->
            <div x-show="messages.length === 1 && !isLoading" class="flex flex-wrap gap-1.5 mt-1">
                <button type="button" @click="quickAsk('Berapa kisaran biaya desain interior per meter?', 'What is the estimated interior design cost per meter?')" class="prama-chat-chip" data-i18n="chat.chip_cost">Kisaran Biaya</button>
                <button type="button" @click="quickAsk('Bagaimana alur kerja & jadwal survei lokasi?', 'How does the project workflow & site survey schedule work?')" class="prama-chat-chip" data-i18n="chat.chip_survey">Alur &amp; Survei</button>
                <button type="button" @click="quickAsk('Material apa yang dipakai untuk kitchen set?', 'What materials do you use for custom kitchen sets?')" class="prama-chat-chip" data-i18n="chat.chip_material">Material Workshop</button>
            </div>

            <div x-show="isLoading" class="self-start shadow-sm text-sm"
                style="background-color: var(--card-bg); border: 1px solid var(--card-border); color: var(--ink); border-radius: 16px 16px 16px 4px; padding: 12px 16px;">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full animate-bounce" style="background-color: var(--accent);"></span>
                    <span class="w-2 h-2 rounded-full animate-bounce"
                        style="background-color: var(--accent); animation-delay: 0.2s"></span>
                    <span class="w-2 h-2 rounded-full animate-bounce"
                        style="background-color: var(--accent); animation-delay: 0.4s"></span>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="prama-chat-input-bar">
            <form @submit.prevent="sendMessage" class="prama-chat-form">
                <textarea x-ref="messageInput" x-model="userInput"
                    placeholder="Tanya biaya, desain, atau survei..." data-i18n-placeholder="chat.placeholder" @input="resize"
                    @keydown.enter.prevent="if(!$event.shiftKey && userInput.trim() !== '') { sendMessage() }" rows="1"
                    class="prama-chat-textarea"
                    :disabled="isLoading"></textarea>
                <button type="submit" :disabled="isLoading || userInput.trim() === ''"
                    class="prama-chat-send" title="Kirim Pesan" aria-label="Kirim Pesan">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>