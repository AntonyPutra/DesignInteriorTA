@extends('layouts.app')

@section('title', 'AI Smart Cost Estimator — Rencana Anggaran Biaya Interior')
@section('meta_description', 'Kalkulasi estimasi Rencana Anggaran Biaya (RAB) desain & bangun interior otomatis secara cerdas dan transparan bersama AI Pratama Design Studio.')

@section('content')

    {{-- Subpage Hero with Database Image & Gradient Blend --}}
    <x-subpage-hero title="AI Smart Cost Estimator" title-key="ai_est.page_title" eyebrow="Kalkulator Cerdas Berbasis AI" eyebrow-key="ai_est.page_eyebrow"
        description="Ceritakan impian, ukuran, dan kebutuhan ruangan Anda secara bebas. AI studio kami akan membedah item pekerjaan, menghitung estimasi volume, dan menyusun draf RAB transparan."
        desc-key="ai_est.page_desc"
        :breadcrumbs="['Cost Estimator' => route('estimator.index'), 'AI Smart Estimator' => '']" image-keyword="bedroom">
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
    <section id="ai-est-section" class="py-16 lg:py-24" style="background-color: var(--paper); min-height: 700px;">
        <div id="ai-est-container" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Input Form Card (Hidden on Print) --}}
            <div id="ai-form-card" class="transition-all duration-300 border print-hidden"
                style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow); border-radius: 22px; overflow: hidden;">

                {{-- Card Header --}}
                <div class="flex items-center justify-between gap-3" style="background-color: var(--brown-deep); padding: 22px 30px;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div class="flex items-center justify-center text-white shrink-0"
                             style="width: 42px; height: 42px; border-radius: 12px; background-color: var(--accent);">
                            <i class="fas fa-robot text-base"></i>
                        </div>
                        <div>
                            <h2 class="font-display font-semibold text-lg sm:text-xl tracking-wide leading-tight" style="color: #ffffff;" data-i18n="ai_est.header_title">
                                Parameter &amp; Kebutuhan Ruang
                            </h2>
                            <p class="text-[11px] mt-0.5" style="color: rgba(255, 255, 255, 0.72);" data-i18n="ai_est.header_sub">Didukung oleh Sistem Estimasi AI Pratama Studio</p>
                        </div>
                    </div>
                    <span class="text-[11px] font-medium hidden sm:inline-flex items-center gap-1.5 shrink-0"
                          style="padding: 6px 14px; border-radius: 999px; color: #f7c78f; border: 1px solid rgba(247, 199, 143, 0.32); background: rgba(247, 199, 143, 0.10);">
                        <i class="fas fa-shield-alt text-[10px]"></i>
                        <span data-i18n="ai_est.header_badge">Tarif Resmi Studio</span>
                    </span>
                </div>

                <div class="space-y-7" style="padding: 28px 30px;">
                    {{-- Quick Presets / Templates --}}
                    <div class="pb-6 border-b" style="border-color: var(--line);">
                        <div class="flex items-center justify-between mb-3.5 gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-1.5" style="color: var(--text-heading);">
                                <i class="fas fa-bolt" style="color: var(--accent);"></i>
                                <span data-i18n="ai_est.presets_title">Inspirasi Cepat</span>
                            </span>
                            <span class="text-[11px]" style="color: var(--muted);" data-i18n="ai_est.presets_hint">Klik untuk mengisi otomatis</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <button type="button"
                                class="preset-chip ai-preset-card group"
                                data-slug="bedroom" data-size="20" data-style="Japandi Modern" data-grade="standard"
                                data-details-id="Master Bedroom ukuran 4x5 meter (20m²) di apartemen. Gaya Japandi Modern dengan sentuhan warm oak wood. Kebutuhan: wardrobe custom full plafon dengan sliding mirror door, bed frame ukuran 180x200 dengan headboard fabric linen, sepasang nakas gantung, meja rias minimalis, dan panel kisi-kisi kayu di dinding headboard."
                                data-details-en="Master Bedroom measuring 4x5 meters (20m²) in an apartment. Japandi Modern style with warm oak accents. Requirements: full-height custom wardrobe with sliding mirror doors, 180x200 bed frame with linen fabric headboard, a pair of floating nightstands, minimalist dressing table, and decorative wood slat wall panel behind headboard.">
                                <span class="ai-preset-icon"><i class="fas fa-bed"></i></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <span class="font-semibold text-xs truncate" style="color: var(--text-heading);" data-i18n="ai_est.preset_bedroom_title">Master Bedroom 20m²</span>
                                        <span class="text-[10px] shrink-0" style="color: var(--muted);">Japandi</span>
                                    </div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);" data-i18n="ai_est.preset_bedroom_sub">Wardrobe full plafon, bed frame 180×200, nakas, meja rias...</p>
                                </div>
                            </button>

                            <button type="button"
                                class="preset-chip ai-preset-card group"
                                data-slug="kitchen_set" data-shape="L" data-side-a="3" data-side-b="3" data-size="9" data-style="Modern Minimalist" data-grade="standard"
                                data-details-id="Kitchen Set bentuk L panjang sisi A 3 meter dan sisi B 3 meter (total nominal 6 m¹, luas ruangan 9m²) untuk rumah tinggal. Gaya Modern Minimalis dominan warna warm grey dan counter top granit hitam Nero Assoluto. Kebutuhan: kabinet atas full plafon bahan plywood HPL, kabinet bawah, rak piring tarik stainless, sink undermount hitam, backsplash subway tile glossy, dan instalasi hidden LED strip warm white."
                                data-details-en="L-shaped Custom Kitchen Set with Side A 3m and Side B 3m (6 m¹ nominal length, 9m² room area) for a residence. Modern Minimalist style in warm grey with Nero Assoluto black granite countertop. Requirements: full-height HPL plywood upper cabinets, lower cabinets, stainless steel pull-out dish rack, black undermount sink, glossy subway tile backsplash, and concealed warm white LED strip lighting.">
                                <span class="ai-preset-icon"><i class="fas fa-utensils"></i></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <span class="font-semibold text-xs truncate" style="color: var(--text-heading);" data-i18n="ai_est.preset_kitchen_title">Kitchen Set L-Shape</span>
                                        <span class="text-[10px] shrink-0" style="color: var(--muted);">6 m¹</span>
                                    </div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);" data-i18n="ai_est.preset_kitchen_sub">Bentuk L (3+3m), kabinet HPL, granit, backsplash, LED...</p>
                                </div>
                            </button>

                            <button type="button"
                                class="preset-chip ai-preset-card group"
                                data-slug="full_house" data-size="24" data-style="Modern Compact Luxury" data-grade="standard"
                                data-details-id="Apartemen Studio 24m² full fit-out. Konsep Modern Compact Luxury untuk unit sewa premium. Kebutuhan: compact kitchen pantry, lemari pakaian 2 pintu menyatu dengan meja kerja, backdrop TV panel marmer sintetis dengan ambalan gantung, partisi kisi-kisi pemisah tempat tidur, dan queen bed frame dengan storage laci di bawah."
                                data-details-en="24m² Studio Apartment full fit-out. Modern Compact Luxury concept for a premium rental unit. Requirements: compact kitchen pantry, 2-door wardrobe integrated with work desk, synthetic marble TV backdrop with floating shelves, wood slat bed divider, and queen bed frame with under-bed storage drawers.">
                                <span class="ai-preset-icon"><i class="fas fa-building"></i></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <span class="font-semibold text-xs truncate" style="color: var(--text-heading);" data-i18n="ai_est.preset_studio_title">Studio Apartment 24m²</span>
                                        <span class="text-[10px] shrink-0" style="color: var(--muted);">Compact</span>
                                    </div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);" data-i18n="ai_est.preset_studio_sub">Full fit-out, kitchen pantry, TV backdrop, bed storage...</p>
                                </div>
                            </button>

                            <button type="button"
                                class="preset-chip ai-preset-card group"
                                data-slug="living_room" data-size="25" data-style="Modern Luxury" data-grade="standard"
                                data-details-id="Living Room ukuran 5x5 meter (25m²). Gaya Modern Luxury mewah dan hangat. Kebutuhan: backdrop TV marmer gantung dengan ambient lighting, credenza bawah 3 meter finishing duco matte, partisi sekat ruangan minimalis kayu besi, dan penataan wall paneling aksen moulding halus."
                                data-details-en="Living Room measuring 5x5 meters (25m²). Warm Modern Luxury style. Requirements: floating marble TV backdrop with ambient lighting, 3-meter matte Duco credenza, minimalist wood-and-steel room divider, and subtle decorative wall molding panels.">
                                <span class="ai-preset-icon"><i class="fas fa-couch"></i></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <span class="font-semibold text-xs truncate" style="color: var(--text-heading);" data-i18n="ai_est.preset_living_title">Ruang Keluarga 25m²</span>
                                        <span class="text-[10px] shrink-0" style="color: var(--muted);">Luxury</span>
                                    </div>
                                    <p class="text-[11px] truncate" style="color: var(--muted);" data-i18n="ai_est.preset_living_sub">Backdrop TV marmer, credenza gantung, kisi-kisi partisi...</p>
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- Structured Parameter Inputs --}}
                    <div class="p-5 sm:p-6 rounded-2xl border space-y-5"
                        style="background-color: var(--card-bg); border-color: var(--line);">
                        <div class="text-xs font-bold uppercase tracking-wider flex items-center justify-between gap-2 flex-wrap"
                            style="color: var(--text-heading);">
                            <span class="flex items-center gap-2">
                                <i class="fas fa-sliders-h" style="color: var(--accent);"></i>
                                <span data-i18n="ai_est.specs_title">Spesifikasi Ruangan</span>
                            </span>
                            <span class="text-[11px] font-normal" style="color: var(--muted);" data-i18n="ai_est.specs_sync">Tersinkronisasi otomatis ke prompt</span>
                        </div>

                        <div class="ai-param-grid">
                            {{-- Service / Room Type --}}
                            <div>
                                <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);"
                                    for="param-service-trigger" data-i18n="ai_est.lbl_room">Tipe Ruangan / Layanan</label>
                                <div class="est-dropdown ai-custom-dropdown" data-target="param-service">
                                    <select id="param-service" class="est-dropdown-native" tabindex="-1" aria-hidden="true">
                                        <option value="" data-unit="m2" data-slug="" data-label-id="-- Pilih Tipe Ruangan --" data-label-en="-- Select Room Type --">-- Pilih Tipe Ruangan --</option>
                                        @foreach($services as $svc)
                                            @php
                                                $sId = $serviceI18n[$svc->id]['id'] ?? $svc->name;
                                                $sEn = $serviceI18n[$svc->id]['en'] ?? $svc->name;
                                            @endphp
                                            <option value="{{ $svc->id }}"
                                                    data-slug="{{ $svc->slug }}"
                                                    data-unit="{{ $svc->unit }}"
                                                    data-unit-label="{{ $svc->unitLabel() }}"
                                                    data-label-id="{{ $sId }} ({{ $svc->unitLabel() }})"
                                                    data-label-en="{{ $sEn }} ({{ $svc->unitLabel() }})"
                                                    data-name="{{ $svc->name }}"
                                                    data-design-default="{{ $svc->design_fee_default_active ? '1' : '0' }}">
                                                {{ $sId }} ({{ $svc->unitLabel() }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="button" id="param-service-trigger" class="est-dropdown-trigger is-placeholder" aria-haspopup="listbox" aria-expanded="false">
                                        <span class="ai-dd-label">-- Pilih Tipe Ruangan --</span>
                                        <i class="fas fa-chevron-down est-dropdown-arrow"></i>
                                    </button>
                                    <div class="est-dropdown-menu" role="listbox"></div>
                                </div>
                            </div>

                            {{-- Room Area --}}
                            <div>
                                <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);"
                                    for="param-area">
                                    <span id="param-area-label" data-i18n="ai_est.lbl_area">Luas Area (m²)</span>
                                </label>
                                <div class="est-input-wrap">
                                    <input type="number" id="param-area" min="0.5" max="10000" step="0.5" placeholder="Contoh: 20" data-i18n-placeholder="ai_est.ph_area" class="est-input">
                                    <span class="est-unit-badge">m²</span>
                                </div>
                            </div>

                            {{-- Design Style --}}
                            <div>
                                <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);"
                                    for="param-style-trigger" data-i18n="ai_est.lbl_style">Gaya Desain</label>
                                <div class="est-dropdown ai-custom-dropdown" data-target="param-style">
                                    <select id="param-style" class="est-dropdown-native" tabindex="-1" aria-hidden="true">
                                        <option value="" data-label-id="-- Pilih Gaya Desain --" data-label-en="-- Select Design Style --">-- Pilih Gaya Desain --</option>
                                        <option value="Modern Minimalist" data-label-id="Modern Minimalist" data-label-en="Modern Minimalist">Modern Minimalist</option>
                                        <option value="Japandi Modern" data-label-id="Japandi Modern" data-label-en="Japandi Modern">Japandi Modern</option>
                                        <option value="Japandi Warm Wood" data-label-id="Japandi Warm Wood" data-label-en="Japandi Warm Wood">Japandi Warm Wood</option>
                                        <option value="Modern Compact Luxury" data-label-id="Modern Compact Luxury" data-label-en="Modern Compact Luxury">Modern Compact Luxury</option>
                                        <option value="Modern Luxury" data-label-id="Modern Luxury" data-label-en="Modern Luxury">Modern Luxury</option>
                                        <option value="Classic Contemporary" data-label-id="Classic Contemporary" data-label-en="Classic Contemporary">Classic Contemporary</option>
                                        <option value="Industrial Modern" data-label-id="Industrial Modern" data-label-en="Industrial Modern">Industrial Modern</option>
                                    </select>
                                    <button type="button" id="param-style-trigger" class="est-dropdown-trigger is-placeholder" aria-haspopup="listbox" aria-expanded="false">
                                        <span class="ai-dd-label">-- Pilih Gaya Desain --</span>
                                        <i class="fas fa-chevron-down est-dropdown-arrow"></i>
                                    </button>
                                    <div class="est-dropdown-menu" role="listbox"></div>
                                </div>
                            </div>

                            {{-- Finishing / Material Grade --}}
                            <div>
                                <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);"
                                    for="param-budget-trigger" data-i18n="ai_est.lbl_grade">Kelas Material / Finishing</label>
                                <div class="est-dropdown ai-custom-dropdown" data-target="param-budget">
                                    <select id="param-budget" class="est-dropdown-native" tabindex="-1" aria-hidden="true">
                                        @foreach($grades as $g)
                                            @php
                                                $gId = $gradeI18n[$g->slug]['id'] ?? ($g->name . ' — ' . $g->tagline);
                                                $gEn = $gradeI18n[$g->slug]['en'] ?? ($g->name . ' — ' . $g->tagline);
                                            @endphp
                                            <option value="{{ $g->slug }}"
                                                    data-label-id="{{ $gId }}"
                                                    data-label-en="{{ $gEn }}"
                                                    {{ $g->slug === 'standard' ? 'selected' : '' }}>
                                                {{ $gId }}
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

                        {{-- Dynamic Kitchen Set / Linear (m¹) Dimensions Panel --}}
                        <div id="kitchen-dimensions-panel" class="hidden pt-5 border-t space-y-4" style="border-color: var(--line);">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-2" style="color: var(--text-heading);">
                                    <i class="fas fa-ruler-horizontal" style="color: var(--accent);"></i>
                                    <span data-i18n="ai_est.kitchen_dim_title">Dimensi Panjang Kabinet (m¹)</span>
                                </span>
                                <span id="kitchen-nominal-badge" class="text-[11px] font-semibold px-3 py-1 rounded-full"
                                      style="background-color: rgba(181, 91, 72, 0.12); color: var(--accent);">
                                    — m¹
                                </span>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <div class="col-span-2 sm:col-span-1">
                                    <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);" for="param-shape-trigger" data-i18n="ai_est.lbl_shape">Bentuk</label>
                                    <div class="est-dropdown ai-custom-dropdown" data-target="param-shape">
                                        <select id="param-shape" class="est-dropdown-native" tabindex="-1" aria-hidden="true">
                                            <option value="L" data-label-id="Bentuk L (L-Shape)" data-label-en="L-Shape" selected>Bentuk L (L-Shape)</option>
                                            <option value="I" data-label-id="Bentuk I (Lurus)" data-label-en="I-Shape (Straight)">Bentuk I (Lurus)</option>
                                            <option value="U" data-label-id="Bentuk U (U-Shape)" data-label-en="U-Shape">Bentuk U (U-Shape)</option>
                                            <option value="custom" data-label-id="Custom" data-label-en="Custom">Custom</option>
                                        </select>
                                        <button type="button" id="param-shape-trigger" class="est-dropdown-trigger" aria-haspopup="listbox" aria-expanded="false">
                                            <span class="ai-dd-label">Bentuk L (L-Shape)</span>
                                            <i class="fas fa-chevron-down est-dropdown-arrow"></i>
                                        </button>
                                        <div class="est-dropdown-menu" role="listbox"></div>
                                    </div>
                                </div>

                                <div id="wrap-side-a">
                                    <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);" for="param-side-a" data-i18n="ai_est.lbl_side_a">Sisi A (m)</label>
                                    <div class="est-input-wrap">
                                        <input type="number" id="param-side-a" min="0.1" max="500" step="0.1" placeholder="3" class="est-input">
                                        <span class="est-unit-badge">m</span>
                                    </div>
                                </div>

                                <div id="wrap-side-b">
                                    <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);" for="param-side-b" data-i18n="ai_est.lbl_side_b">Sisi B (m)</label>
                                    <div class="est-input-wrap">
                                        <input type="number" id="param-side-b" min="0.1" max="500" step="0.1" placeholder="3" class="est-input">
                                        <span class="est-unit-badge">m</span>
                                    </div>
                                </div>

                                <div id="wrap-side-c" class="hidden">
                                    <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);" for="param-side-c" data-i18n="ai_est.lbl_side_c">Sisi C (m)</label>
                                    <div class="est-input-wrap">
                                        <input type="number" id="param-side-c" min="0.1" max="500" step="0.1" placeholder="2" class="est-input">
                                        <span class="est-unit-badge">m</span>
                                    </div>
                                </div>

                                <div id="wrap-custom-length" class="hidden col-span-2 sm:col-span-2">
                                    <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);" for="param-custom-length" data-i18n="ai_est.lbl_custom_len">Total Panjang Custom (m¹)</label>
                                    <div class="est-input-wrap">
                                        <input type="number" id="param-custom-length" min="0.1" max="500" step="0.1" placeholder="6" class="est-input">
                                        <span class="est-unit-badge">m¹</span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold uppercase tracking-wider mb-1.5" style="color: var(--text-heading);" for="param-island-length" data-i18n="ai_est.lbl_island">Island (opsional)</label>
                                    <div class="est-input-wrap">
                                        <input type="number" id="param-island-length" min="0.1" max="500" step="0.1" placeholder="—" class="est-input">
                                        <span class="est-unit-badge">m</span>
                                    </div>
                                </div>
                            </div>

                            <p class="text-[11px]" style="color: var(--muted);" data-i18n="ai_est.kitchen_dim_note">
                                Panjang nominal: I = A, L = A + B, U = A + B + C. Luas ruangan (m²) disimpan sebagai info pendukung, tidak dipakai sebagai panjang kabinet (m¹).
                            </p>
                        </div>

                        {{-- Design & Supervision Fee Toggle --}}
                        <div class="pt-4 border-t" style="border-color: var(--line);">
                            <label class="est-switch-row">
                                <span class="est-switch">
                                    <input type="checkbox" id="param-include-design" checked>
                                    <span class="est-switch-track">
                                        <span class="est-switch-thumb"></span>
                                    </span>
                                </span>
                                <div class="flex-1 min-w-0">
                                    <span class="text-xs font-semibold block" style="color: var(--text-heading);" data-i18n="ai_est.lbl_design_fee">
                                        Sertakan Jasa Desain 3D, DED &amp; Supervisi Proyek
                                    </span>
                                    <span class="text-[11px] block mt-0.5" style="color: var(--muted);" data-i18n="ai_est.desc_design_fee">
                                        Dihitung otomatis sesuai tarif resmi layanan studio.
                                    </span>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Inline Validation / Error Banner --}}
                    <div id="ai-form-error" role="alert" class="hidden p-4 rounded-xl border text-xs flex items-start justify-between gap-3"
                         style="background-color: rgba(181, 91, 72, 0.08); border-color: rgba(181, 91, 72, 0.35); color: var(--accent);">
                        <div class="flex items-start gap-2.5">
                            <i class="fas fa-exclamation-circle mt-0.5 shrink-0"></i>
                            <span id="ai-form-error-text"></span>
                        </div>
                        <button type="button" id="btn-retry-submit" class="hidden underline font-semibold shrink-0 cursor-pointer" data-i18n="ai_est.btn_retry">Coba Lagi</button>
                    </div>

                    {{-- Form Submission --}}
                    <form id="ai-estimator-form" novalidate>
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
                                <span data-i18n="ai_est.prompt_tip">Tips: Sebutkan dimensi ruangan, jenis furnitur, dan material yang diinginkan untuk estimasi yang semakin akurat.</span>
                            </p>
                        </div>

                        <button type="submit" id="btn-generate"
                            class="w-full py-4 rounded-2xl text-xs font-bold uppercase tracking-wider text-white transition-all hover:scale-[1.01] hover:opacity-95 flex justify-center items-center gap-2.5 shadow-lg shadow-[#b55b48]/25 cursor-pointer"
                            style="background-color: var(--accent);">
                            <i class="fas fa-magic text-amber-300"></i>
                            <span id="btn-generate-label" data-i18n="ai_est.btn_generate">Analisis &amp; Hitung RAB via AI</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Loading State (Hidden on Print) --}}
            <div id="loading-state" class="hidden text-center mt-12 mb-12 fade-up print-hidden" aria-live="polite">
                <div class="w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-5 border shadow-lg relative"
                    style="background-color: var(--card-bg); border-color: var(--line);">
                    <i class="fas fa-magic text-2xl text-amber-500 animate-spin"></i>
                    <span class="absolute -top-1 -right-1 flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#b55b48] opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-[#b55b48]"></span>
                    </span>
                </div>
                <h3 class="font-display font-semibold text-2xl mb-2" style="color: var(--text-heading);" data-i18n="ai_est.loading_title">
                    AI sedang menganalisis kebutuhan interior Anda dan menyusun estimasi biaya.
                </h3>
                <p class="text-xs max-w-md mx-auto leading-relaxed" style="color: var(--text-lead);" data-i18n="ai_est.loading_desc">
                    Memvalidasi satuan, cakupan paket, dan tarif resmi studio. Mohon tunggu sebentar.
                </p>
            </div>

            {{-- Result Section: Structured RAB Quotation Breakdown --}}
            <div id="result-section" class="hidden mt-12 shadow-xl border fade-up"
                style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow); border-radius: 22px; overflow: hidden;">

                {{-- Print-Only Professional Letterhead (Zero Duplicate Title!) --}}
                <div id="rab-print-header" class="hidden print-only">
                    <div class="print-lh-row">
                        <div class="print-lh-brand">
                            <img src="{{ asset('assets/images/logo-mark.png') }}" alt="Pratama Design Studio" class="print-logo">
                            <div>
                                <div class="print-company">PT Pratama Berkah Utama</div>
                                <div class="print-brand-sub">Pratama Design Studio &bull; Interior &amp; Exterior Design and Build</div>
                            </div>
                        </div>
                        <div class="print-lh-meta">
                            <div id="print-date-text"></div>
                            <span id="print-partial-pill" class="print-partial-pill hidden"></span>
                        </div>
                    </div>
                    <h1 class="print-doc-title" data-i18n="ai_est.print_doc_title">Estimasi Rencana Anggaran Biaya Interior</h1>
                </div>

                {{-- Screen Quotation Header Banner (Hidden on Print) --}}
                <div id="rab-screen-header" class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 text-white print-hidden"
                    style="background-color: var(--accent); padding: 22px 30px;">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-white/85" data-i18n="ai_est.draft_badge">Draf Rencana Anggaran Biaya</span>
                            <span id="rab-source-badge" class="text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-white/15 border border-white/25 text-white"></span>
                            <span id="rab-partial-badge" class="hidden text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-300/25 border border-amber-200/50 text-white" data-i18n="ai_est.badge_partial">Estimasi Parsial</span>
                        </div>
                        <h2 class="font-display font-semibold text-2xl text-white flex items-center gap-2">
                            <i class="fas fa-file-invoice-dollar text-lg"></i>
                            <span data-i18n="ai_est.draft_title">Estimasi RAB Interior</span>
                        </h2>
                    </div>
                    <div class="flex flex-col items-start sm:items-end gap-1 shrink-0">
                        <button type="button" onclick="window.print()"
                            class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/15 hover:bg-white/25 text-white border border-white/25 transition-all flex items-center gap-1.5 shadow-sm cursor-pointer">
                            <i class="fas fa-print"></i>
                            <span data-i18n="ai_est.btn_print">Cetak PDF</span>
                        </button>
                        <span class="text-[10px] text-white/75" data-i18n="ai_est.print_tip">Tips cetak: pilih A4 &amp; nonaktifkan Headers and Footers.</span>
                    </div>
                </div>

                <div class="rab-body-wrap space-y-5" style="padding: 26px 30px;">

                    {{-- Clarification Alert --}}
                    <div id="rab-clarification-box" class="hidden p-4 rounded-2xl border rab-keep-together"
                         style="background-color: rgba(217, 119, 6, 0.08); border-color: rgba(217, 119, 6, 0.35);">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-question-circle text-sm mt-0.5 shrink-0" style="color: #b45309;"></i>
                            <div class="space-y-1 text-xs">
                                <div class="font-bold uppercase tracking-wider text-[11px]" style="color: #b45309;" data-i18n="ai_est.clarify_title">Perlu Klarifikasi Dimensi / Data</div>
                                <ul id="rab-clarification-list" class="list-disc pl-4 space-y-1" style="color: var(--text-lead);"></ul>
                            </div>
                        </div>
                    </div>

                    {{-- Project Summary Grid --}}
                    <div class="rab-summary-grid grid grid-cols-2 sm:grid-cols-3 gap-3 p-4 rounded-2xl border text-xs rab-keep-together"
                         style="background-color: var(--paper); border-color: var(--line);">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider font-semibold block" style="color: var(--muted);" data-i18n="ai_est.sum_service">Layanan</span>
                            <span id="sum-service" class="font-semibold" style="color: var(--text-heading);">-</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider font-semibold block" style="color: var(--muted);" data-i18n="ai_est.sum_room">Tipe Ruangan</span>
                            <span id="sum-room" class="font-semibold" style="color: var(--text-heading);">-</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider font-semibold block" style="color: var(--muted);" data-i18n="ai_est.sum_grade">Kelas Material</span>
                            <span id="sum-grade" class="font-semibold" style="color: var(--text-heading);">-</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider font-semibold block" style="color: var(--muted);" data-i18n="ai_est.sum_style">Gaya Desain</span>
                            <span id="sum-style" class="font-semibold" style="color: var(--text-heading);">-</span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-[10px] uppercase tracking-wider font-semibold block" style="color: var(--muted);" data-i18n="ai_est.sum_basis">Dimensi &amp; Dasar Hitung</span>
                            <span id="sum-basis" class="font-semibold" style="color: var(--accent);">-</span>
                        </div>
                        <div class="col-span-2 sm:col-span-3 pt-2 border-t flex items-center justify-between gap-2 flex-wrap" style="border-color: var(--line);">
                            <span class="text-[10px] uppercase tracking-wider font-semibold" style="color: var(--muted);" data-i18n="ai_est.sum_design">Jasa Desain &amp; Supervisi</span>
                            <span id="sum-design-text" class="font-semibold" style="color: var(--text-heading);">-</span>
                        </div>
                    </div>

                    {{-- Table of Work Items (Responsive + Non-Wrapping Rupiah!) --}}
                    <div class="rab-table-wrap rounded-2xl overflow-x-auto border" style="border-color: var(--line);">
                        <table class="w-full text-xs sm:text-sm text-left ai-rab-table">
                            <thead class="text-[10px] sm:text-[11px] uppercase tracking-wider"
                                style="background-color: var(--paper); color: var(--text-heading);">
                                <tr>
                                    <th class="px-3.5 py-3 border-b w-9" style="border-color: var(--line);" data-i18n="ai_est.col_no">No</th>
                                    <th class="px-3.5 py-3 border-b" style="border-color: var(--line);" data-i18n="ai_est.col_item">Rincian Pekerjaan / Material</th>
                                    <th class="px-2.5 py-3 border-b text-center whitespace-nowrap" style="border-color: var(--line);" data-i18n="ai_est.col_vol">Vol</th>
                                    <th class="px-2.5 py-3 border-b text-center whitespace-nowrap" style="border-color: var(--line);" data-i18n="ai_est.col_unit">Sat</th>
                                    <th class="px-3.5 py-3 border-b text-right whitespace-nowrap" style="border-color: var(--line);" data-i18n="ai_est.col_rate">Tarif Satuan</th>
                                    <th class="px-3.5 py-3 border-b text-right whitespace-nowrap" style="border-color: var(--line);" data-i18n="ai_est.col_subtotal">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="rab-table-body" class="divide-y text-xs" style="divide-color: var(--line);"></tbody>
                            <tfoot>
                                <tr class="font-bold border-t rab-keep-together" style="background-color: var(--paper); border-color: var(--line);">
                                    <td colspan="5" class="px-3.5 py-3.5 text-right uppercase tracking-wider text-xs"
                                        style="color: var(--text-heading);" data-i18n="ai_est.grand_total">Total Estimasi RAB:</td>
                                    <td class="px-3.5 py-3.5 text-right font-display text-xl sm:text-2xl font-bold ai-rp-cell"
                                        style="color: var(--accent);" id="rab-grand-total">Rp0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Partial Estimate Notice Right Next to Total --}}
                    <div id="rab-partial-notice" class="hidden px-4 py-3 rounded-xl border text-xs flex items-start gap-2.5 rab-keep-together"
                         style="background-color: rgba(181, 91, 72, 0.06); border-color: rgba(181, 91, 72, 0.25); color: var(--text-lead);">
                        <i class="fas fa-info-circle mt-0.5 shrink-0" style="color: var(--accent);"></i>
                        <span id="rab-partial-notice-text"></span>
                    </div>

                    {{-- Natural Page-2 Flow Details Section (No Forced Blank Page!) --}}
                    <div class="rab-details-flow space-y-3.5">
                        <details id="acc-included" class="hidden rab-acc rounded-2xl border p-4" style="background-color: var(--paper); border-color: var(--line);" open>
                            <summary class="text-xs font-bold uppercase tracking-wider cursor-pointer flex items-center justify-between gap-2" style="color: var(--text-heading);">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-emerald-600 print-hidden"></i>
                                    <span data-i18n="ai_est.sec_included">Komponen Termasuk Paket</span>
                                </span>
                                <span id="acc-included-count" class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-700 print-hidden">0</span>
                            </summary>
                            <ul id="rab-included-list" class="mt-3 space-y-1.5 text-xs" style="color: var(--text-lead);"></ul>
                        </details>

                        <details id="acc-pending" class="hidden rab-acc rounded-2xl border p-4" style="background-color: rgba(181, 91, 72, 0.04); border-color: rgba(181, 91, 72, 0.25);" open>
                            <summary class="text-xs font-bold uppercase tracking-wider cursor-pointer flex items-center justify-between gap-2" style="color: var(--text-heading);">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-clipboard-list print-hidden" style="color: var(--accent);"></i>
                                    <span data-i18n="ai_est.sec_pending">Kebutuhan Khusus / Perlu Konfirmasi Harga</span>
                                </span>
                                <span id="acc-pending-count" class="text-[11px] font-semibold px-2 py-0.5 rounded-full print-hidden" style="background-color: rgba(181, 91, 72, 0.14); color: var(--accent);">0</span>
                            </summary>
                            <ul id="rab-pending-list" class="mt-3 space-y-1.5 text-xs" style="color: var(--text-lead);"></ul>
                        </details>

                        <details id="acc-assumptions" class="hidden rab-acc rounded-2xl border p-4" style="background-color: var(--paper); border-color: var(--line);">
                            <summary class="text-xs font-bold uppercase tracking-wider cursor-pointer flex items-center justify-between gap-2" style="color: var(--text-heading);">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-info-circle print-hidden" style="color: var(--muted);"></i>
                                    <span data-i18n="ai_est.sec_assumptions">Asumsi Perhitungan</span>
                                </span>
                                <span id="acc-assumptions-count" class="text-[11px] font-semibold px-2 py-0.5 rounded-full print-hidden" style="background-color: var(--line); color: var(--muted);">0</span>
                            </summary>
                            <ul id="rab-assumptions-list" class="mt-3 list-disc pl-5 space-y-1 text-xs" style="color: var(--text-lead);"></ul>
                        </details>

                        {{-- Closing Group: Keep Notes + Disclaimer together so Disclaimer is NEVER orphaned on print --}}
                        <div class="rab-closing-group space-y-3.5">
                            {{-- Recommendations Bullet Card --}}
                            <div class="p-4 rounded-2xl border rab-keep-together" style="background-color: var(--paper); border-color: var(--line);">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 text-white print-hidden"
                                         style="background-color: var(--accent);">
                                        <i class="fas fa-comment-dots text-xs"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4 class="text-xs font-bold uppercase tracking-wider mb-1.5"
                                            style="color: var(--text-heading);" data-i18n="ai_est.notes_title">Catatan &amp; Saran Desain:</h4>
                                        <p id="rab-source-fallback-note" class="hidden text-xs leading-relaxed mb-2 font-medium" style="color: var(--accent);"></p>
                                        <ul id="rab-recommendations-list" class="list-disc pl-4 space-y-1 text-xs leading-relaxed" style="color: var(--text-lead);"></ul>
                                    </div>
                                </div>
                            </div>

                            {{-- Official Bilingual Disclaimer --}}
                            <div class="p-4 rounded-2xl border rab-keep-together"
                                 style="background-color: rgba(181, 91, 72, 0.06); border-color: rgba(181, 91, 72, 0.25);">
                                <div class="flex items-start gap-2.5">
                                    <i class="fas fa-exclamation-triangle text-xs mt-0.5 shrink-0 print-hidden" style="color: var(--accent);"></i>
                                    <div>
                                        <div class="text-[11px] font-bold uppercase tracking-wider mb-1" style="color: var(--accent);" data-i18n="est.disclaimer_title">
                                            Catatan Penting (Disclaimer):
                                        </div>
                                        <p class="text-[11px] leading-relaxed" style="color: var(--text-lead);" id="rab-disclaimer">{{ $disclaimerI18n['id'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Next Step Actions (Hidden on Print) --}}
                    <div class="print-hidden flex flex-wrap justify-center items-center gap-3 pt-1">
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

    <style>
        .print-only { display: none; }
        .ai-rab-table th,
        .ai-rab-table td { vertical-align: top; }
        .ai-rp-cell {
            white-space: nowrap !important;
            font-variant-numeric: tabular-nums;
        }
        .rab-status-pill {
            display: inline-block;
            font-size: 9.5px;
            font-weight: 700;
            line-height: 1.25;
            padding: 2px 7px;
            border-radius: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .rab-status-included { background: rgba(16, 185, 129, 0.14); color: #047857; }
        .rab-status-pending { background: rgba(181, 91, 72, 0.14); color: #9c3d2a; }
        html[data-theme="dark"] .rab-status-included,
        body.dark-theme .rab-status-included { color: #6ee7b7; background: rgba(16, 185, 129, 0.22); }
        html[data-theme="dark"] .rab-status-pending,
        body.dark-theme .rab-status-pending { color: #f1b3a6; background: rgba(181, 91, 72, 0.28); }

        @page {
            size: A4 portrait;
            margin: 9mm 10mm;
        }

        @media print {
            /* Force clean light palette variables even when printing from Dark Mode */
            html,
            body,
            html[data-theme="dark"],
            html.dark-theme,
            body.dark-theme,
            :root {
                --paper: #f7f5f0 !important;
                --paper-2: #eeeae2 !important;
                --card-bg: #ffffff !important;
                --card-border: #d9d3c9 !important;
                --card-shadow: none !important;
                --text-heading: #241f1a !important;
                --text-lead: #3f3830 !important;
                --muted: #5c5347 !important;
                --line: #d9d3c9 !important;
                --accent: #b55b48 !important;
                --brown-deep: #241f1a !important;
                background: #ffffff !important;
                background-image: none !important;
                color: #1f1b16 !important;
                margin: 0 !important;
                padding: 0 !important;
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
                font-size: 9.5pt !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Kill dark-theme fixed paper backdrop pseudo-elements during print */
            html::before,
            html::after,
            body::before,
            body::after,
            html[data-theme="dark"] body::before,
            body.dark-theme::before {
                display: none !important;
                content: none !important;
                background: none !important;
                background-image: none !important;
            }

            /* Cleanly hide ALL chrome & non-RAB sections so zero blank pages remain */
            header,
            footer,
            nav,
            dialog,
            .site-header,
            .site-header-spacer,
            .mobile-menu,
            .subpage-hero,
            .subpage-hero-banner,
            .page-hero,
            .contact-footer,
            #pramaChatbotWidget,
            .scroll-top-btn,
            .back-to-top,
            #flash-success,
            #flash-error,
            .print-hidden,
            #ai-form-card,
            #loading-state,
            #rab-screen-header {
                display: none !important;
            }

            main,
            #ai-est-section,
            #ai-est-container {
                display: block !important;
                width: 100% !important;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                min-height: 0 !important;
                height: auto !important;
                background: #ffffff !important;
                overflow: visible !important;
            }

            #result-section {
                display: block !important;
                position: static !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                background: #ffffff !important;
                color: #1f1b16 !important;
                transform: none !important;
                animation: none !important;
                opacity: 1 !important;
                overflow: visible !important;
            }

            .print-only { display: block !important; }
            #rab-print-header {
                border-bottom: 2px solid #b55b48;
                padding-bottom: 7px;
                margin-bottom: 9px;
            }
            .print-lh-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
            }
            .print-lh-brand {
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .print-logo {
                width: 32px;
                height: 32px;
                object-fit: contain;
            }
            .print-company {
                font-size: 12.5pt;
                font-weight: 700;
                color: #241f1a;
                line-height: 1.2;
            }
            .print-brand-sub {
                font-size: 8pt;
                color: #5c5347;
            }
            .print-lh-meta {
                text-align: right;
                font-size: 8pt;
                color: #5c5347;
            }
            .print-partial-pill {
                display: inline-block;
                margin-top: 2px;
                padding: 1.5px 8px;
                border-radius: 99px;
                background: #fdf2ef;
                border: 1px solid #b55b48;
                color: #9c3d2a;
                font-size: 7.5pt;
                font-weight: 700;
            }
            .print-doc-title {
                margin: 7px 0 0;
                font-family: 'Cormorant Garamond', Georgia, serif;
                font-size: 16.5pt;
                font-weight: 700;
                color: #241f1a;
            }

            .rab-body-wrap {
                padding: 0 !important;
            }
            .rab-body-wrap > * + * {
                margin-top: 8px !important;
            }
            .rab-details-flow > * + * {
                margin-top: 7px !important;
            }
            .rab-summary-grid,
            .rab-acc,
            #rab-partial-notice,
            #rab-clarification-box,
            .rab-closing-group > div {
                background: #fbfaf8 !important;
                border: 1px solid #d9d3c9 !important;
                border-radius: 7px !important;
                color: #1f1b16 !important;
                padding: 7px 10px !important;
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .rab-closing-group {
                page-break-inside: avoid;
                break-inside: avoid;
                background: transparent !important;
                border: none !important;
                padding: 0 !important;
            }
            .rab-closing-group > * + * {
                margin-top: 6px !important;
            }
            .rab-closing-group > div:last-child {
                background: #fdf6f4 !important;
                border-color: #dfbbb2 !important;
            }
            .rab-summary-grid {
                gap: 6px 10px !important;
            }
            .rab-details-flow ul {
                margin-top: 4px !important;
            }
            .rab-details-flow li,
            .rab-details-flow p {
                font-size: 8.2pt !important;
                line-height: 1.32 !important;
            }
            .rab-summary-grid span,
            #result-section div,
            #result-section h4,
            #result-section strong,
            #result-section td,
            #result-section th,
            #result-section li,
            #result-section p,
            #result-section summary {
                color: #1f1b16 !important;
            }
            #result-section .print-brand-sub,
            #result-section .print-lh-meta,
            #result-section .ai-rab-table td div.text-\[11px\] {
                color: #5c5347 !important;
            }
            #result-section .print-partial-pill {
                color: #9c3d2a !important;
            }
            #rab-grand-total,
            #sum-basis {
                color: #9c3d2a !important;
            }

            .rab-table-wrap {
                overflow: visible !important;
                border: 1px solid #d9d3c9 !important;
                border-radius: 8px !important;
                background: #ffffff !important;
            }
            .ai-rab-table {
                background: #ffffff !important;
                border-collapse: collapse !important;
            }
            .ai-rab-table thead { display: table-header-group; }
            .ai-rab-table tfoot { display: table-row-group; }
            .ai-rab-table tbody tr,
            .ai-rab-table tbody td {
                background: #ffffff !important;
                color: #1f1b16 !important;
            }
            .ai-rab-table tfoot tr,
            .ai-rab-table tfoot td {
                background: #f2efe9 !important;
                color: #1f1b16 !important;
                border-top: 1.5px solid #b55b48 !important;
            }
            .ai-rab-table tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .ai-rab-table th,
            .ai-rab-table td {
                padding: 5px 7px !important;
                font-size: 8.6pt !important;
                border-color: #d9d3c9 !important;
            }
            .ai-rab-table th {
                background: #f2efe9 !important;
                color: #241f1a !important;
            }
            .rab-keep-together {
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .rab-details-flow summary {
                list-style: none !important;
                page-break-after: avoid;
                break-after: avoid;
                margin-bottom: 4px;
            }
            .rab-details-flow summary::-webkit-details-marker { display: none; }
            .rab-status-included {
                background: #e6f6ef !important;
                color: #065f46 !important;
            }
            .rab-status-pending {
                background: #fdf2ef !important;
                color: #9c3d2a !important;
            }
        }
    </style>

@endsection

@section('scripts')
    <script>
        (function () {
            const DISCLAIMER_I18N = @json($disclaimerI18n);
            let isSubmitting = false;
            let lastEstimateResponse = null;
            window._lastAiSummary = '';

            function currentLang() {
                return document.documentElement.getAttribute('data-lang') === 'en' ? 'en' : 'id';
            }

            function t(key, fallback) {
                const lang = currentLang();
                const dict = window.PRATAMA_TRANSLATIONS && window.PRATAMA_TRANSLATIONS[lang];
                return (dict && dict[key] !== undefined) ? dict[key] : fallback;
            }

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            // Custom Animated Dropdowns with Bilingual Labels
            const aiDropdownSyncers = {};
            const wrappers = document.querySelectorAll('.ai-custom-dropdown');

            function closeAllDropdowns(except) {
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

                function getOptionLabel(opt) {
                    const lang = currentLang();
                    const attr = lang === 'en' ? opt.dataset.labelEn : opt.dataset.labelId;
                    return (attr || opt.textContent || '').trim();
                }

                function sync() {
                    const val = select.value;
                    const opt = select.options[select.selectedIndex];
                    if (opt) {
                        labelEl.textContent = getOptionLabel(opt);
                        trigger.classList.toggle('is-placeholder', val === '');
                    }
                    menu.querySelectorAll('.est-dropdown-option').forEach((btn, idx) => {
                        const o = select.options[idx];
                        const span = btn.querySelector('span');
                        if (o && span) span.textContent = getOptionLabel(o);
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
                    span.textContent = getOptionLabel(opt);
                    btn.appendChild(span);

                    btn.addEventListener('click', () => {
                        select.value = opt.value;
                        sync();
                        closeAllDropdowns(null);
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    });

                    menu.appendChild(btn);
                });

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const willOpen = !wrap.classList.contains('is-open');
                    closeAllDropdowns(wrap);
                    wrap.classList.toggle('is-open', willOpen);
                    trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                });

                sync();
            });

            document.addEventListener('click', () => closeAllDropdowns(null));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeAllDropdowns(null);
            });

            // Dynamic Kitchen / Linear Dimension Panel
            const serviceSel   = document.getElementById('param-service');
            const shapeSel     = document.getElementById('param-shape');
            const kitchenPanel = document.getElementById('kitchen-dimensions-panel');
            const nominalBadge = document.getElementById('kitchen-nominal-badge');
            const sideAEl      = document.getElementById('param-side-a');
            const sideBEl      = document.getElementById('param-side-b');
            const sideCEl      = document.getElementById('param-side-c');
            const customLenEl  = document.getElementById('param-custom-length');
            const islandLenEl  = document.getElementById('param-island-length');
            const areaEl       = document.getElementById('param-area');
            const areaLbl      = document.getElementById('param-area-label');
            const designFeeChk = document.getElementById('param-include-design');

            function isSelectedServiceLinear() {
                const opt = serviceSel?.options[serviceSel.selectedIndex];
                return opt?.dataset?.unit === 'm1';
            }

            function updateKitchenPanel(resetDesignDefault = true) {
                const linear = isSelectedServiceLinear();
                kitchenPanel?.classList.toggle('hidden', !linear);
                if (areaLbl) {
                    areaLbl.textContent = linear
                        ? t('ai_est.lbl_area_support', currentLang() === 'en' ? 'Room Area — Support Info (m²)' : 'Luas Ruangan — Pendukung (m²)')
                        : t('ai_est.lbl_area', currentLang() === 'en' ? 'Room Area (m²)' : 'Luas Area (m²)');
                }

                const opt = serviceSel?.options[serviceSel.selectedIndex];
                if (resetDesignDefault && designFeeChk && opt?.value && opt.dataset.designDefault !== undefined) {
                    designFeeChk.checked = opt.dataset.designDefault === '1';
                }

                updateShapeFields();
            }

            function updateShapeFields() {
                const shape = (shapeSel?.value || 'L').toUpperCase();
                document.getElementById('wrap-side-a')?.classList.toggle('hidden', shape === 'CUSTOM');
                document.getElementById('wrap-side-b')?.classList.toggle('hidden', shape !== 'L' && shape !== 'U');
                document.getElementById('wrap-side-c')?.classList.toggle('hidden', shape !== 'U');
                document.getElementById('wrap-custom-length')?.classList.toggle('hidden', shape !== 'CUSTOM');

                const a = parseFloat(sideAEl?.value) || 0;
                const b = parseFloat(sideBEl?.value) || 0;
                const c = parseFloat(sideCEl?.value) || 0;
                const custom = parseFloat(customLenEl?.value) || 0;

                let expr = '';
                if (shape === 'I' && a > 0) expr = `${a} m¹`;
                else if (shape === 'L' && a > 0 && b > 0) expr = `${a} + ${b} = ${a + b} m¹`;
                else if (shape === 'U' && a > 0 && b > 0 && c > 0) expr = `${a} + ${b} + ${c} = ${a + b + c} m¹`;
                else if (shape === 'CUSTOM' && custom > 0) expr = `${custom} m¹`;

                if (nominalBadge) nominalBadge.textContent = expr || '— m¹';
            }

            serviceSel?.addEventListener('change', () => updateKitchenPanel(true));
            shapeSel?.addEventListener('change', updateShapeFields);
            [sideAEl, sideBEl, sideCEl, customLenEl].forEach(el => el?.addEventListener('input', updateShapeFields));

            function showError(msg, showRetry = false) {
                const box = document.getElementById('ai-form-error');
                const txt = document.getElementById('ai-form-error-text');
                const retryBtn = document.getElementById('btn-retry-submit');
                if (txt) txt.textContent = msg;
                if (retryBtn) retryBtn.classList.toggle('hidden', !showRetry);
                box?.classList.remove('hidden');
            }

            function hideError() {
                document.getElementById('ai-form-error')?.classList.add('hidden');
            }

            document.getElementById('btn-retry-submit')?.addEventListener('click', () => {
                hideError();
                document.getElementById('ai-estimator-form')?.dispatchEvent(new Event('submit', { cancelable: true }));
            });

            // Quick Presets Handler (bilingual text based on active language)
            document.querySelectorAll('.preset-chip').forEach(btn => {
                btn.addEventListener('click', function () {
                    hideError();
                    const lang = currentLang();
                    const promptEl = document.getElementById('prompt');
                    promptEl.value = (lang === 'en' ? this.dataset.detailsEn : this.dataset.detailsId) || '';

                    if (this.dataset.slug && serviceSel) {
                        const matchOpt = Array.from(serviceSel.options).find(o => o.dataset.slug === this.dataset.slug);
                        if (matchOpt) {
                            serviceSel.value = matchOpt.value;
                            aiDropdownSyncers['param-service']?.();
                            updateKitchenPanel(true);
                        }
                    }

                    if (this.dataset.shape && shapeSel) {
                        shapeSel.value = this.dataset.shape;
                        aiDropdownSyncers['param-shape']?.();
                    }
                    if (sideAEl) sideAEl.value = this.dataset.sideA || '';
                    if (sideBEl) sideBEl.value = this.dataset.sideB || '';
                    if (sideCEl) sideCEl.value = this.dataset.sideC || '';
                    if (customLenEl) customLenEl.value = this.dataset.customLength || '';
                    if (islandLenEl) islandLenEl.value = '';
                    updateShapeFields();

                    if (areaEl && this.dataset.size) areaEl.value = this.dataset.size;
                    if (this.dataset.style) {
                        const styleSel = document.getElementById('param-style');
                        if (styleSel) {
                            styleSel.value = this.dataset.style;
                            aiDropdownSyncers['param-style']?.();
                        }
                    }
                    if (this.dataset.grade) {
                        const gradeSel = document.getElementById('param-budget');
                        if (gradeSel) {
                            gradeSel.value = this.dataset.grade;
                            aiDropdownSyncers['param-budget']?.();
                        }
                    }
                    promptEl.focus();
                });
            });

            // Form Submit Handler
            document.getElementById('ai-estimator-form').addEventListener('submit', async function (e) {
                e.preventDefault();
                if (isSubmitting) return;

                hideError();
                const reqLang = currentLang();
                const promptText = document.getElementById('prompt').value.trim();

                if (!promptText) {
                    showError(reqLang === 'en'
                        ? 'Please describe your room needs or select a quick preset first.'
                        : 'Silakan jelaskan kebutuhan ruangan Anda atau pilih salah satu inspirasi cepat terlebih dahulu.');
                    return;
                }

                const selectedSvcOpt = serviceSel?.options[serviceSel.selectedIndex];
                const linear = isSelectedServiceLinear();

                const payload = {
                    prompt: promptText,
                    service_id: serviceSel?.value ? parseInt(serviceSel.value, 10) : null,
                    room_type: selectedSvcOpt?.dataset?.name || null,
                    grade: document.getElementById('param-budget')?.value || 'standard',
                    style: document.getElementById('param-style')?.value || null,
                    room_area: areaEl?.value ? parseFloat(areaEl.value) : null,
                    include_design_fee: designFeeChk ? designFeeChk.checked : true,
                    lang: reqLang,
                };

                if (linear) {
                    payload.shape = shapeSel?.value || null;
                    if (sideAEl?.value) payload.side_a = parseFloat(sideAEl.value);
                    if (sideBEl?.value) payload.side_b = parseFloat(sideBEl.value);
                    if (sideCEl?.value) payload.side_c = parseFloat(sideCEl.value);
                    if (customLenEl?.value) payload.custom_length = parseFloat(customLenEl.value);
                    if (islandLenEl?.value) payload.island_length = parseFloat(islandLenEl.value);
                }

                const btn = document.getElementById('btn-generate');
                const btnLabel = document.getElementById('btn-generate-label');
                const loading = document.getElementById('loading-state');
                const resultSection = document.getElementById('result-section');

                isSubmitting = true;
                btn.disabled = true;
                btn.classList.add('opacity-70');
                if (btnLabel) {
                    btnLabel.textContent = reqLang === 'en' ? 'Analyzing BoQ...' : 'Sedang Menganalisis RAB...';
                }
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
                        body: JSON.stringify(payload)
                    });

                    const res = await response.json();
                    if (!response.ok) {
                        const langNow = currentLang();
                        throw new Error(res.error || (langNow === 'en'
                            ? 'Unable to process the estimate right now. Please try again.'
                            : 'Estimasi belum dapat diproses saat ini. Silakan coba lagi.'));
                    }

                    lastEstimateResponse = res;
                    // Render in whatever language is CURRENTLY active at completion time!
                    renderResultFromLocale(currentLang());
                    resultSection.classList.remove('hidden');
                    resultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                } catch (error) {
                    const langNow = currentLang();
                    showError(error.message || (langNow === 'en'
                        ? 'A network error occurred. Please check your connection and retry.'
                        : 'Terjadi gangguan jaringan. Silakan periksa koneksi Anda lalu coba lagi.'), true);
                } finally {
                    isSubmitting = false;
                    btn.disabled = false;
                    btn.classList.remove('opacity-70');
                    if (btnLabel) {
                        const langNow = currentLang();
                        btnLabel.textContent = t('ai_est.btn_generate', langNow === 'en' ? 'Analyze & Calculate BoQ via AI' : 'Analisis & Hitung RAB via AI');
                    }
                    loading.classList.add('hidden');
                }
            });

            function renderResultFromLocale(lang) {
                if (!lastEstimateResponse) return;
                const view = (lastEstimateResponse.locales && lastEstimateResponse.locales[lang])
                    ? lastEstimateResponse.locales[lang]
                    : lastEstimateResponse;
                const totals  = lastEstimateResponse.totals || {};
                const summary = view.summary || {};
                const items   = (view.data && Array.isArray(view.data.items)) ? view.data.items : [];
                const isPartial = Boolean(lastEstimateResponse.is_partial);

                // Print Header Date & Partial Badge
                const printDate = document.getElementById('print-date-text');
                if (printDate) {
                    const dateStr = new Date().toLocaleDateString(lang === 'en' ? 'en-US' : 'id-ID', {
                        day: 'numeric', month: 'long', year: 'numeric'
                    });
                    printDate.textContent = (lang === 'en' ? 'Estimate Date: ' : 'Tanggal Estimasi: ') + dateStr;
                }
                const printPill = document.getElementById('print-partial-pill');
                if (printPill) {
                    printPill.textContent = view.partial_badge || (lang === 'en' ? 'Partial Estimate' : 'Estimasi Parsial');
                    printPill.classList.toggle('hidden', !isPartial);
                }

                // Badges
                const srcBadge = document.getElementById('rab-source-badge');
                if (srcBadge) srcBadge.textContent = view.source_label || '';
                const partBadge = document.getElementById('rab-partial-badge');
                if (partBadge) {
                    partBadge.textContent = view.partial_badge || (lang === 'en' ? 'Partial Estimate' : 'Estimasi Parsial');
                    partBadge.classList.toggle('hidden', !isPartial);
                }

                // Summary Grid
                document.getElementById('sum-service').textContent     = summary.service_name || '-';
                document.getElementById('sum-room').textContent        = summary.room_type || '-';
                document.getElementById('sum-grade').textContent       = summary.grade_name || '-';
                document.getElementById('sum-style').textContent       = summary.style || '-';
                document.getElementById('sum-basis').textContent       = summary.basis_text || '-';
                document.getElementById('sum-design-text').textContent = summary.design_fee_text || '-';

                // Clarification Box
                const clarBox  = document.getElementById('rab-clarification-box');
                const clarList = document.getElementById('rab-clarification-list');
                const questions = Array.isArray(view.clarification_questions) ? view.clarification_questions : [];
                if (lastEstimateResponse.clarification_required && questions.length > 0 && clarBox && clarList) {
                    clarList.innerHTML = questions.map(q => `<li>${escapeHtml(q)}</li>`).join('');
                    clarBox.classList.remove('hidden');
                } else {
                    clarBox?.classList.add('hidden');
                }

                // Table Rows (Strictly uses backend-formatted non-breaking Rupiah!)
                const tbody = document.getElementById('rab-table-body');
                tbody.innerHTML = items.map((item, idx) => {
                    const volStr = Number(item.volume).toLocaleString(lang === 'en' ? 'en-US' : 'id-ID', { maximumFractionDigits: 2 });
                    const specHtml = item.spec_note
                        ? `<div class="text-[11px] mt-0.5 leading-snug" style="color: var(--muted);">${escapeHtml(item.spec_note)}</div>`
                        : '';
                    return `
                        <tr class="transition-colors hover:bg-black/5 dark:hover:bg-white/5">
                            <td class="px-3.5 py-3 border-b" style="border-color: var(--line); color: var(--muted);">${idx + 1}</td>
                            <td class="px-3.5 py-3 border-b" style="border-color: var(--line);">
                                <div class="font-medium" style="color: var(--text-heading);">${escapeHtml(item.nama_pekerjaan)}</div>
                                ${specHtml}
                            </td>
                            <td class="px-2.5 py-3 border-b text-center font-semibold whitespace-nowrap" style="border-color: var(--line); color: var(--text-lead);">${escapeHtml(volStr)}</td>
                            <td class="px-2.5 py-3 border-b text-center whitespace-nowrap" style="border-color: var(--line); color: var(--muted);">${escapeHtml(item.satuan)}</td>
                            <td class="px-3.5 py-3 border-b text-right font-mono ai-rp-cell" style="border-color: var(--line); color: var(--text-lead);">${escapeHtml(item.harga_satuan_formatted || 'Rp0')}</td>
                            <td class="px-3.5 py-3 border-b text-right font-mono font-semibold ai-rp-cell" style="border-color: var(--line); color: var(--text-heading);">${escapeHtml(item.total_formatted || 'Rp0')}</td>
                        </tr>
                    `;
                }).join('');

                // Grand Total & Partial Notice
                document.getElementById('rab-grand-total').textContent = totals.grand_total_formatted || 'Rp0';
                const pNotice = document.getElementById('rab-partial-notice');
                const pText   = document.getElementById('rab-partial-notice-text');
                if (isPartial && view.partial_notice && pNotice && pText) {
                    pText.textContent = view.partial_notice;
                    pNotice.classList.remove('hidden');
                } else {
                    pNotice?.classList.add('hidden');
                }

                // Accordions: Included (localized status pill — NO raw enum!)
                const incItems = Array.isArray(view.included_items) ? view.included_items : [];
                const accInc   = document.getElementById('acc-included');
                if (incItems.length > 0 && accInc) {
                    document.getElementById('acc-included-count').textContent = incItems.length;
                    document.getElementById('rab-included-list').innerHTML = incItems.map(i => `
                        <li class="flex items-start gap-2">
                            <span class="rab-status-pill rab-status-included">${escapeHtml(i.classification_label || '')}</span>
                            <div><strong style="color: var(--text-heading);">${escapeHtml(i.name)}</strong> — <span>${escapeHtml(i.reason || '')}</span></div>
                        </li>
                    `).join('');
                    accInc.classList.remove('hidden');
                } else {
                    accInc?.classList.add('hidden');
                }

                // Accordions: Pending (UPGRADE + UNAVAILABLE + NEED_CONFIRMATION — localized pills!)
                const pendingItems = []
                    .concat(view.upgrade_items || [])
                    .concat(view.unavailable_items || [])
                    .concat(view.confirmation_items || []);
                const accPend = document.getElementById('acc-pending');
                if (pendingItems.length > 0 && accPend) {
                    document.getElementById('acc-pending-count').textContent = pendingItems.length;
                    document.getElementById('rab-pending-list').innerHTML = pendingItems.map(i => `
                        <li class="flex items-start gap-2">
                            <span class="rab-status-pill rab-status-pending">${escapeHtml(i.classification_label || '')}</span>
                            <div><strong style="color: var(--text-heading);">${escapeHtml(i.name)}</strong> — <span>${escapeHtml(i.reason || '')}</span></div>
                        </li>
                    `).join('');
                    accPend.classList.remove('hidden');
                } else {
                    accPend?.classList.add('hidden');
                }

                // Accordions: Assumptions
                const assumptions = Array.isArray(view.assumptions) ? view.assumptions : [];
                const accAssump   = document.getElementById('acc-assumptions');
                if (assumptions.length > 0 && accAssump) {
                    document.getElementById('acc-assumptions-count').textContent = assumptions.length;
                    document.getElementById('rab-assumptions-list').innerHTML = assumptions.map(a => `<li>${escapeHtml(a)}</li>`).join('');
                    accAssump.classList.remove('hidden');
                } else {
                    accAssump?.classList.add('hidden');
                }

                // Recommendations Bullet List + Fallback Notice
                const fbNote = document.getElementById('rab-source-fallback-note');
                if (fbNote) {
                    if (lastEstimateResponse.source !== '9router' && view.source_message) {
                        fbNote.textContent = view.source_message;
                        fbNote.classList.remove('hidden');
                    } else {
                        fbNote.classList.add('hidden');
                    }
                }
                const recs = Array.isArray(view.recommendations) ? view.recommendations : [];
                const recList = document.getElementById('rab-recommendations-list');
                if (recList) {
                    recList.innerHTML = recs.length > 0
                        ? recs.map(r => `<li>${escapeHtml(r)}</li>`).join('')
                        : `<li>${escapeHtml(view.source_message || '-')}</li>`;
                }

                // Bilingual Disclaimer
                const discEl = document.getElementById('rab-disclaimer');
                if (discEl) discEl.textContent = view.disclaimer || DISCLAIMER_I18N[lang] || '';

                // Canonical Copy & WhatsApp Export (ZERO recalculation!)
                window._lastAiSummary = view.export_summary || '';
                const waBtn = document.getElementById('btn-wa-consult');
                if (waBtn && view.whatsapp_url) {
                    waBtn.href = view.whatsapp_url;
                }
            }

            // Real-Time Language Switch Observer (NO recalculation, NO extra LLM request!)
            function onLanguageChanged() {
                const lang = currentLang();
                Object.keys(aiDropdownSyncers).forEach(k => aiDropdownSyncers[k]?.());
                updateKitchenPanel(false);
                if (isSubmitting) {
                    const btnLabel = document.getElementById('btn-generate-label');
                    if (btnLabel) btnLabel.textContent = lang === 'en' ? 'Analyzing BoQ...' : 'Sedang Menganalisis RAB...';
                }
                if (lastEstimateResponse) {
                    renderResultFromLocale(lang);
                } else {
                    const discEl = document.getElementById('rab-disclaimer');
                    if (discEl) discEl.textContent = DISCLAIMER_I18N[lang] || '';
                }
            }

            let lastObservedLang = currentLang();
            const langObserver = new MutationObserver(() => {
                const next = currentLang();
                if (next !== lastObservedLang) {
                    lastObservedLang = next;
                    onLanguageChanged();
                }
            });
            langObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['data-lang'] });

            // Guarantee ALL accordion content prints on PDF, then restore original state!
            let accordionStatesBeforePrint = [];
            window.addEventListener('beforeprint', () => {
                accordionStatesBeforePrint = [];
                document.querySelectorAll('#result-section details.rab-acc').forEach(el => {
                    if (!el.classList.contains('hidden')) {
                        accordionStatesBeforePrint.push({ el, wasOpen: el.open });
                        el.open = true;
                    }
                });
            });
            window.addEventListener('afterprint', () => {
                accordionStatesBeforePrint.forEach(item => { item.el.open = item.wasOpen; });
                accordionStatesBeforePrint = [];
            });

            // Copy BoQ Summary
            window.copyAiEstimate = function () {
                const lang = currentLang();
                if (!window._lastAiSummary) {
                    showError(lang === 'en' ? 'Please generate a BoQ estimate first.' : 'Silakan generate estimasi RAB terlebih dahulu.');
                    return;
                }
                navigator.clipboard.writeText(window._lastAiSummary).then(() => {
                    const el = document.getElementById('btn-ai-copy-text');
                    if (!el) return;
                    const orig = t('ai_est.btn_copy', el.textContent);
                    el.textContent = lang === 'en' ? '✓ BoQ Summary Copied!' : '✓ Ringkasan RAB Disalin!';
                    setTimeout(() => { el.textContent = t('ai_est.btn_copy', orig); }, 3000);
                }).catch(() => {
                    window.prompt(lang === 'en' ? 'Copy the BoQ summary below:' : 'Salin ringkasan RAB berikut:', window._lastAiSummary);
                });
            };

            // Initial sync on load in case stored language is EN
            onLanguageChanged();
        })();
    </script>
@endsection
