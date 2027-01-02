<script src="{{ asset('js/prama-chatbot.js') }}?v={{ file_exists(public_path('js/prama-chatbot.js')) ? filemtime(public_path('js/prama-chatbot.js')) : time() }}"></script>

<div id="pramaChatbotWidget"
    x-data="pramaChatbot"
    @keydown.escape.window="if (open) closePanel()"
    :class="{ 'is-open': open }"
    class="prama-chatbot-widget">

    <!-- Screen-reader live announcer (announces each new AI reply once) -->
    <div class="sr-only" aria-live="polite" aria-atomic="true" x-text="liveAnnouncement"></div>

    <!-- Toggle Button -->
    <button type="button"
        x-ref="toggleBtn"
        id="pramaChatToggleBtn"
        @click="togglePanel"
        :aria-expanded="open.toString()"
        aria-controls="pramaChatPanel"
        :aria-label="lang === 'en' ? (open ? 'Close Prama AI chat' : 'Open Prama AI chat') : (open ? 'Tutup obrolan Prama AI' : 'Buka obrolan Prama AI')"
        class="prama-chat-toggle">
        <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="none" viewBox="0 0 24 24"
            stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="none" viewBox="0 0 24 24"
            stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <!-- Chat Box -->
    <div id="pramaChatPanel"
        role="dialog"
        aria-modal="false"
        :aria-label="lang === 'en' ? 'Prama AI Assistant' : 'Asisten Virtual Prama AI'"
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="prama-chat-box"
        style="display: none;">

        <!-- Header -->
        <div class="prama-chat-header">
            <div class="flex items-center gap-3 min-w-0">
                <div class="prama-chat-logo">
                    <img src="{{ asset('assets/images/logo-mark.png') }}" alt="Pratama Design Studio"
                        class="w-full h-full object-contain">
                </div>
                <div class="min-w-0">
                    <h3 class="font-bold text-sm tracking-wide leading-tight truncate" style="color: #ffffff; margin: 0;">Prama AI</h3>
                    <p class="text-[11px] truncate" style="color: rgba(255,255,255,0.76); margin: 2px 0 0;"
                       x-text="lang === 'en' ? 'Pratama Studio Virtual Assistant' : 'Asisten Virtual Studio Pratama'"></p>
                </div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <button type="button"
                    @click="newConversation"
                    :disabled="isLoading || messages.length <= 1"
                    class="prama-chat-header-btn"
                    :title="lang === 'en' ? 'New conversation' : 'Percakapan baru'"
                    :aria-label="lang === 'en' ? 'Start new conversation' : 'Mulai percakapan baru'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                    </svg>
                </button>
                <button type="button"
                    @click="closePanel"
                    class="prama-chat-close"
                    :aria-label="lang === 'en' ? 'Close chat' : 'Tutup obrolan'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Messages -->
        <div class="prama-chat-body">
            <div x-ref="chatContainer"
                @scroll.passive="handleScroll"
                role="log"
                aria-relevant="additions"
                class="p-4 flex flex-col gap-3 prama-chat-scroll"
                style="background-color: var(--paper);">

                <template x-for="msg in messages" :key="msg.id">
                    <div :id="'prama-msg-' + msg.id"
                         :class="msg.role === 'user' ? 'self-end' : 'self-start'"
                         :style="msg.role === 'user' ? 'max-width: 84%;' : 'max-width: 90%;'"
                         class="flex flex-col gap-1.5">

                        <!-- Message Bubble (safe declarative Alpine text nodes) -->
                        <div :class="msg.role === 'user' ? 'prama-bubble-user' : (msg.isError ? 'prama-bubble-error' : 'prama-bubble-ai')"
                             class="shadow-sm text-[13px] leading-relaxed prama-msg-content">
                            <template x-for="(blk, bi) in msg.blocks" :key="bi">
                                <div>
                                    <template x-if="blk.type === 'plain'">
                                        <p class="whitespace-pre-wrap m-0" x-text="blk.text"></p>
                                    </template>
                                    <template x-if="blk.type === 'p'">
                                        <p class="prama-msg-p whitespace-pre-line"><template x-for="(sp, si) in blk.spans" :key="si"><span><span x-show="sp.type === 'text'" x-text="sp.text"></span><strong x-show="sp.type === 'bold'" x-text="sp.text"></strong><a x-show="sp.type === 'link'" :href="sp.href" class="prama-msg-link" x-text="sp.text"></a></span></template></p>
                                    </template>
                                    <template x-if="blk.type === 'ol'">
                                        <ol class="prama-msg-ol">
                                            <template x-for="(item, li) in blk.items" :key="li">
                                                <li class="prama-msg-li"><span class="prama-msg-num" x-text="item.num + '.'"></span><span><template x-for="(sp, si) in item.spans" :key="si"><span><span x-show="sp.type === 'text'" x-text="sp.text"></span><strong x-show="sp.type === 'bold'" x-text="sp.text"></strong><a x-show="sp.type === 'link'" :href="sp.href" class="prama-msg-link" x-text="sp.text"></a></span></template></span></li>
                                            </template>
                                        </ol>
                                    </template>
                                    <template x-if="blk.type === 'ul'">
                                        <ul class="prama-msg-ul">
                                            <template x-for="(item, li) in blk.items" :key="li">
                                                <li class="prama-msg-li"><span class="prama-msg-bullet">&bull;</span><span><template x-for="(sp, si) in item.spans" :key="si"><span><span x-show="sp.type === 'text'" x-text="sp.text"></span><strong x-show="sp.type === 'bold'" x-text="sp.text"></strong><a x-show="sp.type === 'link'" :href="sp.href" class="prama-msg-link" x-text="sp.text"></a></span></template></span></li>
                                            </template>
                                        </ul>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- Retry Button on Error -->
                        <template x-if="msg.isError && lastFailedMessage">
                            <button type="button"
                                @click="retryLast"
                                :disabled="isLoading"
                                class="prama-chat-retry-btn">
                                <span x-text="msg.msgLang === 'en' ? 'Retry last message' : 'Coba kirim ulang'"></span>
                            </button>
                        </template>

                        <!-- Validated WhatsApp Consultation Handover Card -->
                        <template x-if="msg.role === 'ai' && msg.handover && msg.whatsapp_url">
                            <div class="prama-wa-card">
                                <span x-show="msg.handover_reason" class="text-[11px] font-semibold leading-tight"
                                      style="color: var(--text-heading);" x-text="msg.handover_reason"></span>
                                <a :href="msg.whatsapp_url" target="_blank" rel="noopener noreferrer"
                                   class="prama-wa-btn">
                                    <i class="fab fa-whatsapp text-sm" aria-hidden="true"></i>
                                    <span x-text="msg.msgLang === 'en' ? 'Consult Admin on WhatsApp' : 'Hubungi Tim Pratama via WhatsApp'"></span>
                                </a>
                                <span x-show="msg.schedule_note" class="text-[10.5px] leading-snug"
                                      style="color: var(--muted);" x-text="msg.schedule_note"></span>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Quick Topic Chips (shown before first user message) -->
                <div x-show="messages.length === 1 && !isLoading" class="flex flex-wrap gap-1.5 mt-1">
                    <button type="button"
                        @click="quickAsk('Berapa kisaran biaya desain interior per meter?', 'What is the estimated interior design cost per meter?')"
                        class="prama-chat-chip"
                        x-text="lang === 'en' ? 'Cost Range' : 'Kisaran Biaya'"></button>
                    <button type="button"
                        @click="quickAsk('Bagaimana alur kerja dan jadwal survei lokasi?', 'How does the project workflow & site survey schedule work?')"
                        class="prama-chat-chip"
                        x-text="lang === 'en' ? 'Workflow & Survey' : 'Alur & Survei'"></button>
                    <button type="button"
                        @click="quickAsk('Material apa yang dipakai untuk kitchen set?', 'What materials do you use for custom kitchen sets?')"
                        class="prama-chat-chip"
                        x-text="lang === 'en' ? 'Workshop Materials' : 'Material Workshop'"></button>
                </div>

                <!-- Typing Indicator -->
                <div x-show="isLoading" class="self-start prama-bubble-ai shadow-sm" style="display: none;">
                    <div class="flex items-center gap-2 text-xs" style="color: var(--muted);">
                        <span class="flex items-center gap-1" aria-hidden="true">
                            <span class="w-1.5 h-1.5 rounded-full animate-bounce" style="background-color: var(--accent);"></span>
                            <span class="w-1.5 h-1.5 rounded-full animate-bounce" style="background-color: var(--accent); animation-delay: 0.15s"></span>
                            <span class="w-1.5 h-1.5 rounded-full animate-bounce" style="background-color: var(--accent); animation-delay: 0.3s"></span>
                        </span>
                        <span x-text="lang === 'en' ? 'Prama is typing...' : 'Prama sedang mengetik...'"></span>
                    </div>
                </div>
            </div>

            <!-- Unread Message Below Pill (when reading older messages) -->
            <button type="button"
                x-show="hasUnreadBelow"
                @click="scrollToBottom"
                class="prama-new-msg-pill"
                style="display: none;">
                <span x-text="lang === 'en' ? 'New message ↓' : 'Pesan baru ↓'"></span>
            </button>
        </div>

        <!-- Input Area -->
        <div class="prama-chat-input-bar">
            <form @submit.prevent="sendMessage" class="prama-chat-form">
                <textarea x-ref="messageInput"
                    x-model="userInput"
                    :placeholder="lang === 'en' ? 'Ask about pricing, design, or survey...' : 'Tanya biaya, desain, atau survei...'"
                    @input="resize"
                    @keydown="onKeydown"
                    rows="1"
                    class="prama-chat-textarea"
                    :aria-label="lang === 'en' ? 'Type your message' : 'Ketik pesan Anda'"
                    :disabled="isLoading"></textarea>
                <button type="submit"
                    :disabled="isLoading || userInput.trim() === ''"
                    class="prama-chat-send"
                    :title="lang === 'en' ? 'Send message' : 'Kirim pesan'"
                    :aria-label="lang === 'en' ? 'Send message' : 'Kirim pesan'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>
