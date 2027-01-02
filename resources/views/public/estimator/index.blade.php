@extends('layouts.app')

@section('title', 'Cost Estimator')
@section('meta_description', 'Estimasi biaya desain interior & fit-out dengan kalkulator online Pratama Design Studio. Hitung estimasi awal biaya proyek Anda secara transparan.')

@section('content')

@php
    $groupedServices = $services->groupBy('category');
    $disclaimerText  = $setting->disclaimer_text ?: \App\Models\EstimatorSetting::DEFAULT_DISCLAIMER;
    $designFeeBadge  = match($setting->design_fee_type) {
        'percentage' => rtrim(rtrim(number_format($setting->design_fee_value, 2, '.', ''), '0'), '.') . '%',
        'per_unit'   => 'Rp ' . number_format($setting->design_fee_value, 0, ',', '.') . ' / m² atau m¹',
        'fixed'      => 'Rp ' . number_format($setting->design_fee_value, 0, ',', '.'),
        default      => '12.5%',
    };
@endphp

{{-- Subpage Hero with Database Image & Gradient Blend --}}
<x-subpage-hero
    title="Cost Estimator"
    title-key="est.page_title"
    eyebrow="Kalkulator Biaya Proyek"
    eyebrow-key="est.page_eyebrow"
    description="Hitung estimasi awal biaya desain interior & fit-out secara instan dan transparan sesuai kebutuhan ruangan Anda."
    desc-key="est.page_desc"
    :breadcrumbs="['Cost Estimator' => '']"
    image-keyword="living"
>
    {{-- Estimator Mode Switcher Tabs --}}
    <div class="est-mode-tabs">
        <a href="{{ route('estimator.index') }}" class="est-mode-tab is-active">
            <i class="fas fa-calculator"></i>
            <span data-i18n="est.tab_std">Kalkulator Standar</span>
        </a>
        <a href="{{ route('ai-estimator.index') }}" class="est-mode-tab">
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
{{-- ESTIMATOR TOOL SECTION                                        --}}
{{-- ============================================================ --}}
<section class="py-16 lg:py-24" style="background-color: var(--paper);">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-8 items-start">

            {{-- Left Column: Calculator Form (7 cols) --}}
            <div class="lg:col-span-7 rounded-2xl overflow-hidden shadow-sm border" style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                <div class="px-7 py-5 flex items-center justify-between" style="background-color: var(--brown-deep);">
                    <h2 class="font-semibold text-base flex items-center gap-2.5" style="color: #ffffff;">
                        <i class="fas fa-sliders-h text-sm" style="color: var(--accent);"></i>
                        <span data-i18n="est.param_header">Parameter Ruangan &amp; Proyek</span>
                    </h2>
                    <span class="text-xs hidden sm:inline" style="color: rgba(255, 255, 255, 0.72);" data-i18n="est.param_badge">Kustomisasi Lengkap</span>
                </div>

                <div class="p-7 space-y-6">

                    {{-- 1. Jenis Layanan (Custom Animated Dropdown) --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);" for="est_service_trigger">
                            <span data-i18n="est.service_label">Jenis Layanan / Segmen</span> <span style="color: var(--accent);">*</span>
                        </label>
                        <div class="est-dropdown" id="est_service_dropdown">
                            <select id="est_service_type" onchange="onServiceChange()" required class="est-dropdown-native" tabindex="-1" aria-hidden="true">
                                <option value="">-- Pilih Jenis Layanan Interior --</option>
                                @foreach($groupedServices as $groupName => $items)
                                    <optgroup label="{{ $groupName }}">
                                        @foreach($items as $svc)
                                            <option value="{{ $svc->slug }}"
                                                    data-id="{{ $svc->id }}"
                                                    data-unit="{{ $svc->unit }}"
                                                    data-unit-label="{{ $svc->unitLabel() }}"
                                                    data-eco="{{ (int) $svc->base_price_eco }}"
                                                    data-standard="{{ (int) $svc->base_price_standard }}"
                                                    data-premium="{{ (int) $svc->base_price_premium }}"
                                                    data-specs-eco="{{ $svc->material_specs_eco }}"
                                                    data-specs-standard="{{ $svc->material_specs_standard }}"
                                                    data-specs-premium="{{ $svc->material_specs_premium }}"
                                                    data-design-fee="{{ (int) $svc->design_supervision_fee }}"
                                                    data-design-fee-type="{{ $svc->design_fee_type }}"
                                                    data-design-default="{{ $svc->design_fee_default_active ? '1' : '0' }}"
                                                    data-desc="{{ $svc->description }}">
                                                {{ $svc->name }} ({{ $svc->unitLabel() }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>

                            <button type="button"
                                    id="est_service_trigger"
                                    class="est-dropdown-trigger is-placeholder"
                                    aria-haspopup="listbox"
                                    aria-expanded="false">
                                <span id="est_service_trigger_label" data-i18n="est.service_ph">-- Pilih Jenis Layanan Interior --</span>
                                <i class="fas fa-chevron-down est-dropdown-arrow"></i>
                            </button>

                            <div class="est-dropdown-menu" role="listbox" aria-label="Pilih Jenis Layanan Interior">
                                @foreach($groupedServices as $groupName => $items)
                                    <div class="est-dropdown-group">{{ $groupName }}</div>
                                    @foreach($items as $svc)
                                        <button type="button"
                                                class="est-dropdown-option"
                                                role="option"
                                                data-value="{{ $svc->slug }}"
                                                data-label="{{ $svc->name }} ({{ $svc->unitLabel() }})">
                                            <span>{{ $svc->name }}</span>
                                            <span class="est-dropdown-unit">{{ $svc->unitLabel() }}</span>
                                        </button>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>
                        <p id="service-desc-hint" class="text-[11px] mt-1.5" style="color: var(--muted);" data-i18n="est.service_hint">
                            Biaya per satuan disesuaikan dengan tingkat kerumitan dan satuan (m² untuk luas ruang, m¹ untuk furnitur memanjang).
                        </p>
                    </div>

                    {{-- 2. Dimensi / Luas Area --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);" for="est_area">
                            <span id="area-label-text" data-i18n="est.area_label">Perkiraan Luas Area (m²)</span> <span style="color: var(--accent);">*</span>
                        </label>
                        <div class="est-input-wrap">
                            <input type="number" id="est_area" min="0.5" step="0.5" required
                                   placeholder="Contoh: 36"
                                   data-i18n-placeholder="est.area_ph"
                                   oninput="calculate()"
                                   class="est-input">
                            <span id="area-unit-suffix" class="est-unit-badge">m²</span>
                        </div>
                        <p id="area-hint-text" class="text-[11px] mt-1.5" style="color: var(--muted);" data-i18n="est.area_hint">
                            Masukkan luas area (m²) atau panjang kabinet (m¹) yang direncanakan.
                        </p>
                    </div>

                    {{-- 3. Grade Kualitas Material (Eco, Standar, Premium) --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);" data-i18n="est.grade_label">
                            Grade Kualitas Material &amp; Finishing
                        </label>
                        <div class="grid grid-cols-3 gap-3">
                            @foreach($grades as $idx => $grade)
                            @php $isDefault = $grade->slug === 'standard' || ($grades->where('slug', 'standard')->isEmpty() && $idx === 0); @endphp
                            <label class="relative cursor-pointer">
                                <input type="radio" name="est_quality" value="{{ $grade->slug }}"
                                       data-name="{{ $grade->name }}"
                                       data-mult="{{ $grade->multiplier }}"
                                       data-specs="{{ $grade->material_specs }}"
                                       onchange="onGradeChange()"
                                       {{ $isDefault ? 'checked' : '' }}
                                       class="sr-only">
                                <div class="quality-card est-grade-card {{ $isDefault ? 'is-selected' : '' }}"
                                     data-value="{{ $grade->slug }}">
                                    <span class="text-xs font-bold mb-1"
                                          style="color: {{ $isDefault ? 'var(--accent)' : 'var(--text-heading)' }};">
                                        {{ $grade->name }}
                                    </span>
                                    <span class="text-[10px] leading-tight mb-1.5" style="color: var(--muted);">{{ $grade->tagline }}</span>
                                    <span class="grade-price-badge text-[10px] font-semibold px-2.5 py-0.5 rounded-full"
                                          data-grade="{{ $grade->slug }}"
                                          style="{{ $isDefault ? 'background-color: rgba(181,91,72,0.14); color: var(--accent);' : 'background-color: var(--line); color: var(--muted);' }}">
                                        {{ ucfirst($grade->slug) }}
                                    </span>
                                </div>
                            </label>
                            @endforeach
                        </div>

                        {{-- Rincian Spesifikasi Material per Grade --}}
                        <div id="grade-specs-box" class="mt-3 p-4 rounded-xl border text-xs leading-relaxed"
                             style="background-color: var(--paper); border-color: var(--line); color: var(--text-lead);">
                            <div class="font-bold text-[11px] uppercase tracking-wider mb-1.5 flex items-center gap-1.5" style="color: var(--accent);">
                                <i class="fas fa-layer-group text-[10px]"></i>
                                <span><span data-i18n="est.specs_prefix">Spesifikasi Material</span> <span id="grade-specs-title">Standar</span>:</span>
                            </div>
                            <div id="grade-specs-body" class="space-y-1 text-[11px]"></div>
                        </div>
                    </div>

                    {{-- 4. Kustomisasi Komponen (Add-on & Pengurang Item) --}}
                    <div id="addons-section" class="pt-4 border-t" style="border-color: var(--line);">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-bold uppercase tracking-wider" style="color: var(--text-heading);" data-i18n="est.addons_label">
                                Kustomisasi Komponen (Add-on / Opsional)
                            </label>
                            <span class="text-[10px] px-2.5 py-0.5 rounded-full font-semibold"
                                  style="background-color: rgba(181,91,72,0.12); color: var(--accent);" data-i18n="est.addons_badge">
                                Centang sesuai kebutuhan
                            </span>
                        </div>
                        <p class="text-[11px] mb-3" style="color: var(--muted);" data-i18n="est.addons_hint">
                            Hapus centang jika komponen sudah tersedia di lokasi (misal: meja cor dapur untuk Kitchen Set).
                        </p>
                        <div id="addons-list" class="space-y-2.5">
                            {{-- Populated dynamically via JS based on selected service --}}
                        </div>
                    </div>

                    {{-- 5. Biaya Jasa Desain & Supervisi --}}
                    <div class="pt-4 border-t space-y-3" style="border-color: var(--line);">
                        <label class="est-switch-row">
                            <span class="est-switch">
                                <input type="checkbox" id="incl_design_fee" onchange="calculate()" checked>
                                <span class="est-switch-track">
                                    <span class="est-switch-thumb"></span>
                                </span>
                            </span>
                            <div class="flex-1 min-w-0">
                                <span class="text-xs font-semibold block" style="color: var(--text-heading);">
                                    {{ $setting->design_fee_label }}
                                    <span id="design-fee-badge" class="ml-1.5 inline-block text-[10px] font-bold px-2 py-0.5 rounded-full"
                                          style="background-color: rgba(181,91,72,0.12); color: var(--accent);">
                                        {{ $designFeeBadge }}
                                    </span>
                                </span>
                                <span class="text-[11px] block mt-0.5 leading-relaxed" style="color: var(--muted);">
                                    {{ $setting->design_fee_description }}
                                </span>
                            </div>
                        </label>

                        @if($setting->consultation_fee > 0)
                        <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs border"
                             style="background-color: var(--paper); border-color: var(--line);">
                            <span style="color: var(--muted);">Biaya Konsultasi / Survey Awal:</span>
                            <span class="font-bold" style="color: var(--text-heading);">
                                Rp {{ number_format($setting->consultation_fee, 0, ',', '.') }}
                            </span>
                        </div>
                        @endif
                    </div>

                </div>
            </div>

            {{-- Right Column: Result Panel & Breakdown (5 cols) --}}
            <div class="lg:col-span-5 space-y-6">

                {{-- Result Card --}}
                <div id="result-card" class="rounded-2xl overflow-hidden shadow-sm transition-all duration-300 border"
                     style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                    <div class="px-7 py-5 flex items-center justify-between" style="background-color: var(--accent);">
                        <h2 class="text-white font-semibold text-base flex items-center gap-2">
                            <i class="fas fa-file-invoice-dollar text-sm"></i>
                            <span data-i18n="est.result_header">Hasil Estimasi Anggaran</span>
                        </h2>
                        <span class="text-xs font-medium" style="color: rgba(255, 255, 255, 0.85);" data-i18n="est.result_badge">Estimasi Awal</span>
                    </div>

                    {{-- Empty State (Placeholder) --}}
                    <div id="result-placeholder" class="p-8 text-center py-16">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 border"
                             style="background-color: var(--paper); border-color: var(--line);">
                            <i class="fas fa-calculator text-2xl" style="color: var(--muted);"></i>
                        </div>
                        <h3 class="text-sm font-semibold mb-1" style="color: var(--text-heading);" data-i18n="est.ready_title">Siap Menghitung</h3>
                        <p class="text-xs max-w-xs mx-auto leading-relaxed" style="color: var(--muted);" data-i18n="est.ready_desc">
                            Pilih jenis layanan dan tentukan dimensi/luas di form sebelah kiri untuk memunculkan estimasi biaya.
                        </p>
                    </div>

                    {{-- Active Result Content --}}
                    <div id="result-content" class="p-7 space-y-5" style="display: none;">

                        {{-- Parameter Summary Pill --}}
                        <div class="p-4 rounded-xl text-xs space-y-2 border" style="background-color: var(--paper); border-color: var(--line);">
                            <div class="flex justify-between items-center gap-2">
                                <span style="color: var(--muted);" data-i18n="est.sum_service">Layanan:</span>
                                <span class="font-semibold text-right" style="color: var(--text-heading);" id="summary-service">-</span>
                            </div>
                            <div class="flex justify-between items-center gap-2">
                                <span style="color: var(--muted);" data-i18n="est.sum_area">Dimensi / Luas:</span>
                                <span class="font-semibold" style="color: var(--text-heading);" id="summary-area">-</span>
                            </div>
                            <div class="flex justify-between items-center gap-2">
                                <span style="color: var(--muted);" data-i18n="est.sum_grade">Grade Material:</span>
                                <span class="font-semibold" style="color: var(--text-heading);" id="summary-quality">-</span>
                            </div>
                            <div class="flex justify-between items-start gap-2">
                                <span style="color: var(--muted);" data-i18n="est.sum_addons">Add-on Terpilih:</span>
                                <span class="font-semibold text-right" style="color: var(--text-heading);" id="summary-addons">Standar Tanpa Add-on</span>
                            </div>
                            <div class="flex justify-between items-center gap-2">
                                <span style="color: var(--muted);" data-i18n="est.sum_design">Jasa Desain:</span>
                                <span class="font-semibold" style="color: var(--text-heading);" id="summary-design">Termasuk</span>
                            </div>
                        </div>

                        {{-- Total Estimate Box --}}
                        <div class="text-center py-2">
                            <div class="text-[11px] font-bold uppercase tracking-wider mb-2" style="color: var(--muted);" id="est-total-heading" data-i18n="est.range_label">
                                Estimasi Biaya Proyek
                            </div>
                            <div class="font-display text-3xl sm:text-4xl font-bold leading-tight"
                                 style="font-family: var(--serif); color: var(--text-heading);">
                                <div style="color: var(--accent);" id="est-min">Rp 0</div>
                                <div class="text-xs font-normal my-1" style="color: var(--muted); display: none;" id="est-upto" data-i18n="est.upto">sampai dengan</div>
                                <div style="color: var(--accent); display: none;" id="est-max">Rp 0</div>
                            </div>
                        </div>

                        {{-- Unit Cost Breakdown --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3.5 rounded-xl text-center border" style="background-color: var(--paper); border-color: var(--line);">
                                <div class="text-[10px] uppercase font-bold tracking-wider mb-1" style="color: var(--muted);" id="est-per-min-label">Min / m²</div>
                                <div class="text-xs sm:text-sm font-bold" style="color: var(--text-heading);" id="est-per-min">-</div>
                            </div>
                            <div class="p-3.5 rounded-xl text-center border" style="background-color: var(--paper); border-color: var(--line);">
                                <div class="text-[10px] uppercase font-bold tracking-wider mb-1" style="color: var(--muted);" id="est-per-max-label">Maks / m²</div>
                                <div class="text-xs sm:text-sm font-bold" style="color: var(--text-heading);" id="est-per-max">-</div>
                            </div>
                        </div>

                        {{-- LAMPIRAN A: Disclaimer Resmi tepat di bawah nominal hasil kalkulasi --}}
                        <div class="p-4 rounded-xl border text-left"
                             style="background-color: rgba(181, 91, 72, 0.07); border-color: rgba(181, 91, 72, 0.28);">
                            <div class="flex items-start gap-2.5">
                                <i class="fas fa-exclamation-triangle text-xs mt-0.5 shrink-0" style="color: var(--accent);"></i>
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider mb-1" style="color: var(--accent);" data-i18n="est.disclaimer_title">
                                        Catatan Penting (Disclaimer):
                                    </div>
                                    <p class="text-[11px] leading-relaxed" style="color: var(--text-lead);">
                                        {{ $disclaimerText }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="space-y-2.5 pt-1">
                            {{-- Tombol Copy Link & Format Pesan WhatsApp (Lampiran B) --}}
                            <button type="button" onclick="shareEstimate()"
                                    class="flex items-center justify-center gap-2 w-full py-3 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-200 border"
                                    style="border-color: var(--accent); color: var(--accent); background-color: transparent;"
                                    title="Salin ringkasan &amp; tautan hasil kalkulasi untuk dikirim ke WhatsApp admin">
                                <i class="fas fa-copy"></i>
                                <span id="btn-share-text" data-i18n="est.btn_copy">Copy Link &amp; Ringkasan WhatsApp</span>
                            </button>

                            <a href="{{ route('consultation.create') }}"
                               class="consult-button trigger-contact-modal flex items-center justify-center gap-2 w-full py-3.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white transition-all duration-200 hover:opacity-95 shadow-md"
                               style="background-color: var(--accent);">
                                <i class="fas fa-calendar-check"></i>
                                <span data-i18n="est.btn_consult">Konsultasikan Anggaran Resmi</span>
                            </a>
                            <a id="btn-est-wa" href="https://wa.me/{{ $adminWa }}" target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-center gap-2 w-full py-3 rounded-xl text-xs font-semibold transition-all border"
                               style="color: var(--text-heading); border-color: var(--line); background-color: var(--paper);">
                                <i class="fab fa-whatsapp text-emerald-600 text-sm"></i>
                                <span data-i18n="est.btn_wa">Kirim Hasil ke WhatsApp Admin</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Reference Price Guide --}}
                <div class="rounded-2xl overflow-hidden shadow-sm border" style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                    <div class="px-5 py-3.5 border-b" style="background-color: var(--paper); border-color: var(--line);">
                        <h4 class="text-xs font-bold uppercase tracking-wider" style="color: var(--text-heading);" data-i18n="est.guide_title">
                            Standar Kisaran Biaya Dasar
                        </h4>
                    </div>
                    <div class="divide-y text-xs" style="divide-color: var(--line);">
                        @foreach($services as $svc)
                        <div class="flex items-center justify-between px-5 py-3 transition-colors border-b last:border-b-0" style="border-color: var(--line);">
                            <span style="color: var(--text-heading);">{{ $svc->name }}</span>
                            <span class="font-bold whitespace-nowrap ml-2" style="color: var(--accent);">
                                Rp {{ number_format($svc->base_price_eco / 1000000, 1) }}
                                @if($svc->base_price_premium > $svc->base_price_eco)
                                    — {{ number_format($svc->base_price_premium / 1000000, 1) }}
                                @endif
                                Juta / {{ $svc->unitLabel() }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- BOTTOM CALL TO ACTION                                         --}}
{{-- ============================================================ --}}
<section class="py-20" style="background-color: var(--brown-deep); color: #fbfaf7;">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-3xl sm:text-4xl font-semibold text-white mb-3"
            style="font-family: var(--serif);" data-i18n="est.cta_title">
            Ingin Rincian Anggaran yang Presisi?
        </h2>
        <p class="text-sm mb-8 max-w-xl mx-auto leading-relaxed" style="color: rgba(255,255,255,0.7);" data-i18n="est.cta_desc">
            Konsultasikan visi ruang Anda langsung dengan desainer Pratama Design Studio. Kami bantu survei lapangan, pre-layout concept, dan rincian BQ transparan.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('consultation.create') }}"
               class="consult-button trigger-contact-modal inline-flex items-center gap-2 px-8 py-3.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white transition-all duration-200 hover:opacity-95 shadow-lg"
               style="background-color: var(--accent);">
                <i class="fas fa-file-alt"></i>
                <span data-i18n="est.cta_btn_form">Isi Form Konsultasi Gratis</span>
            </a>
            <a href="https://wa.me/{{ $adminWa }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white hover:bg-white/10 transition-colors"
               style="border: 1px solid rgba(255,255,255,0.3);">
                <i class="fab fa-whatsapp text-emerald-400"></i>
                <span data-i18n="est.cta_btn_wa">Hubungi via WhatsApp</span>
            </a>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
    const ESTIMATOR_ADDONS = @json($addons);
    const DESIGN_FEE_CONFIG = {
        type: @json($setting->design_fee_type),
        value: {{ (float) $setting->design_fee_value }},
        consultationFee: {{ (float) $setting->consultation_fee }},
    };
    const ADMIN_WA = @json($adminWa);

    let lastCalcState = null;

    function formatRpFull(value) {
        return 'Rp ' + Math.round(value).toLocaleString('id-ID');
    }

    function formatRpCompact(value) {
        if (value >= 1_000_000_000) {
            return 'Rp ' + (value / 1_000_000_000).toFixed(2) + ' Miliar';
        } else if (value >= 1_000_000) {
            return 'Rp ' + (value / 1_000_000).toFixed(1) + ' Juta';
        }
        return 'Rp ' + Math.round(value).toLocaleString('id-ID');
    }

    function onServiceChange(presetAddonIds = null) {
        const serviceEl = document.getElementById('est_service_type');
        const selectedOption = serviceEl.options[serviceEl.selectedIndex];
        const unitLabel = selectedOption?.dataset?.unitLabel || 'm²';
        const unit = selectedOption?.dataset?.unit || 'm2';
        const serviceDesc = selectedOption?.dataset?.desc || '';
        const serviceId = selectedOption?.dataset?.id ? parseInt(selectedOption.dataset.id, 10) : null;

        document.getElementById('area-label-text').textContent =
            unit === 'm1' ? 'Panjang / Dimensi Furnitur (m¹)' : 'Perkiraan Luas Area (m²)';
        document.getElementById('area-unit-suffix').textContent = unitLabel;
        document.getElementById('est-per-min-label').textContent = 'Min / ' + unitLabel;
        document.getElementById('est-per-max-label').textContent = 'Maks / ' + unitLabel;

        const hintEl = document.getElementById('service-desc-hint');
        if (hintEl) {
            hintEl.textContent = serviceDesc || 'Biaya per satuan disesuaikan dengan tingkat kerumitan pengerjaan.';
        }

        const designFeeBadge = document.getElementById('design-fee-badge');
        if (designFeeBadge && selectedOption?.value) {
            const svcFee = parseFloat(selectedOption.dataset.designFee);
            const svcFeeType = selectedOption.dataset.designFeeType || 'per_unit';
            if (!isNaN(svcFee) && svcFee > 0) {
                if (svcFeeType === 'percentage') {
                    designFeeBadge.textContent = `${svcFee}%`;
                } else if (svcFeeType === 'flat' || svcFeeType === 'fixed') {
                    designFeeBadge.textContent = formatRpFull(svcFee);
                } else {
                    designFeeBadge.textContent = `${formatRpFull(svcFee)} / ${unitLabel}`;
                }
            }
        }

        const inclFeeEl = document.getElementById('incl_design_fee');
        if (inclFeeEl && selectedOption?.value && presetAddonIds === null && selectedOption.dataset.designDefault !== undefined) {
            inclFeeEl.checked = selectedOption.dataset.designDefault === '1';
        }

        updateGradePriceBadges();
        updateGradeSpecsBox();
        renderAddons(serviceId, unitLabel, presetAddonIds);
        calculate();
    }

    function updateGradePriceBadges() {
        const serviceEl = document.getElementById('est_service_type');
        const opt = serviceEl?.options[serviceEl.selectedIndex];
        const unitLabel = opt?.dataset?.unitLabel || 'm²';
        document.querySelectorAll('.grade-price-badge').forEach(badge => {
            const g = badge.dataset.grade;
            const rawPrice = opt?.value ? parseFloat(opt.dataset[g]) : 0;
            if (rawPrice > 0) {
                badge.textContent = `${formatRpCompact(rawPrice)}/${unitLabel}`;
            } else {
                badge.textContent = g === 'eco' ? 'Eco' : (g === 'premium' ? 'Premium' : 'Standar');
            }
        });
    }

    function updateGradeSpecsBox() {
        const checked = document.querySelector('input[name="est_quality"]:checked');
        if (!checked) return;
        const serviceEl = document.getElementById('est_service_type');
        const opt = serviceEl?.options[serviceEl.selectedIndex];
        const gKey = checked.value || 'standard';
        const svcSpecKey = gKey === 'eco' ? 'specsEco' : (gKey === 'premium' ? 'specsPremium' : 'specsStandard');
        const specsText = (opt?.value && opt.dataset[svcSpecKey]) ? opt.dataset[svcSpecKey] : (checked.dataset.specs || '');

        const titleEl = document.getElementById('grade-specs-title');
        const bodyEl  = document.getElementById('grade-specs-body');
        if (titleEl) titleEl.textContent = checked.dataset.name || 'Standar';
        if (bodyEl) {
            const lines = specsText.split(/\r?\n/).filter(Boolean);
            bodyEl.innerHTML = lines.length
                ? lines.map(l => `<div>• ${escapeHtml(l)}</div>`).join('')
                : '<div>Spesifikasi standar studio Pratama Design.</div>';
        }
    }

    function renderAddons(serviceId, unitLabel, presetAddonIds = null) {
        const listEl = document.getElementById('addons-list');
        if (!listEl) return;

        const relevant = ESTIMATOR_ADDONS.filter(a =>
            a.estimator_service_id === null || (serviceId && Number(a.estimator_service_id) === Number(serviceId))
        );

        if (relevant.length === 0) {
            listEl.innerHTML = '<p class="text-xs italic" style="color: var(--muted);">Tidak ada komponen tambahan khusus untuk layanan ini.</p>';
            return;
        }

        listEl.innerHTML = relevant.map(addon => {
            const checked = Array.isArray(presetAddonIds)
                ? presetAddonIds.includes(String(addon.id))
                : Boolean(addon.is_default_checked);
            const pricePrefix = addon.price < 0 ? '- ' : '+ ';
            const absPrice = formatRpFull(Math.abs(addon.price));
            const priceSuffix = addon.unit_type === 'per_unit' ? ` / ${unitLabel}` : ' (tetap)';

            return `
                <label class="est-addon-card ${checked ? 'is-checked' : ''}">
                    <span class="est-addon-check">
                        <input type="checkbox"
                               class="addon-checkbox"
                               value="${addon.id}"
                               data-name="${escapeHtml(addon.name)}"
                               data-price="${addon.price}"
                               data-unit-type="${addon.unit_type}"
                               ${checked ? 'checked' : ''}
                               onchange="onAddonToggle(this)">
                        <span class="est-addon-check-box">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="3.5 8.5 6.5 11.5 12.5 4.5"></polyline>
                            </svg>
                        </span>
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <span class="text-xs font-semibold" style="color: var(--text-heading);">${escapeHtml(addon.name)}</span>
                            <span class="text-[11px] font-bold whitespace-nowrap" style="color: var(--accent);">
                                ${pricePrefix}${absPrice}${priceSuffix}
                            </span>
                        </div>
                        ${addon.description ? `<p class="text-[11px] mt-0.5 leading-snug" style="color: var(--muted);">${escapeHtml(addon.description)}</p>` : ''}
                    </div>
                </label>
            `;
        }).join('');
    }

    function onAddonToggle(cb) {
        const card = cb.closest('.est-addon-card');
        if (card) {
            card.classList.toggle('is-checked', cb.checked);
        }
        calculate();
    }

    function onGradeChange() {
        const checked = document.querySelector('input[name="est_quality"]:checked');
        document.querySelectorAll('.quality-card').forEach(card => {
            const isSelected = checked && card.dataset.value === checked.value;
            card.classList.toggle('is-selected', Boolean(isSelected));
            const label = card.querySelector('span:first-child');
            if (label) {
                label.style.color = isSelected ? 'var(--accent)' : 'var(--text-heading)';
            }
            const badge = card.querySelector('.grade-price-badge');
            if (badge) {
                badge.style.backgroundColor = isSelected ? 'rgba(181,91,72,0.14)' : 'var(--line)';
                badge.style.color = isSelected ? 'var(--accent)' : 'var(--muted)';
            }
        });

        updateGradeSpecsBox();
        calculate();
    }

    function calculate() {
        const serviceEl = document.getElementById('est_service_type');
        const areaEl    = document.getElementById('est_area');
        const qualityEl = document.querySelector('input[name="est_quality"]:checked');
        const inclFeeEl = document.getElementById('incl_design_fee');

        const selectedOption = serviceEl.options[serviceEl.selectedIndex];
        const area           = parseFloat(areaEl.value) || 0;
        const unitLabel      = selectedOption?.dataset?.unitLabel || 'm²';

        const qSlug      = qualityEl ? (qualityEl.value || 'standard') : 'standard';
        const qName      = qualityEl ? (qualityEl.dataset.name || 'Standar') : 'Standar';
        const pricePerUnit = selectedOption?.value ? (parseFloat(selectedOption.dataset[qSlug]) || 0) : 0;
        const ecoPerUnit = selectedOption?.value ? (parseFloat(selectedOption.dataset.eco) || 0) : 0;
        const prmPerUnit = selectedOption?.value ? (parseFloat(selectedOption.dataset.premium) || 0) : 0;
        const inclFee    = inclFeeEl ? inclFeeEl.checked : false;

        const placeholder = document.getElementById('result-placeholder');
        const content     = document.getElementById('result-content');

        if (!pricePerUnit || !area || area <= 0) {
            if (placeholder) placeholder.style.display = '';
            if (content) content.style.display = 'none';
            lastCalcState = null;
            return;
        }

        // Base = Dimensi x Harga Dasar Grade Aktif (tanpa double-multiply)
        const baseCost = area * pricePerUnit;

        // Sum Add-ons terpilih
        let addonsTotal = 0;
        const selectedAddons = [];
        document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
            const price    = parseFloat(cb.dataset.price) || 0;
            const unitType = cb.dataset.unitType || 'fixed';
            const itemCost = unitType === 'per_unit' ? price * area : price;
            addonsTotal += itemCost;
            selectedAddons.push({
                id: cb.value,
                name: cb.dataset.name,
                cost: itemCost,
            });
        });

        const subtotal = baseCost + addonsTotal;

        // Biaya Desain / Supervisi (prioritaskan tarif layanan di DB, fallback ke pengaturan global)
        let designFee = 0;
        if (inclFee) {
            const svcFee = parseFloat(selectedOption.dataset.designFee);
            const svcFeeType = selectedOption.dataset.designFeeType || '';
            if (!isNaN(svcFee) && svcFee > 0 && svcFeeType) {
                if (svcFeeType === 'percentage') {
                    designFee = subtotal * (svcFee / 100);
                } else if (svcFeeType === 'per_unit') {
                    designFee = svcFee * area;
                } else {
                    designFee = svcFee;
                }
            } else if (DESIGN_FEE_CONFIG.type === 'percentage') {
                designFee = subtotal * (DESIGN_FEE_CONFIG.value / 100);
            } else if (DESIGN_FEE_CONFIG.type === 'per_unit') {
                designFee = DESIGN_FEE_CONFIG.value * area;
            } else {
                designFee = DESIGN_FEE_CONFIG.value;
            }
        }

        const consultFee = DESIGN_FEE_CONFIG.consultationFee || 0;
        const total = Math.max(0, subtotal + designFee + consultFee);

        // Fill results
        const isEn = document.documentElement.getAttribute('data-lang') === 'en';
        const serviceName = selectedOption.text || '-';
        const addonsSummaryText = selectedAddons.length > 0
            ? selectedAddons.map(a => a.name).join(', ')
            : (isEn ? 'Standard Without Add-ons' : 'Standar Tanpa Add-on');

        document.getElementById('summary-service').textContent = serviceName;
        document.getElementById('summary-area').textContent    = `${area} ${unitLabel}`;
        document.getElementById('summary-quality').textContent = `${qName} (${formatRpCompact(pricePerUnit)}/${unitLabel})`;
        document.getElementById('summary-addons').textContent  = addonsSummaryText;
        document.getElementById('summary-design').textContent  = inclFee ? (isEn ? 'Included' : 'Termasuk') : (isEn ? 'Not Included' : 'Tidak Termasuk');

        const perMinLbl = document.getElementById('est-per-min-label');
        const perMaxLbl = document.getElementById('est-per-max-label');
        if (perMinLbl) perMinLbl.textContent = `${qName} / ${unitLabel}`;
        if (perMaxLbl) perMaxLbl.textContent = `Eco – Premium / ${unitLabel}`;

        const uptoEl = document.getElementById('est-upto');
        const maxEl  = document.getElementById('est-max');
        if (uptoEl) uptoEl.style.display = 'none';
        if (maxEl) maxEl.style.display = 'none';

        document.getElementById('est-min').textContent     = formatRpCompact(total);
        document.getElementById('est-max').textContent     = formatRpCompact(total);
        document.getElementById('est-per-min').textContent = formatRpCompact(pricePerUnit);
        document.getElementById('est-per-max').textContent = `${formatRpCompact(ecoPerUnit)} – ${formatRpCompact(prmPerUnit)}`;

        if (placeholder) placeholder.style.display = 'none';
        if (content) content.style.display = '';

        // Simpan state untuk Lampiran B
        lastCalcState = {
            serviceSlug: serviceEl.value,
            serviceName,
            area,
            unitLabel,
            qualitySlug: qSlug,
            qualityName: qName,
            addonIds: selectedAddons.map(a => a.id),
            addonsText: addonsSummaryText,
            inclFee,
            totalMin: total,
            totalMax: total,
        };

        const shareUrl = buildShareUrl();
        const waBtn = document.getElementById('btn-est-wa');
        if (waBtn) {
            waBtn.href = `https://wa.me/${ADMIN_WA}?text=${encodeURIComponent(buildWhatsAppSummary(shareUrl))}`;
        }
    }

    function buildShareUrl(refCode = null) {
        if (!lastCalcState) return window.location.href;
        const ref = refCode || ('EST-' + Math.random().toString(36).substring(2, 8).toUpperCase());
        const params = new URLSearchParams({
            ref,
            service: lastCalcState.serviceSlug,
            area: lastCalcState.area,
            quality: lastCalcState.qualitySlug,
            addons: lastCalcState.addonIds.join(','),
            design: lastCalcState.inclFee ? '1' : '0',
        });
        return `${window.location.origin}${window.location.pathname}?${params.toString()}`;
    }

    // LAMPIRAN B: Template Pesan Otomatis
    function buildWhatsAppSummary(shareUrl) {
        if (!lastCalcState) return '';
        const estRange = Math.round(lastCalcState.totalMin) === Math.round(lastCalcState.totalMax)
            ? formatRpFull(lastCalcState.totalMin)
            : `${formatRpFull(lastCalcState.totalMin)} – ${formatRpFull(lastCalcState.totalMax)}`;

        return [
            'Halo Pratama Design Studio, saya telah melakukan simulasi AI Cost Estimator di website dengan rincian berikut:',
            '',
            `• Layanan: ${lastCalcState.serviceName}`,
            `• Dimensi / Luas: ${lastCalcState.area} ${lastCalcState.unitLabel}`,
            `• Grade Material: ${lastCalcState.qualityName}`,
            `• Kustomisasi (Add-on): ${lastCalcState.addonsText}`,
            `• Jasa Desain & Supervisi: ${lastCalcState.inclFee ? 'Termasuk' : 'Tidak Termasuk'}`,
            `• Estimasi Awal: ${estRange}`,
            '',
            `Tautan rincian kalkulasi: ${shareUrl}`,
            '',
            'Mohon informasi untuk jadwal diskusi atau survei lokasi lebih lanjut. Terima kasih.',
        ].join('\n');
    }

    function shareEstimate() {
        if (!lastCalcState) {
            alert('Silakan pilih jenis layanan dan isi dimensi terlebih dahulu untuk menyalin estimasi.');
            return;
        }

        const randomRef = 'EST-' + Math.random().toString(36).substring(2, 8).toUpperCase();
        const shareUrl  = buildShareUrl(randomRef);
        const fullText  = buildWhatsAppSummary(shareUrl);

        navigator.clipboard.writeText(fullText).then(() => {
            const btnText = document.getElementById('btn-share-text');
            const originalText = btnText.textContent;
            btnText.textContent = `✓ Ringkasan & Link #${randomRef} Disalin!`;
            window.history.replaceState({}, '', shareUrl);

            setTimeout(() => {
                btnText.textContent = originalText;
            }, 3000);
        }).catch(() => {
            prompt('Salin pesan & tautan hasil estimasi ini:', fullText);
        });
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function syncServiceDropdownUI() {
        const select = document.getElementById('est_service_type');
        const trigger = document.getElementById('est_service_trigger');
        const labelEl = document.getElementById('est_service_trigger_label');
        const menu = document.querySelector('#est_service_dropdown .est-dropdown-menu');
        if (!select || !trigger || !labelEl || !menu) return;

        const val = select.value;
        const selectedOpt = select.options[select.selectedIndex];
        if (val && selectedOpt) {
            labelEl.textContent = selectedOpt.textContent.trim();
            trigger.classList.remove('is-placeholder');
        } else {
            labelEl.textContent = '-- Pilih Jenis Layanan Interior --';
            trigger.classList.add('is-placeholder');
        }

        menu.querySelectorAll('.est-dropdown-option').forEach(btn => {
            btn.classList.toggle('is-selected', btn.dataset.value === val);
        });
    }

    function initServiceDropdown() {
        const wrap = document.getElementById('est_service_dropdown');
        const select = document.getElementById('est_service_type');
        const trigger = document.getElementById('est_service_trigger');
        const menu = wrap?.querySelector('.est-dropdown-menu');
        if (!wrap || !select || !trigger || !menu) return;

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const willOpen = !wrap.classList.contains('is-open');
            wrap.classList.toggle('is-open', willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });

        menu.querySelectorAll('.est-dropdown-option').forEach(btn => {
            btn.addEventListener('click', () => {
                select.value = btn.dataset.value || '';
                syncServiceDropdownUI();
                wrap.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
                onServiceChange();
            });
        });

        document.addEventListener('click', (e) => {
            if (!wrap.contains(e.target)) {
                wrap.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && wrap.classList.contains('is-open')) {
                wrap.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.focus();
            }
        });

        syncServiceDropdownUI();
    }

    window.addEventListener('DOMContentLoaded', () => {
        initServiceDropdown();
        const params = new URLSearchParams(window.location.search);
        const presetAddons = params.has('addons')
            ? params.get('addons').split(',').filter(Boolean)
            : null;

        if (params.has('quality')) {
            const radio = document.querySelector(`input[name="est_quality"][value="${params.get('quality')}"]`);
            if (radio) radio.checked = true;
        }
        onGradeChange();

        if (params.has('design')) {
            const inclFeeEl = document.getElementById('incl_design_fee');
            if (inclFeeEl) inclFeeEl.checked = params.get('design') === '1';
        }
        if (params.has('area')) {
            const areaEl = document.getElementById('est_area');
            if (areaEl) areaEl.value = params.get('area');
        }
        if (params.has('service')) {
            const serviceEl = document.getElementById('est_service_type');
            if (serviceEl) {
                serviceEl.value = params.get('service');
                syncServiceDropdownUI();
            }
        }

        onServiceChange(presetAddons);
    });
</script>
@endsection
