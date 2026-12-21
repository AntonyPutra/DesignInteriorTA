@extends('layouts.app')

@section('title', 'AI Smart Cost Estimator — Rencana Anggaran Biaya Interior')
@section('meta_description', 'Kalkulasi estimasi Rencana Anggaran Biaya (RAB) desain & bangun interior otomatis secara cerdas dan transparan bersama AI Pratama Design Studio.')

@section('content')

    {{-- Subpage Hero with Database Image & Gradient Blend --}}
    <x-subpage-hero title="AI Smart Cost Estimator" title-key="ai_est.page_title" eyebrow="Kalkulator Cerdas Berbasis AI" eyebrow-key="ai_est.page_eyebrow"
        description="Ceritakan impian, ukuran, dan kebutuhan ruangan Anda secara bebas. AI studio kami akan membedah item pekerjaan, menghitung estimasi volume, dan menyusun draf RAB transparan."
        desc-key="ai_est.page_desc"
        :breadcrumbs="['Cost Estimator' => route('estimator.index'), 'AI Smart Estimator' => '']" image-keyword="bedroom">
        {{-- Estimator Mode Switcher Tabs --}}
        <div class="est-mode-tabs">
            <a href="{{ route('estimator.index') }}" class="est-mode-tab">
                <i class="fas fa-calculator"></i>
                <span data-i18n="est.tab_std">Kalkulator Standar</span>
            </a>
            <a href="{{ route('ai-estimator.index') }}" class="est-mode-tab is-active">
                <i class="fas fa-magic text-amber-300"></i>
                <span data-i18n="est.tab_ai">AI Smart Estimator</span>
            </a>
            <a href="{{ route('ai-room-planner.index') }}" class="est-mode-tab">
                <i class="fas fa-drafting-compass"></i>
                <span data-i18n="planner.tab_planner">AI Room Planner</span>
            </a>
        </div>
    </x-subpage-hero>

    {{-- ============================================================ --}}
    {{-- AI ESTIMATOR TOOL SECTION --}}
    {{-- ============================================================ --}}
    <section class="py-16 lg:py-24" style="background-color: var(--paper); min-height: 700px;">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Input Form Card --}}
            <div class="transition-all duration-300 border"
                style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow); border-radius: 22px; overflow: hidden;">
                
                {{-- Card Header --}}
                <div class="flex items-center justify-between" style="background-color: var(--brown-deep); padding: 22px 30px;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div class="flex items-center justify-center text-white shrink-0"
                             style="width: 42px; height: 42px; border-radius: 12px; background-color: var(--accent);">
                            <i class="fas fa-robot text-base"></i>
                        </div>
                        <div>
                            <h2 class="font-display font-semibold text-lg sm:text-xl tracking-wide leading-tight" style="color: #ffffff;" data-i18n="ai_est.header_title">
                                Parameter &amp; Kebutuhan Ruang
                            </h2>
                            <p class="text-[11px] mt-0.5" style="color: rgba(255, 255, 255, 0.68);" data-i18n="ai_est.header_sub">Didukung oleh Sistem Estimasi AI 9Router Pratama Studio</p>
                        </div>
                    </div>
                    <span class="text-[11px] font-medium hidden sm:inline-flex items-center gap-1.5"
                          style="padding: 6px 14px; border-radius: 999px; color: #f7c78f; border: 1px solid rgba(247, 199, 143, 0.32); background: rgba(247, 199, 143, 0.10);">
                        <i class="fas fa-shield-alt text-[10px]"></i>
                        <span data-i18n="ai_est.header_badge">Tarif Resmi Studio</span>
                    </span>
                </div>

                <div class="space-y-7" style="padding: 28px 30px;">
                    {{-- Quick Presets / Templates --}}
                    <div class="pb-6 border-b" style="border-color: var(--line);">
                        <div class="flex items-center justify-between mb-3.5">
                            <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-1.5" style="color: var(--text-heading);">
                                <i class="fas fa-bolt" style="color: var(--accent);"></i>
                                <span data-i18n="ai_est.presets_title">Inspirasi Cepat / Quick Presets</span>
                            </span>
                            <span class="text-[11px]" style="color: var(--muted);" data-i18n="ai_est.presets_hint">Klik untuk mengisi otomatis</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <button type="button"
                                class="preset-chip ai-preset-card group"
                                data-room="Master Bedroom" data-size="20" data-style="Japandi Modern"
                                data-details="Master Bedroom ukuran 4x5 meter (20m²) di apartemen. Gaya Japandi Modern dengan sentuhan warm oak wood. Kebutuhan: wardrobe custom full plafon dengan sliding mirror door, bed frame ukuran 180x200 dengan headboard fabric linen, sepasang nakas gantung, meja rias minimalis, dan panel kisi-kisi kayu di dinding headboard.">
                                <span class="ai-preset-icon"><i class="fas fa-bed"></i></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <span class="font-semibold text-xs truncate" style="color: var(--text-heading);">Master Bedroom 20m²</span>
                                        <span class="text-[10px] shrink-0" style="color: var(--muted);">Japandi</span>
                                    </div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);">Wardrobe full plafon, bed frame 180x200, nakas, meja rias...</p>
                                </div>
                            </button>

                            <button type="button"
                                class="preset-chip ai-preset-card group"
                                data-room="Kitchen Set & Pantry" data-size="9" data-style="Modern Minimalist"
                                data-details="Kitchen Set bentuk L ukuran 3x3 meter (9m²) untuk rumah tinggal. Gaya Modern Minimalis dominan warna warm grey dan counter top granit hitam Nero Assoluto. Kebutuhan: kabinet atas full plafon bahan plywood HPL, kabinet bawah, rak piring tarik stainless, sink undermount hitam, backsplash subway tile glossy, dan instalasi hidden LED strip warm white.">
                                <span class="ai-preset-icon"><i class="fas fa-utensils"></i></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <span class="font-semibold text-xs truncate" style="color: var(--text-heading);">Kitchen Set L-Shape</span>
                                        <span class="text-[10px] shrink-0" style="color: var(--muted);">Minimalist</span>
                                    </div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);">Kabinet HPL anti-rayap, granit counter, rak piring stainless...</p>
                                </div>
                            </button>

                            <button type="button"
                                class="preset-chip ai-preset-card group"
                                data-room="Apartemen Studio" data-size="24" data-style="Modern Compact Luxury"
                                data-details="Apartemen Studio 24m² full fit-out. Konsep Modern Compact Luxury untuk unit sewa premium. Kebutuhan: compact kitchen pantry, lemari pakaian 2 pintu menyatu dengan meja kerja, backdrop TV panel marmer sintetis dengan ambalan gantung, partisi kisi-kisi pemisah tempat tidur, dan queen bed frame dengan storage laci di bawah.">
                                <span class="ai-preset-icon"><i class="fas fa-building"></i></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <span class="font-semibold text-xs truncate" style="color: var(--text-heading);">Studio Apartment 24m²</span>
                                        <span class="text-[10px] shrink-0" style="color: var(--muted);">Compact</span>
                                    </div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);">Full fit-out, kitchen pantry, TV backdrop, bed storage...</p>
                                </div>
                            </button>

                            <button type="button"
                                class="preset-chip ai-preset-card group"
                                data-room="Living & Dining Room" data-size="25" data-style="Modern Luxury"
                                data-details="Living Room ukuran 5x5 meter (25m²). Gaya Modern Luxury mewah dan hangat. Kebutuhan: backdrop TV marmer gantung dengan ambient lighting, credenza bawah 3 meter finishing duco matte, partisi sekat ruangan minimalis kayu besi, dan penataan wall paneling aksen moulding halus.">
                                <span class="ai-preset-icon"><i class="fas fa-couch"></i></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <span class="font-semibold text-xs truncate" style="color: var(--text-heading);">Ruang Keluarga 25m²</span>
                                        <span class="text-[10px] shrink-0" style="color: var(--muted);">Luxury</span>
                                    </div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);">Backdrop TV marmer, credenza gantung, kisi-kisi partisi...</p>
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- Structured Parameter Inputs (2x2 Grid with Custom Animated Dropdowns) --}}
                    <div class="p-5 sm:p-6 rounded-2xl border"
                        style="background-color: var(--card-bg); border-color: var(--line);">
                        <div class="text-xs font-bold uppercase tracking-wider mb-4 flex items-center justify-between"
                            style="color: var(--text-heading);">
                            <span class="flex items-center gap-2">
                                <i class="fas fa-sliders-h" style="color: var(--accent);"></i>
                                <span data-i18n="ai_est.specs_title">Spesifikasi Ruangan</span>
                            </span>
                            <span class="text-[11px] font-normal" style="color: var(--muted);" data-i18n="ai_est.specs_sync">Tersinkronisasi otomatis ke prompt</span>
                        </div>

                        <div class="ai-param-grid">
                            {{-- Tipe Ruangan --}}
                            <div>
                                <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);"
                                    for="param-room-trigger">Tipe Ruangan</label>
                                <div class="est-dropdown ai-custom-dropdown" data-target="param-room">
                                    <select id="param-room" class="est-dropdown-native" tabindex="-1" aria-hidden="true">
                                        <option value="">-- Pilih Tipe Ruangan --</option>
                                        <option value="Master Bedroom">Kamar Tidur Utama</option>
                                        <option value="Kitchen Set & Pantry">Dapur / Kitchen Set</option>
                                        <option value="Living & Dining Room">Ruang Keluarga &amp; Makan</option>
                                        <option value="Apartemen Studio">Apartemen Studio</option>
                                        <option value="Kantor / Workspace">Ruang Kerja / Kantor</option>
                                        <option value="Cafe / F&B / Komersial">Cafe / Resto / F&amp;B</option>
                                        <option value="Booth Pameran">Booth Pameran</option>
                                    </select>
                                    <button type="button" id="param-room-trigger" class="est-dropdown-trigger is-placeholder" aria-haspopup="listbox" aria-expanded="false">
                                        <span class="ai-dd-label">-- Pilih Tipe Ruangan --</span>
                                        <i class="fas fa-chevron-down est-dropdown-arrow"></i>
                                    </button>
                                    <div class="est-dropdown-menu" role="listbox"></div>
                                </div>
                            </div>

                            {{-- Luas Area --}}
                            <div>
                                <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);"
                                    for="param-area">Luas Area (m²)</label>
                                <div class="est-input-wrap">
                                    <input type="number" id="param-area" min="1" step="0.5" placeholder="Contoh: 20" class="est-input">
                                    <span class="est-unit-badge">m²</span>
                                </div>
                            </div>

                            {{-- Gaya Desain --}}
                            <div>
                                <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);"
                                    for="param-style-trigger">Gaya Desain</label>
                                <div class="est-dropdown ai-custom-dropdown" data-target="param-style">
                                    <select id="param-style" class="est-dropdown-native" tabindex="-1" aria-hidden="true">
                                        <option value="">-- Pilih Gaya Desain --</option>
                                        <option value="Modern Minimalist">Modern Minimalist</option>
                                        <option value="Japandi Modern">Japandi Modern</option>
                                        <option value="Japandi Warm Wood">Japandi Warm Wood</option>
                                        <option value="Modern Compact Luxury">Modern Compact Luxury</option>
                                        <option value="Modern Luxury">Modern Luxury</option>
                                        <option value="Classic Contemporary">Classic Contemporary</option>
                                        <option value="Industrial Modern">Industrial Modern</option>
                                    </select>
                                    <button type="button" id="param-style-trigger" class="est-dropdown-trigger is-placeholder" aria-haspopup="listbox" aria-expanded="false">
                                        <span class="ai-dd-label">-- Pilih Gaya Desain --</span>
                                        <i class="fas fa-chevron-down est-dropdown-arrow"></i>
                                    </button>
                                    <div class="est-dropdown-menu" role="listbox"></div>
                                </div>
                            </div>

                            {{-- Finishing / Material --}}
                            <div>
                                <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);"
                                    for="param-budget-trigger">Finishing / Material</label>
                                <div class="est-dropdown ai-custom-dropdown" data-target="param-budget">
                                    <select id="param-budget" class="est-dropdown-native" tabindex="-1" aria-hidden="true">
                                        @foreach($grades as $g)
                                            <option value="Grade {{ $g->name }} ({{ $g->tagline }})" {{ $g->slug === 'standard' ? 'selected' : '' }}>
                                                {{ $g->name }} — {{ $g->tagline }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="button" id="param-budget-trigger" class="est-dropdown-trigger" aria-haspopup="listbox" aria-expanded="false">
                                        <span class="ai-dd-label">Standar — Paling Populer</span>
                                        <i class="fas fa-chevron-down est-dropdown-arrow"></i>
                                    </button>
                                    <div class="est-dropdown-menu" role="listbox"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Submission --}}
                    <form id="ai-estimator-form">
                        @csrf
                        <div class="mb-6">
                            <label for="prompt" class="block text-xs font-bold uppercase tracking-wider mb-2"
                                style="color: var(--text-heading);">
                                <span data-i18n="ai_est.prompt_label">Detail Kebutuhan &amp; Spesifikasi Perabot</span> <span style="color: var(--accent);">*</span>
                            </label>
                            <textarea id="prompt" name="prompt" rows="5" required
                                class="est-textarea"
                                data-i18n-placeholder="ai_est.prompt_ph"
                                placeholder="Jelaskan kebutuhan interior Anda, misalnya: Saya ingin membuat master bedroom 4x5 meter bergaya Japandi. Membutuhkan wardrobe pintu geser kaca cermin, bed frame 180x200 dengan storage laci, nakas kanan kiri gantung, meja rias minimalis, dan panel kisi-kisi kayu di headboard..."></textarea>
                            <p class="text-[11px] mt-2 flex items-center gap-1.5" style="color: var(--muted);">
                                <i class="fas fa-lightbulb" style="color: var(--accent);"></i>
                                <span data-i18n="ai_est.prompt_tip">Tips: Sebutkan dimensi ruangan, jenis furniture, dan material yang diinginkan untuk estimasi yang semakin akurat.</span>
                            </p>
                        </div>

                        <button type="submit" id="btn-generate"
                            class="w-full py-4 rounded-2xl text-xs font-bold uppercase tracking-wider text-white transition-all hover:scale-[1.01] hover:opacity-95 flex justify-center items-center gap-2.5 shadow-lg shadow-[#b55b48]/25 cursor-pointer"
                            style="background-color: var(--accent);">
                            <i class="fas fa-magic text-amber-300"></i>
                            <span data-i18n="ai_est.btn_generate">Analisis &amp; Hitung RAB via AI</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Loading State with Step Animations -->
            <div id="loading-state" class="hidden text-center mt-12 mb-12 fade-up">
                <div class="w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-5 border shadow-lg relative"
                    style="background-color: var(--card-bg); border-color: var(--line);">
                    <i class="fas fa-magic text-2xl text-amber-500 animate-spin"></i>
                    <span class="absolute -top-1 -right-1 flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#b55b48] opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-[#b55b48]"></span>
                    </span>
                </div>
                <h3 class="font-display font-semibold text-2xl mb-2" style="color: var(--text-heading);" id="loading-heading">
                    AI Studio Menganalisis Spesifikasi...
                </h3>
                <p class="text-xs max-w-md mx-auto leading-relaxed" style="color: var(--text-lead);" id="loading-desc">
                    Membedah volume pekerjaan sipil, merinci unit furniture custom workshop, dan mengaplikasikan acuan tarif resmi studio.
                </p>
            </div>

            <!-- Result Section: High-End RAB Quotation Breakdown -->
            <div id="result-section" class="hidden mt-12 shadow-xl border fade-up"
                style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow); border-radius: 22px; overflow: hidden;">
                
                {{-- Quotation Header Banner --}}
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 text-white"
                    style="background-color: var(--accent); padding: 22px 30px;">
                    <div>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-white/80 block mb-0.5" data-i18n="ai_est.draft_badge">Draf Rencana Anggaran Biaya</span>
                        <h2 class="font-display font-semibold text-2xl text-white flex items-center gap-2">
                            <i class="fas fa-file-invoice-dollar text-lg"></i>
                            <span data-i18n="ai_est.draft_title">Estimasi RAB Interior</span>
                        </h2>
                    </div>
                    <div class="flex items-center gap-2 print:hidden">
                        <button type="button" onclick="window.print()"
                            class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/15 hover:bg-white/25 text-white border border-white/20 transition-all flex items-center gap-1.5 shadow-sm">
                            <i class="fas fa-print"></i>
                            <span data-i18n="ai_est.btn_print">Cetak PDF</span>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto print:p-0" style="padding: 28px 30px;">
                    {{-- Print Letterhead --}}
                    <div class="mb-6 hidden print:block text-center border-b pb-4">
                        <h1 class="text-2xl font-bold font-display" style="color: var(--text-heading);">Pratama Design Studio</h1>
                        <p class="text-xs" style="color: var(--muted);">PT Pratama Berkah Utama &bull; Interior &amp; Exterior Design and Build</p>
                        <p class="text-[11px] text-[#777166] mt-1">Draf Estimasi Otomatis Rencana Anggaran Biaya (RAB)</p>
                    </div>

                    {{-- Table of Work Items --}}
                    <div class="rounded-2xl overflow-hidden border mb-6" style="border-color: var(--line);">
                        <table class="w-full text-xs sm:text-sm text-left">
                            <thead class="text-[10px] sm:text-[11px] uppercase tracking-wider"
                                style="background-color: var(--paper); color: var(--text-heading);">
                                <tr>
                                    <th class="px-5 py-3.5 border-b" style="border-color: var(--line);">No</th>
                                    <th class="px-5 py-3.5 border-b" style="border-color: var(--line);" data-i18n="ai_est.col_item">Rincian Pekerjaan / Material</th>
                                    <th class="px-5 py-3.5 border-b text-center" style="border-color: var(--line);" data-i18n="ai_est.col_vol">Vol</th>
                                    <th class="px-5 py-3.5 border-b text-center" style="border-color: var(--line);" data-i18n="ai_est.col_unit">Sat</th>
                                    <th class="px-5 py-3.5 border-b text-right" style="border-color: var(--line);" data-i18n="ai_est.col_rate">Tarif Satuan</th>
                                    <th class="px-5 py-3.5 border-b text-right" style="border-color: var(--line);" data-i18n="ai_est.col_subtotal">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="rab-table-body" class="divide-y text-xs" style="divide-color: var(--line);">
                                <!-- Items injected via JS -->
                            </tbody>
                            <tfoot>
                                <tr class="font-bold border-t" style="background-color: var(--paper); border-color: var(--line);">
                                    <td colspan="5" class="px-5 py-4 text-right uppercase tracking-wider text-xs"
                                        style="color: var(--text-heading);" data-i18n="ai_est.grand_total">Grand Total Estimasi RAB:</td>
                                    <td class="px-5 py-4 text-right font-display text-2xl sm:text-3xl font-bold"
                                        style="color: var(--accent);" id="rab-grand-total">Rp 0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- AI Designer Notes Card --}}
                    <div class="p-5 rounded-2xl mb-6 border"
                        style="background-color: var(--paper); border-color: var(--line);">
                        <div class="flex items-start gap-3.5">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 text-white"
                                 style="background-color: var(--accent);">
                                <i class="fas fa-comment-dots text-xs"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider mb-1"
                                    style="color: var(--text-heading);" data-i18n="ai_est.notes_title">Catatan &amp; Saran Arsitek AI:</h4>
                                <p class="text-xs leading-relaxed" style="color: var(--text-lead);" id="rab-catatan">-</p>
                            </div>
                        </div>
                    </div>

                    {{-- LAMPIRAN A: Disclaimer Resmi --}}
                    <div class="p-4 rounded-2xl mb-8 border"
                         style="background-color: rgba(181, 91, 72, 0.07); border-color: rgba(181, 91, 72, 0.28);">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-exclamation-triangle text-xs mt-0.5 shrink-0" style="color: var(--accent);"></i>
                            <div>
                                <div class="text-[11px] font-bold uppercase tracking-wider mb-1" style="color: var(--accent);" data-i18n="est.disclaimer_title">
                                    Catatan Penting (Disclaimer):
                                </div>
                                <p class="text-[11px] leading-relaxed" style="color: var(--text-lead);">
                                    {{ $setting->disclaimer_text ?: \App\Models\EstimatorSetting::DEFAULT_DISCLAIMER }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Next Step Actions --}}
                    <div class="print:hidden flex flex-wrap justify-center items-center gap-3">
                        <button type="button" onclick="copyAiEstimate()"
                            class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl text-xs font-semibold uppercase tracking-wider transition-all hover:scale-105 border cursor-pointer"
                            style="border-color: var(--accent); color: var(--accent); background-color: transparent;">
                            <i class="fas fa-copy text-sm"></i>
                            <span id="btn-ai-copy-text" data-i18n="ai_est.btn_copy">Salin Ringkasan RAB</span>
                        </button>

                        <a id="btn-wa-consult" href="https://wa.me/{{ $adminWa }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl text-xs font-semibold uppercase tracking-wider text-white transition-all hover:scale-105 shadow-md"
                            style="background-color: #25D366;">
                            <i class="fab fa-whatsapp text-base"></i>
                            <span data-i18n="ai_est.btn_wa">Konsultasikan RAB Ini ke WhatsApp</span>
                        </a>

                        <a href="{{ route('consultation.create') }}"
                            class="consult-button trigger-contact-modal inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl text-xs font-semibold uppercase tracking-wider text-white transition-all hover:scale-105 shadow-md"
                            style="background-color: var(--accent);">
                            <i class="fas fa-calendar-check text-xs"></i>
                            <span data-i18n="ai_est.btn_survey">Form Survei &amp; Pre-Layout Gratis</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Print Styles --}}
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #result-section,
            #result-section * {
                visibility: visible;
            }
            #result-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none;
                border: none;
            }
            .print\:hidden {
                display: none !important;
            }
            .print\:block {
                display: block !important;
            }
            .print\:p-0 {
                padding: 0 !important;
            }
        }
    </style>

@endsection

@section('scripts')
    <script>
        function formatRp(angka) {
            return 'Rp ' + parseInt(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Custom Animated Dropdowns for AI Estimator
        const aiDropdownSyncers = {};
        (function initAIDropdowns() {
            const wrappers = document.querySelectorAll('.ai-custom-dropdown');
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
                const labelEl  = wrap.querySelector('.ai-dd-label');
                const menu     = wrap.querySelector('.est-dropdown-menu');
                if (!select || !trigger || !labelEl || !menu) return;

                function sync() {
                    const val = select.value;
                    const opt = select.options[select.selectedIndex];
                    if (opt && val !== '') {
                        labelEl.textContent = opt.textContent.trim();
                        trigger.classList.remove('is-placeholder');
                    } else if (opt) {
                        labelEl.textContent = opt.textContent.trim();
                        trigger.classList.add('is-placeholder');
                    }
                    menu.querySelectorAll('.est-dropdown-option').forEach(btn => {
                        btn.classList.toggle('is-selected', btn.dataset.value === val);
                    });
                }

                aiDropdownSyncers[targetId] = sync;

                Array.from(select.options).forEach(opt => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'est-dropdown-option';
                    btn.setAttribute('role', 'option');
                    btn.dataset.value = opt.value;

                    const span = document.createElement('span');
                    span.textContent = opt.textContent.trim();
                    btn.appendChild(span);

                    btn.addEventListener('click', () => {
                        select.value = opt.value;
                        sync();
                        closeAll(null);
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    });

                    menu.appendChild(btn);
                });

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const willOpen = !wrap.classList.contains('is-open');
                    closeAll(wrap);
                    wrap.classList.toggle('is-open', willOpen);
                    trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                });

                sync();
            });

            document.addEventListener('click', () => closeAll(null));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeAll(null);
            });
        })();

        // Quick Presets Handler
        document.querySelectorAll('.preset-chip').forEach(btn => {
            btn.addEventListener('click', function () {
                const promptEl = document.getElementById('prompt');
                promptEl.value = this.dataset.details;

                if (this.dataset.room) {
                    const roomSel = document.getElementById('param-room');
                    if (roomSel) {
                        roomSel.value = this.dataset.room;
                        aiDropdownSyncers['param-room']?.();
                    }
                }
                if (this.dataset.size) document.getElementById('param-area').value = this.dataset.size;
                if (this.dataset.style) {
                    const styleSel = document.getElementById('param-style');
                    if (styleSel) {
                        styleSel.value = this.dataset.style;
                        aiDropdownSyncers['param-style']?.();
                    }
                }

                promptEl.focus();
            });
        });

        // Helper parameters auto-update prompt if user selects
        function syncParamsToPrompt() {
            const room = document.getElementById('param-room').value;
            const area = document.getElementById('param-area').value;
            const style = document.getElementById('param-style').value;
            const promptEl = document.getElementById('prompt');

            if (room || area || style) {
                let composed = `Rencana desain/renovasi ${room || 'ruangan'}`;
                if (area) composed += ` dengan luasan ${area} m²`;
                if (style) composed += `, mengusung gaya desain ${style}.`;
                composed += ' Kebutuhan item pekerjaan dan perabot custom: ';

                if (!promptEl.value || promptEl.value.startsWith('Rencana desain/renovasi')) {
                    promptEl.value = composed;
                }
            }
        }

        document.getElementById('param-room')?.addEventListener('change', syncParamsToPrompt);
        document.getElementById('param-area')?.addEventListener('input', syncParamsToPrompt);
        document.getElementById('param-style')?.addEventListener('change', syncParamsToPrompt);
        document.getElementById('param-budget')?.addEventListener('change', syncParamsToPrompt);

        document.getElementById('ai-estimator-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const room = document.getElementById('param-room')?.value || '';
            const area = document.getElementById('param-area')?.value || '';
            const style = document.getElementById('param-style')?.value || '';
            const budget = document.getElementById('param-budget')?.value || '';
            let promptText = document.getElementById('prompt').value.trim();

            const btn = document.getElementById('btn-generate');
            const loading = document.getElementById('loading-state');
            const resultSection = document.getElementById('result-section');

            if (!promptText) {
                alert('Silakan ceritakan rencana atau kebutuhan ruangan Anda terlebih dahulu.');
                return;
            }

            // Synthesize structured fields
            let finalPrompt = promptText;
            let specs = [];
            if (room) specs.push('Ruangan: ' + room);
            if (area) specs.push('Luas: ' + area + ' m²');
            if (style) specs.push('Gaya: ' + style);
            if (budget) specs.push('Finishing: ' + budget);
            
            if (specs.length > 0 && !finalPrompt.includes('[Spesifikasi:')) {
                finalPrompt = `[Spesifikasi: ${specs.join(', ')}]\n` + finalPrompt;
            }

            // UI Changes
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Sedang Menganalisis RAB...';
            btn.classList.add('opacity-70');
            loading.classList.remove('hidden');
            resultSection.classList.add('hidden');

            try {
                const response = await fetch('{{ route('ai-estimator.generate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ prompt: finalPrompt })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Terjadi kendala saat menghubungi AI Studio.');
                }

                // Populate Table
                const tbody = document.getElementById('rab-table-body');
                tbody.innerHTML = '';

                if (data.data && data.data.items) {
                    let i = 1;
                    data.data.items.forEach(item => {
                        tbody.innerHTML += `
                            <tr class="transition-colors hover:bg-black/5 dark:hover:bg-white/5">
                                <td class="px-5 py-3.5 border-b" style="border-color: var(--line); color: var(--muted);">${i++}</td>
                                <td class="px-5 py-3.5 border-b font-medium" style="border-color: var(--line); color: var(--text-heading);">${item.nama_pekerjaan}</td>
                                <td class="px-5 py-3.5 border-b text-center font-semibold" style="border-color: var(--line); color: var(--text-lead);">${item.volume}</td>
                                <td class="px-5 py-3.5 border-b text-center" style="border-color: var(--line); color: var(--muted);">${item.satuan}</td>
                                <td class="px-5 py-3.5 border-b text-right font-mono" style="border-color: var(--line); color: var(--text-lead);">${formatRp(item.harga_satuan)}</td>
                                <td class="px-5 py-3.5 border-b text-right font-mono font-semibold" style="border-color: var(--line); color: var(--text-heading);">${formatRp(item.total)}</td>
                            </tr>
                        `;
                    });

                    const grandTotalFormatted = formatRp(data.data.grand_total);
                    document.getElementById('rab-grand-total').textContent = grandTotalFormatted;
                    document.getElementById('rab-catatan').textContent = data.data.catatan || 'Tidak ada catatan tambahan.';

                    // Simpan ringkasan untuk Copy & WhatsApp
                    const roomLabel = room || 'Interior';
                    const styleLabel = style || '-';
                    const budgetLabel = budget || '-';
                    const areaLabel = area ? `${area} m²` : '-';
                    window._lastAiSummary = [
                        'Halo Pratama Design Studio, saya telah melakukan simulasi AI Smart Cost Estimator di website dengan rincian berikut:',
                        '',
                        `• Layanan / Ruangan: ${roomLabel}`,
                        `• Dimensi / Luas: ${areaLabel}`,
                        `• Gaya Desain: ${styleLabel}`,
                        `• Grade Material: ${budgetLabel}`,
                        `• Estimasi Awal (Grand Total): ${grandTotalFormatted}`,
                        '',
                        `Tautan kalkulator: ${window.location.href}`,
                        '',
                        'Mohon informasi untuk jadwal diskusi atau survei lokasi lebih lanjut. Terima kasih.',
                    ].join('\n');

                    // Update prefilled WhatsApp consultation link
                    const waBtn = document.getElementById('btn-wa-consult');
                    if (waBtn) {
                        waBtn.href = `https://wa.me/{{ $adminWa }}?text=${encodeURIComponent(window._lastAiSummary)}`;
                    }

                    // Show Result
                    resultSection.classList.remove('hidden');
                    resultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                } else {
                    throw new Error('Format respon estimasi tidak dikenali.');
                }

            } catch (error) {
                alert(error.message);
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-magic text-amber-300"></i> Analisis &amp; Hitung RAB via AI';
                btn.classList.remove('opacity-70');
                loading.classList.add('hidden');
            }
        });

        function copyAiEstimate() {
            if (!window._lastAiSummary) {
                alert('Silakan generate estimasi RAB terlebih dahulu.');
                return;
            }
            navigator.clipboard.writeText(window._lastAiSummary).then(() => {
                const el = document.getElementById('btn-ai-copy-text');
                if (!el) return;
                const orig = el.textContent;
                el.textContent = '✓ Ringkasan RAB Disalin!';
                setTimeout(() => { el.textContent = orig; }, 3000);
            }).catch(() => {
                prompt('Salin ringkasan RAB berikut:', window._lastAiSummary);
            });
        }
    </script>
@endsection
