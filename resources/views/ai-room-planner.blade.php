@extends('layouts.app')

@section('title', 'AI Room Planner — Perencanaan Tata Ruang & Konsep Studio')
@section('meta_description', 'Rencanakan tata ruang, zonasi ergonomi, palet material, dan referensi portofolio sesuai Design Thinking khas Principal Pratama Design Studio.')

@section('content')

    <x-subpage-hero
        title="AI Room Planner"
        title-key="planner.page_title"
        eyebrow="Design Thinking & Gaya Studio"
        eyebrow-key="planner.page_eyebrow"
        description="Masukkan dimensi dan kebutuhan ruangan Anda. AI kami menganalisis sirkulasi, zonasi ruang, palet material workshop, dan mencocokkannya dengan referensi proyek nyata Pratama Design Studio."
        desc-key="planner.page_desc"
        :breadcrumbs="['AI Room Planner' => '']"
        image-keyword="living">
        <div class="est-mode-tabs">
            <a href="{{ route('estimator.index') }}" class="est-mode-tab">
                <i class="fas fa-calculator"></i>
                <span data-i18n="est.tab_std">Kalkulator Standar</span>
            </a>
            <a href="{{ route('ai-estimator.index') }}" class="est-mode-tab">
                <i class="fas fa-magic text-amber-300"></i>
                <span data-i18n="est.tab_ai">AI Smart Estimator</span>
            </a>
            <a href="{{ route('ai-room-planner.index') }}" class="est-mode-tab is-active">
                <i class="fas fa-drafting-compass"></i>
                <span data-i18n="planner.tab_planner">AI Room Planner</span>
            </a>
        </div>
    </x-subpage-hero>

    <section class="py-14 lg:py-20" style="background-color: var(--paper); min-height: 700px;">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            {{-- Planner Input Card --}}
            <div class="border transition-all duration-300"
                 style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow); border-radius: 22px; overflow: hidden;">

                {{-- Card Header --}}
                <div class="flex items-center justify-between" style="background-color: var(--brown-deep); padding: 22px 30px;">
                    <div class="flex items-center gap-3.5">
                        <div class="flex items-center justify-center text-white shrink-0"
                             style="width: 44px; height: 44px; border-radius: 12px; background-color: var(--accent);">
                            <i class="fas fa-compass text-base"></i>
                        </div>
                        <div>
                            <h2 class="font-display font-semibold text-lg sm:text-xl tracking-wide leading-tight text-white" data-i18n="planner.card_title">
                                Analisis Tata Ruang &amp; Konsep Studio
                            </h2>
                            <p class="text-[11px] mt-0.5 text-white/70" data-i18n="planner.card_sub">
                                Berbasis Design Thinking Principal Pratama Design Studio &amp; 9Router AI
                            </p>
                        </div>
                    </div>
                    <span class="text-[11px] font-medium hidden sm:inline-flex items-center gap-1.5"
                          style="padding: 6px 14px; border-radius: 999px; color: #f7c78f; border: 1px solid rgba(247, 199, 143, 0.32); background: rgba(247, 199, 143, 0.10);">
                        <i class="fas fa-layer-group text-[10px]"></i>
                        <span data-i18n="planner.badge_studio">Studio Signature</span>
                    </span>
                </div>

                <form id="room-planner-form" class="p-6 sm:p-8 space-y-6">
                    @csrf

                    {{-- Quick Scenario Chips --}}
                    <div class="pb-5 border-b" style="border-color: var(--line);">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-1.5" style="color: var(--text-heading);">
                                <i class="fas fa-bolt" style="color: var(--accent);"></i>
                                <span data-i18n="planner.presets_title">Contoh Skenario Ruangan</span>
                            </span>
                            <span class="text-[11px]" style="color: var(--muted);" data-i18n="planner.presets_hint">Klik untuk mengisi cepat</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <button type="button" class="planner-preset ai-preset-card"
                                data-room="Living Room" data-length="5" data-width="4" data-area="20" data-style="Japandi Modern"
                                data-needs="Ruang keluarga menyatu dengan area TV dan sudut baca, butuh banyak hidden storage agar tetap rapi untuk keluarga muda.">
                                <span class="ai-preset-icon"><i class="fas fa-couch"></i></span>
                                <div class="min-w-0 flex-1 text-left">
                                    <div class="font-semibold text-xs truncate" style="color: var(--text-heading);">Living Room 5×4m</div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);">Japandi · 20 m²</p>
                                </div>
                            </button>
                            <button type="button" class="planner-preset ai-preset-card"
                                data-room="Kitchen Set & Pantry" data-length="3.5" data-width="3" data-area="10.5" data-style="Modern Minimalist"
                                data-needs="Dapur bentuk L dengan meja sarapan ringkas, sirkulasi nyaman untuk 2 orang memasak bersamaan.">
                                <span class="ai-preset-icon"><i class="fas fa-utensils"></i></span>
                                <div class="min-w-0 flex-1 text-left">
                                    <div class="font-semibold text-xs truncate" style="color: var(--text-heading);">Kitchen L-Shape 3.5×3m</div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);">Minimalist · 10.5 m²</p>
                                </div>
                            </button>
                            <button type="button" class="planner-preset ai-preset-card"
                                data-room="Home Office / Studio" data-length="4" data-width="3" data-area="12" data-style="Warm Luxury Modern"
                                data-needs="Ruang kerja eksekutif di rumah dengan rak buku built-in, pencahayaan video call yang bagus, dan sudut santai.">
                                <span class="ai-preset-icon"><i class="fas fa-laptop-house"></i></span>
                                <div class="min-w-0 flex-1 text-left">
                                    <div class="font-semibold text-xs truncate" style="color: var(--text-heading);">Home Office 4×3m</div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);">Warm Luxury · 12 m²</p>
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- Room & Style Dropdowns --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);" data-i18n="planner.lbl_room">
                                Tipe Ruangan *
                            </label>
                            <div class="est-dropdown-wrap planner-custom-dd" data-target="planner-room">
                                <select id="planner-room" name="room_type" class="sr-only" required>
                                    <option value="Living Room">Living Room / Ruang Keluarga</option>
                                    <option value="Kitchen Set & Pantry">Kitchen Set &amp; Pantry</option>
                                    <option value="Master Bedroom">Master Bedroom / Kamar Tidur</option>
                                    <option value="Home Office / Studio">Home Office / Ruang Kerja</option>
                                    <option value="F&B / Cafe">F&amp;B / Cafe / Restoran</option>
                                    <option value="Office & Reception">Office &amp; Reception</option>
                                </select>
                                <button type="button" class="est-dropdown-trigger" aria-haspopup="listbox" aria-expanded="false">
                                    <span class="planner-dd-label truncate">Living Room / Ruang Keluarga</span>
                                    <i class="fas fa-chevron-down est-dropdown-chevron"></i>
                                </button>
                                <div class="est-dropdown-menu" role="listbox"></div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);" data-i18n="planner.lbl_style">
                                Arah Gaya Desain
                            </label>
                            <div class="est-dropdown-wrap planner-custom-dd" data-target="planner-style">
                                <select id="planner-style" name="style" class="sr-only">
                                    <option value="Japandi Modern">Japandi Modern (Warm Wood &amp; Calm)</option>
                                    <option value="Warm Luxury Modern">Warm Luxury Modern (Signature Pratama)</option>
                                    <option value="Modern Minimalist">Modern Minimalist (Clean &amp; Timeless)</option>
                                    <option value="Industrial Contemporary">Industrial Contemporary</option>
                                    <option value="Classic Modern">Classic Modern (Elegant Molding)</option>
                                </select>
                                <button type="button" class="est-dropdown-trigger" aria-haspopup="listbox" aria-expanded="false">
                                    <span class="planner-dd-label truncate">Japandi Modern (Warm Wood &amp; Calm)</span>
                                    <i class="fas fa-chevron-down est-dropdown-chevron"></i>
                                </button>
                                <div class="est-dropdown-menu" role="listbox"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Dimensions Row --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label for="planner-length" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);" data-i18n="planner.lbl_length">
                                Panjang (meter)
                            </label>
                            <input type="number" id="planner-length" name="length" step="0.1" min="0.5" max="150" value="4"
                                   class="w-full px-4 py-3 rounded-xl border text-sm transition-all focus:outline-none"
                                   style="background-color: var(--paper); border-color: var(--line); color: var(--text-heading);">
                        </div>
                        <div>
                            <label for="planner-width" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);" data-i18n="planner.lbl_width">
                                Lebar (meter)
                            </label>
                            <input type="number" id="planner-width" name="width" step="0.1" min="0.5" max="150" value="3.5"
                                   class="w-full px-4 py-3 rounded-xl border text-sm transition-all focus:outline-none"
                                   style="background-color: var(--paper); border-color: var(--line); color: var(--text-heading);">
                        </div>
                        <div>
                            <label for="planner-area" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);" data-i18n="planner.lbl_area">
                                Total Luas (m²) *
                            </label>
                            <input type="number" id="planner-area" name="area" step="0.1" min="1" max="2500" value="14" required
                                   class="w-full px-4 py-3 rounded-xl border text-sm font-semibold transition-all focus:outline-none"
                                   style="background-color: var(--paper); border-color: var(--accent); color: var(--accent);">
                        </div>
                    </div>

                    {{-- Needs Textarea --}}
                    <div>
                        <label for="planner-needs" class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);" data-i18n="planner.lbl_needs">
                            Kebutuhan Aktivitas &amp; Catatan Ruang (Opsional)
                        </label>
                        <textarea id="planner-needs" name="needs" rows="3"
                            placeholder="Ceritakan aktivitas utama, jumlah pengguna, posisi jendela/pintu, atau barang yang wajib ada..."
                            data-i18n-placeholder="planner.ph_needs"
                            class="w-full px-4 py-3 rounded-xl border text-sm leading-relaxed transition-all focus:outline-none"
                            style="background-color: var(--paper); border-color: var(--line); color: var(--text-heading);"></textarea>
                    </div>

                    {{-- Submit Button --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-2">
                        <p class="text-xs flex items-center gap-2" style="color: var(--muted);">
                            <i class="fas fa-info-circle" style="color: var(--accent);"></i>
                            <span data-i18n="planner.hint_note">Hasil mencakup zonasi ruang, panduan sirkulasi, material, dan referensi portofolio nyata.</span>
                        </p>
                        <button type="submit" id="btn-generate-plan"
                            class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-2xl text-xs font-bold uppercase tracking-wider text-white transition-all hover:scale-[1.02] shadow-md cursor-pointer shrink-0"
                            style="background-color: var(--accent);">
                            <i class="fas fa-magic text-sm"></i>
                            <span data-i18n="planner.btn_submit">Analisis Tata Ruang AI</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Loading Indicator --}}
            <div id="planner-loading" class="hidden p-10 rounded-2xl border text-center space-y-3"
                 style="background-color: var(--card-bg); border-color: var(--card-border);">
                <div class="w-12 h-12 rounded-2xl mx-auto flex items-center justify-center text-white animate-pulse"
                     style="background-color: var(--accent);">
                    <i class="fas fa-drafting-compass text-lg"></i>
                </div>
                <h3 class="font-display text-xl font-semibold" style="color: var(--text-heading);" data-i18n="planner.loading_title">
                    Menyusun Konsep &amp; Zonasi Ruang...
                </h3>
                <p class="text-xs max-w-md mx-auto" style="color: var(--muted);" data-i18n="planner.loading_desc">
                    AI sedang menganalisis dimensi, ergonomi sirkulasi, dan mencocokkan karya terbaik dari portofolio Pratama Design Studio.
                </p>
            </div>

            {{-- Result Section --}}
            <div id="planner-result" class="hidden space-y-8 fade-up">

                {{-- Concept Summary Card --}}
                <div class="border overflow-hidden"
                     style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow); border-radius: 22px;">
                    <div class="p-6 sm:p-8 text-white" style="background-color: var(--accent);">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/85" data-i18n="planner.res_eyebrow">
                                Rekomendasi Tata Ruang &amp; Konsep Studio
                            </span>
                            <span id="plan-source-badge" class="text-[10px] font-semibold px-3 py-1 rounded-full bg-white/15 text-white border border-white/20">
                                9Router AI · Design Thinking
                            </span>
                        </div>
                        <h2 id="plan-concept-title" class="font-display text-2xl sm:text-3xl font-bold text-white leading-snug">-</h2>
                        <p id="plan-summary" class="text-sm text-white/90 mt-3 leading-relaxed">-</p>
                    </div>

                    <div class="p-6 sm:p-8 space-y-8">
                        {{-- Spatial Zones --}}
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider mb-4 flex items-center gap-2" style="color: var(--text-heading);">
                                <i class="fas fa-th-large" style="color: var(--accent);"></i>
                                <span data-i18n="planner.res_zones">Pembagian Zona &amp; Tata Ruang (Spatial Zoning)</span>
                            </h3>
                            <div id="plan-zones-grid" class="grid grid-cols-1 md:grid-cols-3 gap-4"></div>
                        </div>

                        {{-- Material Palette & Ergonomic Tips --}}
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="p-5 rounded-2xl border space-y-3.5" style="background-color: var(--paper); border-color: var(--line);">
                                <h3 class="text-xs font-bold uppercase tracking-wider flex items-center gap-2" style="color: var(--text-heading);">
                                    <i class="fas fa-palette" style="color: var(--accent);"></i>
                                    <span data-i18n="planner.res_materials">Palet Material &amp; Pencahayaan Studio</span>
                                </h3>
                                <div id="plan-materials-list" class="space-y-2.5 text-xs"></div>
                            </div>

                            <div class="p-5 rounded-2xl border space-y-3.5" style="background-color: var(--paper); border-color: var(--line);">
                                <h3 class="text-xs font-bold uppercase tracking-wider flex items-center gap-2" style="color: var(--text-heading);">
                                    <i class="fas fa-ruler-combined" style="color: var(--accent);"></i>
                                    <span data-i18n="planner.res_tips">Panduan Ergonomi &amp; Sirkulasi</span>
                                </h3>
                                <ul id="plan-tips-list" class="space-y-2.5 text-xs leading-relaxed" style="color: var(--text-lead);"></ul>
                            </div>
                        </div>

                        {{-- Furniture Checklist --}}
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider mb-3.5 flex items-center gap-2" style="color: var(--text-heading);">
                                <i class="fas fa-chair" style="color: var(--accent);"></i>
                                <span data-i18n="planner.res_furniture">Rekomendasi Furnitur &amp; Penempatan</span>
                            </h3>
                            <div class="rounded-2xl overflow-hidden border" style="border-color: var(--line);">
                                <table class="w-full text-xs text-left">
                                    <thead class="uppercase tracking-wider text-[10px]" style="background-color: var(--paper); color: var(--text-heading);">
                                        <tr>
                                            <th class="px-4 py-3 border-b" style="border-color: var(--line);" data-i18n="planner.col_item">Item Furnitur</th>
                                            <th class="px-4 py-3 border-b" style="border-color: var(--line);" data-i18n="planner.col_dim">Dimensi Ideal</th>
                                            <th class="px-4 py-3 border-b" style="border-color: var(--line);" data-i18n="planner.col_place">Posisi Penempatan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="plan-furniture-body" class="divide-y" style="divide-color: var(--line);"></tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Budget Note --}}
                        <div class="p-4 rounded-2xl border flex items-start gap-3"
                             style="background-color: rgba(181, 91, 72, 0.07); border-color: rgba(181, 91, 72, 0.25);">
                            <i class="fas fa-coins text-sm mt-0.5 shrink-0" style="color: var(--accent);"></i>
                            <div class="text-xs leading-relaxed" style="color: var(--text-lead);" id="plan-budget-note">-</div>
                        </div>

                        {{-- CTA Actions --}}
                        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                            <a href="{{ route('estimator.index') }}"
                               class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl text-xs font-semibold uppercase tracking-wider border transition-all hover:scale-105"
                               style="border-color: var(--accent); color: var(--accent);">
                                <i class="fas fa-calculator"></i>
                                <span data-i18n="planner.cta_estimator">Simulasikan Biaya di Cost Estimator</span>
                            </a>
                            <a id="btn-planner-wa" href="https://wa.me/{{ $adminWa }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl text-xs font-semibold uppercase tracking-wider text-white transition-all hover:scale-105 shadow-md"
                               style="background-color: #25D366;">
                                <i class="fab fa-whatsapp text-base"></i>
                                <span data-i18n="planner.cta_wa">Diskusikan Layout Ini via WhatsApp</span>
                            </a>
                            <a href="{{ route('consultation.create') }}"
                               class="consult-button trigger-contact-modal inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl text-xs font-semibold uppercase tracking-wider text-white transition-all hover:scale-105 shadow-md"
                               style="background-color: var(--accent);">
                                <i class="fas fa-calendar-check"></i>
                                <span data-i18n="planner.cta_consult">Jadwalkan Survei Gratis</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Matched Studio Portfolio References --}}
                <div id="planner-portfolios-wrap" class="hidden space-y-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-[0.18em]" style="color: var(--accent);" data-i18n="planner.ref_eyebrow">
                            Referensi Karya Studio
                        </span>
                        <h3 class="font-display text-2xl font-bold mt-1" style="color: var(--text-heading);" data-i18n="planner.ref_title">
                            Proyek Nyata Pratama yang Paling Mendekati
                        </h3>
                    </div>
                    <div id="plan-portfolios-grid" class="grid grid-cols-1 md:grid-cols-3 gap-5"></div>
                </div>
            </div>

        </div>
    </section>

@endsection

@section('scripts')
<script>
(function() {
    const lengthEl = document.getElementById('planner-length');
    const widthEl  = document.getElementById('planner-width');
    const areaEl   = document.getElementById('planner-area');
    const form     = document.getElementById('room-planner-form');
    const loading  = document.getElementById('planner-loading');
    const result   = document.getElementById('planner-result');
    const adminWa  = @json($adminWa);

    function syncAreaFromDimensions() {
        const l = parseFloat(lengthEl.value);
        const w = parseFloat(widthEl.value);
        if (!isNaN(l) && !isNaN(w) && l > 0 && w > 0) {
            areaEl.value = (Math.round(l * w * 10) / 10).toString();
        }
    }
    lengthEl?.addEventListener('input', syncAreaFromDimensions);
    widthEl?.addEventListener('input', syncAreaFromDimensions);

    // Custom Dropdowns
    const ddSyncers = {};
    (function initPlannerDropdowns() {
        const wrappers = document.querySelectorAll('.planner-custom-dd');
        function closeAll(except) {
            wrappers.forEach(w => {
                if (w !== except) {
                    w.classList.remove('is-open');
                    w.querySelector('.est-dropdown-trigger')?.setAttribute('aria-expanded', 'false');
                }
            });
        }
        wrappers.forEach(wrap => {
            const targetId = wrap.dataset.target;
            const select   = document.getElementById(targetId);
            const trigger  = wrap.querySelector('.est-dropdown-trigger');
            const labelEl  = wrap.querySelector('.planner-dd-label');
            const menu     = wrap.querySelector('.est-dropdown-menu');
            if (!select || !trigger || !labelEl || !menu) return;

            function sync() {
                const opt = select.options[select.selectedIndex];
                if (opt) labelEl.textContent = opt.textContent.trim();
                menu.querySelectorAll('.est-dropdown-option').forEach(btn => {
                    btn.classList.toggle('is-selected', btn.dataset.value === select.value);
                });
            }
            ddSyncers[targetId] = sync;

            Array.from(select.options).forEach(opt => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'est-dropdown-option';
                btn.dataset.value = opt.value;
                btn.textContent = opt.textContent.trim();
                btn.addEventListener('click', () => {
                    select.value = opt.value;
                    sync();
                    closeAll(null);
                });
                menu.appendChild(btn);
            });

            trigger.addEventListener('click', e => {
                e.stopPropagation();
                const open = !wrap.classList.contains('is-open');
                closeAll(wrap);
                wrap.classList.toggle('is-open', open);
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            sync();
        });
        document.addEventListener('click', () => closeAll(null));
    })();

    // Preset chips
    document.querySelectorAll('.planner-preset').forEach(btn => {
        btn.addEventListener('click', function() {
            const roomSel  = document.getElementById('planner-room');
            const styleSel = document.getElementById('planner-style');
            if (roomSel && this.dataset.room) {
                roomSel.value = this.dataset.room;
                ddSyncers['planner-room']?.();
            }
            if (styleSel && this.dataset.style) {
                styleSel.value = this.dataset.style;
                ddSyncers['planner-style']?.();
            }
            if (this.dataset.length) lengthEl.value = this.dataset.length;
            if (this.dataset.width)  widthEl.value  = this.dataset.width;
            if (this.dataset.area)   areaEl.value   = this.dataset.area;
            if (this.dataset.needs)  document.getElementById('planner-needs').value = this.dataset.needs;
        });
    });

    function esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    form?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const lang = document.documentElement.getAttribute('data-lang') === 'en' ? 'en' : 'id';

        loading.classList.remove('hidden');
        result.classList.add('hidden');
        loading.scrollIntoView({ behavior: 'smooth', block: 'center' });

        const payload = {
            room_type: document.getElementById('planner-room').value,
            style:     document.getElementById('planner-style').value,
            length:    lengthEl.value || null,
            width:     widthEl.value || null,
            area:      areaEl.value,
            needs:     document.getElementById('planner-needs').value,
            lang:      lang,
        };

        try {
            const res = await fetch(@json(route('ai-room-planner.plan')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
                body: JSON.stringify(payload),
            });

            const data = await res.json();
            if (!res.ok || !data.plan) {
                throw new Error(data.message || 'Gagal memproses perencanaan ruang.');
            }

            const p = data.plan;
            document.getElementById('plan-concept-title').textContent = p.concept_title || '-';
            document.getElementById('plan-summary').textContent = p.design_thinking_summary || '-';
            document.getElementById('plan-source-badge').textContent = data.source === '9router'
                ? '9Router AI · Design Thinking'
                : 'Pratama Studio · Design Thinking';

            // Zones
            const zonesGrid = document.getElementById('plan-zones-grid');
            zonesGrid.innerHTML = (p.spatial_zones || []).map(z => `
                <div class="p-4 rounded-2xl border space-y-1.5" style="background-color: var(--paper); border-color: var(--line);">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-xs" style="color: var(--text-heading);">${esc(z.zone)}</span>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full" style="background: rgba(181,91,72,0.12); color: var(--accent);">${esc(z.allocation)}</span>
                    </div>
                    <p class="text-xs leading-relaxed" style="color: var(--text-lead);">${esc(z.recommendation)}</p>
                </div>
            `).join('');

            // Material Palette
            const mat = p.material_palette || {};
            const matLabels = lang === 'en'
                ? { primary: 'Primary', accent: 'Accent', lighting: 'Lighting', flooring: 'Flooring' }
                : { primary: 'Material Utama', accent: 'Aksen', lighting: 'Pencahayaan', flooring: 'Lantai' };
            document.getElementById('plan-materials-list').innerHTML = Object.entries(matLabels).map(([k, lbl]) => `
                <div class="flex items-start justify-between gap-3 py-1.5 border-b last:border-b-0" style="border-color: var(--line);">
                    <span class="font-semibold shrink-0" style="color: var(--muted);">${esc(lbl)}</span>
                    <span class="text-right font-medium" style="color: var(--text-heading);">${esc(mat[k] || '-')}</span>
                </div>
            `).join('');

            // Ergonomic Tips
            document.getElementById('plan-tips-list').innerHTML = (p.layout_tips || []).map(tip => `
                <li class="flex items-start gap-2.5">
                    <i class="fas fa-check-circle mt-0.5 shrink-0" style="color: var(--accent);"></i>
                    <span>${esc(tip)}</span>
                </li>
            `).join('');

            // Furniture Checklist
            document.getElementById('plan-furniture-body').innerHTML = (p.furniture_checklist || []).map(f => `
                <tr>
                    <td class="px-4 py-3 font-semibold" style="color: var(--text-heading);">${esc(f.item)}</td>
                    <td class="px-4 py-3" style="color: var(--text-lead);">${esc(f.dimensions_hint)}</td>
                    <td class="px-4 py-3" style="color: var(--muted);">${esc(f.placement)}</td>
                </tr>
            `).join('');

            document.getElementById('plan-budget-note').textContent = p.estimated_budget_note || '';

            // WhatsApp CTA
            const waText = lang === 'en'
                ? `Hello Pratama Design Studio, I used the AI Room Planner:\n• Room: ${payload.room_type} (${payload.area} m²)\n• Style: ${payload.style}\n• Concept: ${p.concept_title}\n\nI would like to discuss the layout and survey schedule.`
                : `Halo Pratama Design Studio, saya telah mencoba AI Room Planner di website:\n• Ruangan: ${payload.room_type} (${payload.area} m²)\n• Gaya: ${payload.style}\n• Konsep: ${p.concept_title}\n\nMohon informasi untuk diskusi layout & jadwal survei.`;
            document.getElementById('btn-planner-wa').href = `https://wa.me/${adminWa}?text=${encodeURIComponent(waText)}`;

            // Matched Portfolios
            const portWrap = document.getElementById('planner-portfolios-wrap');
            const portGrid = document.getElementById('plan-portfolios-grid');
            const ports = data.matched_portfolios || [];
            if (ports.length > 0) {
                portGrid.innerHTML = ports.map(item => `
                    <a href="${esc(item.url)}" class="group rounded-2xl overflow-hidden border block transition-all hover:-translate-y-1"
                       style="background-color: var(--card-bg); border-color: var(--card-border);">
                        <div class="aspect-[4/3] overflow-hidden bg-black/10">
                            <img src="${esc(item.image_url)}" alt="${esc(item.title)}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-4 space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider" style="color: var(--accent);">${esc(item.room_type)} · ${esc(item.design_style)}</span>
                            <h4 class="font-display font-semibold text-base leading-snug" style="color: var(--text-heading);">${esc(item.title)}</h4>
                            <p class="text-[11px]" style="color: var(--muted);">${esc(item.project_type)} · ${esc(item.location)}</p>
                        </div>
                    </a>
                `).join('');
                portWrap.classList.remove('hidden');
            } else {
                portWrap.classList.add('hidden');
            }

            result.classList.remove('hidden');
            result.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (err) {
            alert(err.message || 'Terjadi kesalahan saat memproses AI Room Planner.');
        } finally {
            loading.classList.add('hidden');
        }
    });
})();
</script>
@endsection
