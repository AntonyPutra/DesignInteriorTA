@extends('layouts.app')

@section('title', 'Cost Estimator — Rencana Anggaran Biaya Interior')
@section('meta_description', 'Kalkulator estimasi biaya desain interior & fit-out Pratama Design Studio. Hitung estimasi awal transparan berdasarkan grade material, dimensi m1/m2, dan kustomisasi add-on.')

@section('content')

{{-- Subpage Hero --}}
<x-subpage-hero
    title="Cost Estimator"
    title-key="est.page_title"
    eyebrow="Kalkulator Biaya Proyek Deterministik"
    eyebrow-key="est.page_eyebrow"
    description="Hitung estimasi awal biaya desain interior & fit-out secara instan dan transparan sesuai standar tarif workshop Pratama Design Studio."
    desc-key="est.page_desc"
    :breadcrumbs="['Cost Estimator' => '']"
    image-keyword="living"
>
    {{-- Estimator Mode Switcher Tabs --}}
    <div class="est-mode-tabs">
        <a href="{{ route('estimator.index') }}" class="est-mode-tab is-active">
            <i class="fas fa-calculator"></i>
            <span data-i18n="est.tab_std">Kalkulator Standar (SOW)</span>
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
                    <h2 class="text-white font-semibold text-base flex items-center gap-2.5">
                        <i class="fas fa-sliders-h text-sm" style="color: var(--accent);"></i>
                        Parameter Ruangan &amp; Spesifikasi Proyek
                    </h2>
                    <span class="text-xs text-white/60 hidden sm:inline">Standar Tarif Resmi Studio</span>
                </div>

                <div class="p-6 sm:p-7 space-y-6">

                    {{-- 1. Jenis Layanan --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);" for="est_service_id">
                            Jenis Layanan / Ruangan <span style="color: var(--accent);">*</span>
                        </label>
                        <div class="relative">
                            <select id="est_service_id" onchange="onServiceChange()" required
                                    class="w-full rounded-xl text-sm transition-colors py-3.5 px-4 appearance-none focus:outline-none focus:ring-2 focus:ring-accent"
                                    style="background-color: var(--paper); border: 1px solid var(--line); color: var(--text-heading);">
                                @php
                                    $grouped = $services->groupBy('category');
                                @endphp
                                @foreach($grouped as $categoryName => $catServices)
                                    <optgroup label="{{ $categoryName }}">
                                        @foreach($catServices as $s)
                                            <option value="{{ $s->id }}" 
                                                    data-slug="{{ $s->slug }}"
                                                    data-unit="{{ $s->unit }}"
                                                    data-unit-label="{{ $s->unit_label }}"
                                                    data-eco="{{ $s->base_price_eco }}"
                                                    data-standard="{{ $s->base_price_standard }}"
                                                    data-premium="{{ $s->base_price_premium }}"
                                                    data-specs-eco="{{ $s->material_specs_eco }}"
                                                    data-specs-standard="{{ $s->material_specs_standard }}"
                                                    data-specs-premium="{{ $s->material_specs_premium }}"
                                                    data-fee="{{ $s->design_supervision_fee }}"
                                                    data-fee-type="{{ $s->design_fee_type }}"
                                                    {{ ($activeService?->id === $s->id) ? 'selected' : '' }}>
                                                {{ $s->name }} (Satuan: {{ $s->unit == 'm1' ? 'm¹ meter lari' : 'm² luas' }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4" style="color: var(--muted);">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                        <p id="service-desc" class="text-[11.5px] mt-1.5 leading-relaxed" style="color: var(--muted);">
                            {{ $activeService?->description }}
                        </p>
                    </div>

                    {{-- 2. Dimensi / Ukuran --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-bold uppercase tracking-wider" style="color: var(--text-heading);" for="est_dimension">
                                Ukuran / Dimensi Proyek <span style="color: var(--accent);">*</span>
                            </label>
                            <span id="unit-badge" class="text-[11px] font-semibold px-2 py-0.5 rounded-full"
                                  style="background-color: rgba(181,91,72,0.12); color: var(--accent);">
                                {{ $activeService?->unit_label ?? 'm²' }}
                            </span>
                        </div>
                        <div class="relative">
                            <input type="number" id="est_dimension" min="0.5" step="0.1" value="{{ $dimension }}" required
                                   placeholder="Contoh: 3.5"
                                   oninput="calculateEstimate()"
                                   class="w-full rounded-xl text-sm transition-colors py-3.5 px-4 pr-16 focus:outline-none focus:ring-2 focus:ring-accent font-semibold"
                                   style="background-color: var(--paper); border: 1px solid var(--line); color: var(--text-heading);">
                            <span id="unit-suffix" class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold" style="color: var(--muted);">
                                {{ $activeService?->unit == 'm1' ? 'm¹' : 'm²' }}
                            </span>
                        </div>
                        <p id="dimension-hint" class="text-[11px] mt-1.5" style="color: var(--muted);">
                            {{ $activeService?->unit == 'm1' ? 'Ukur total panjang memanjang kitchen set/kabinet dalam satuan meter lari (m¹).' : 'Masukkan perkiraan luas lantai ruangan dalam satuan meter persegi (m²).' }}
                        </p>
                    </div>

                    {{-- 3. Grade Material (Standar, Eco, Premium) --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--text-heading);">
                            Pilihan Grade Material &amp; Finishing <span style="color: var(--accent);">*</span>
                        </label>
                        <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                            @foreach([
                                ['eco',      'Eco',      'Efisien & Terjangkau'],
                                ['standard', 'Standar',  'Paling Populer Studio'],
                                ['premium',  'Premium',  'Luxury High-End'],
                            ] as [$val, $label, $sub])
                            <label class="relative cursor-pointer">
                                <input type="radio" name="est_grade" value="{{ $val }}"
                                       onchange="onGradeChange()"
                                       {{ $grade === $val ? 'checked' : '' }}
                                       class="sr-only">
                                <div class="grade-card flex flex-col items-center p-3 sm:p-3.5 rounded-xl text-center transition-all duration-200 border"
                                     style="{{ $grade === $val ? 'border: 2px solid var(--accent); background-color: var(--paper);' : 'border: 1px solid var(--line); background-color: var(--card-bg);' }}"
                                     data-value="{{ $val }}">
                                    <span class="text-xs sm:text-sm font-bold mb-0.5 grade-title"
                                          style="{{ $grade === $val ? 'color: var(--accent);' : 'color: var(--text-heading);' }}">
                                        {{ $label }}
                                    </span>
                                    <span class="text-[10px] leading-tight mb-1.5" style="color: var(--muted);">{{ $sub }}</span>
                                    <span id="price-tag-{{ $val }}" class="text-[11px] font-mono font-semibold px-2 py-0.5 rounded-md"
                                          style="{{ $grade === $val ? 'background-color: rgba(181,91,72,0.15); color: var(--accent);' : 'background-color: var(--line); color: var(--text-lead);' }}">
                                        -
                                    </span>
                                </div>
                            </label>
                            @endforeach
                        </div>

                        {{-- Box Rincian Spesifikasi Material Terpilih --}}
                        <div class="mt-3 p-3.5 rounded-xl text-xs leading-relaxed border"
                             style="background-color: var(--paper); border-color: var(--line);">
                            <div class="flex items-center gap-1.5 font-bold mb-1" style="color: var(--text-heading);">
                                <i class="fas fa-layer-group text-[11px]" style="color: var(--accent);"></i>
                                <span>Spesifikasi Material Grade <span id="specs-grade-label" class="capitalize">{{ $grade }}</span>:</span>
                            </div>
                            <p id="specs-description" style="color: var(--text-lead);">
                                {{ $activeService?->getMaterialSpecsForGrade($grade) }}
                            </p>
                        </div>
                    </div>

                    {{-- 4. Komponen Kustomisasi (Add-on & Pengurang Item) --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-bold uppercase tracking-wider" style="color: var(--text-heading);">
                                Kustomisasi Komponen (Add-on &amp; Pengurang)
                            </label>
                            <span class="text-[11px]" style="color: var(--muted);">(Fleksibel dicentang/dilepas)</span>
                        </div>

                        <div id="addons-container" class="space-y-2 max-h-72 overflow-y-auto pr-1">
                            {{-- Diisi secara dinamis via JS sesuai service yang aktif --}}
                        </div>
                    </div>

                    {{-- 5. Jasa Desain & Supervisi --}}
                    <div class="pt-3 border-t" style="border-color: var(--line);">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <div class="relative mt-0.5">
                                <input type="checkbox" id="incl_design_fee" onchange="calculateEstimate()" {{ $includeDesignFee ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="w-11 h-6 rounded-full transition-colors duration-200 peer-checked:bg-[#b55b48] bg-gray-300"></div>
                                <div class="absolute left-1 top-1 w-4 h-4 rounded-full bg-white shadow transition-transform duration-200 peer-checked:translate-x-5"></div>
                            </div>
                            <div>
                                <span class="text-xs font-semibold block" style="color: var(--text-heading);">
                                    Sertakan Jasa Desain 3D &amp; Supervisi Proyek
                                    <span id="design-fee-tag" class="text-[11px] font-normal font-mono text-emerald-600 ml-1"></span>
                                </span>
                                <span class="text-[11px] leading-relaxed block" style="color: var(--muted);">
                                    Mencakup gambar kerja fabrikasi detail (DED), 3D photorealistic rendering, serta pengawasan berkala workshop dan lapangan.
                                </span>
                            </div>
                        </label>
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
                            Hasil Estimasi Anggaran (SOW)
                        </h2>
                        <span class="text-xs text-white/90 font-medium px-2.5 py-0.5 rounded-full bg-black/20">
                            Deterministik
                        </span>
                    </div>

                    <div id="result-content" class="p-6 sm:p-7 space-y-6">

                        {{-- Parameter Summary Pill --}}
                        <div class="p-4 rounded-xl text-xs space-y-2 border" style="background-color: var(--paper); border-color: var(--line);">
                            <div class="flex justify-between items-center">
                                <span style="color: var(--muted);">Layanan:</span>
                                <span class="font-semibold text-right" style="color: var(--text-heading);" id="summary-service">-</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span style="color: var(--muted);">Dimensi / Luas:</span>
                                <span class="font-semibold font-mono" style="color: var(--text-heading);" id="summary-dimension">-</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span style="color: var(--muted);">Grade Material:</span>
                                <span class="font-semibold" style="color: var(--accent);" id="summary-grade">-</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span style="color: var(--muted);">Jasa Desain:</span>
                                <span class="font-semibold" style="color: var(--text-heading);" id="summary-design">-</span>
                            </div>
                        </div>

                        {{-- Total Calculation Box --}}
                        <div class="text-center py-2">
                            <div class="text-[11px] font-bold uppercase tracking-wider mb-1" style="color: var(--muted);">
                                Total Estimasi Biaya
                            </div>
                            <div class="font-display text-3xl sm:text-4xl font-bold leading-tight"
                                 style="font-family: var(--serif); color: var(--accent);" id="est-grand-total">
                                Rp 0
                            </div>
                            <div class="text-xs font-medium mt-1.5" style="color: var(--muted);">
                                Rentang Awal: <strong id="est-range" style="color: var(--text-heading);">Rp 0 – Rp 0</strong>
                            </div>
                        </div>

                        {{-- Rincian Bill of Quantity (BoQ) Sederhana --}}
                        <div class="border rounded-xl overflow-hidden" style="border-color: var(--line);">
                            <div class="px-4 py-2.5 font-bold text-[11px] uppercase tracking-wider flex justify-between items-center"
                                 style="background-color: var(--paper); color: var(--text-heading); border-bottom: 1px solid var(--line);">
                                <span>Rincian Pekerjaan</span>
                                <span>Subtotal</span>
                            </div>
                            <div id="boq-items-list" class="divide-y text-xs" style="divide-color: var(--line);">
                                {{-- Diisi via JS --}}
                            </div>
                        </div>

                        {{-- CATATAN PENTING (DISCLAIMER) RESMI PERSIS SESUAI LAMPIRAN A SOW --}}
                        <div class="p-4 rounded-xl border text-[11.5px] leading-relaxed"
                             style="background-color: rgba(181,91,72,0.06); border-color: rgba(181,91,72,0.25); color: var(--text-lead);">
                            <div class="flex items-center gap-1.5 font-bold mb-1" style="color: var(--accent);">
                                <i class="fas fa-exclamation-circle text-xs"></i>
                                <span>Catatan Penting (Disclaimer Resmi):</span>
                            </div>
                            <p class="italic text-[11px]">
                                "{{ \App\Services\EstimatorCalculationService::OFFICIAL_DISCLAIMER }}"
                            </p>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="space-y-2.5 pt-2">
                            {{-- Tombol Salin Ringkasan WhatsApp (Lampiran B) --}}
                            <button type="button" onclick="copyWhatsAppSummary()"
                                    class="flex items-center justify-center gap-2 w-full py-3 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-200 border cursor-pointer hover:bg-black/5"
                                    style="border-color: var(--accent); color: var(--accent); background-color: transparent;">
                                <i class="fas fa-copy"></i>
                                <span id="btn-copy-wa-text">Salin Ringkasan WhatsApp (Lampiran B)</span>
                            </button>

                            {{-- Tombol Konsultasikan Langsung ke WhatsApp --}}
                            <a id="btn-wa-direct" href="#" target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-center gap-2 w-full py-3.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white transition-transform hover:scale-[1.01] shadow-md"
                               style="background-color: #25D366;">
                                <i class="fab fa-whatsapp text-base"></i>
                                Kirim Rincian ke WhatsApp Studio
                            </a>

                            {{-- Tombol Salin Link Hasil Estimasi --}}
                            <button type="button" onclick="copyShareLink()"
                                    class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl text-xs font-medium transition-colors border"
                                    style="border-color: var(--line); color: var(--muted); background-color: var(--paper);">
                                <i class="fas fa-link text-[10px]"></i>
                                <span id="btn-share-link-text">Salin Tautan Rincian (Share Link)</span>
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- Data Services JSON untuk Frontend Reactive Calculation --}}
<script>
    window.estimatorServicesData = @json($services);
    window.initialPrefill = {
        serviceId: {{ $activeService?->id ?? 'null' }},
        dimension: {{ $dimension }},
        grade: '{{ $grade }}',
        includeDesignFee: {{ $includeDesignFee ? 'true' : 'false' }},
        selectedAddons: @json($selectedAddons)
    };
</script>

@endsection

@section('scripts')
<script>
    let currentCalculation = null;

    function formatRp(val) {
        return 'Rp ' + Math.round(val).toLocaleString('id-ID');
    }

    function getSelectedService() {
        const select = document.getElementById('est_service_id');
        const id = parseInt(select.value);
        return window.estimatorServicesData.find(s => s.id === id);
    }

    function getSelectedGrade() {
        const checked = document.querySelector('input[name="est_grade"]:checked');
        return checked ? checked.value : 'standard';
    }

    function onServiceChange() {
        const s = getSelectedService();
        if (!s) return;

        // Update keterangan & label unit
        document.getElementById('service-desc').textContent = s.description || '';
        document.getElementById('unit-badge').textContent = s.unit_label || (s.unit === 'm1' ? 'm¹' : 'm²');
        document.getElementById('unit-suffix').textContent = s.unit === 'm1' ? 'm¹' : 'm²';

        if (s.unit === 'm1') {
            document.getElementById('dimension-hint').textContent = 'Ukur total panjang memanjang kitchen set/kabinet dalam satuan meter lari (m¹). Contoh: 3.5 meter.';
        } else {
            document.getElementById('dimension-hint').textContent = 'Masukkan perkiraan luas lantai ruangan dalam satuan meter persegi (m²). Contoh: 20 m².';
        }

        // Update tag harga pada pilihan Grade
        const unitSuffix = s.unit === 'm1' ? '/ m¹' : '/ m²';
        document.getElementById('price-tag-eco').textContent = formatRp(s.base_price_eco) + ' ' + unitSuffix;
        document.getElementById('price-tag-standard').textContent = formatRp(s.base_price_standard) + ' ' + unitSuffix;
        document.getElementById('price-tag-premium').textContent = formatRp(s.base_price_premium) + ' ' + unitSuffix;

        // Update fee desain tag
        const feeTag = document.getElementById('design-fee-tag');
        if (s.design_supervision_fee > 0) {
            feeTag.textContent = '(+' + formatRp(s.design_supervision_fee) + ' ' + unitSuffix + ')';
        } else {
            feeTag.textContent = '';
        }

        // Render komponen kustomisasi (Add-on)
        renderAddonsList(s);

        // Update spesifikasi material
        updateSpecsText(s);

        calculateEstimate();
    }

    function onGradeChange() {
        const grade = getSelectedGrade();
        document.querySelectorAll('.grade-card').forEach(card => {
            const isMatch = card.dataset.value === grade;
            card.style.borderColor = isMatch ? 'var(--accent)' : 'var(--line)';
            card.style.backgroundColor = isMatch ? 'var(--paper)' : 'var(--card-bg)';
            card.querySelector('.grade-title').style.color = isMatch ? 'var(--accent)' : 'var(--text-heading)';
        });

        const s = getSelectedService();
        if (s) {
            updateSpecsText(s);
        }

        calculateEstimate();
    }

    function updateSpecsText(s) {
        const grade = getSelectedGrade();
        document.getElementById('specs-grade-label').textContent = grade.toUpperCase();
        let specs = s.material_specs_standard;
        if (grade === 'eco') specs = s.material_specs_eco;
        if (grade === 'premium') specs = s.material_specs_premium;
        document.getElementById('specs-description').textContent = specs || 'Spesifikasi standar studio Pratama Design.';
    }

    function renderAddonsList(s) {
        const container = document.getElementById('addons-container');
        container.innerHTML = '';

        if (!s.components || s.components.length === 0) {
            container.innerHTML = '<p class="text-xs italic py-2" style="color: var(--muted);">Tidak ada komponen kustomisasi tambahan untuk layanan ini.</p>';
            return;
        }

        const unitSuffix = s.unit === 'm1' ? '/ m¹' : '/ m²';

        s.components.forEach(c => {
            const isDeduction = c.type === 'deduction';
            const priceSign = c.price > 0 ? '+' : '';
            const priceLabel = c.price !== 0 
                ? (c.price_type === 'per_unit' ? `(${priceSign}${formatRp(c.price)} ${unitSuffix})` : `(${priceSign}${formatRp(c.price)} flat)`)
                : '(Termasuk di Paket)';

            const priceColor = isDeduction ? 'text-amber-600' : (c.price > 0 ? 'text-[#b55b48]' : 'text-emerald-600');

            const isChecked = window.initialPrefill.selectedAddons.includes(c.id) || 
                              window.initialPrefill.selectedAddons.includes(c.code) ||
                              (window.initialPrefill.selectedAddons.length === 0 && c.is_default);

            const div = document.createElement('div');
            div.className = 'p-2.5 rounded-xl border flex items-start gap-2.5 transition-colors hover:bg-black/5';
            div.style.backgroundColor = 'var(--card-bg)';
            div.style.borderColor = 'var(--line)';

            div.innerHTML = `
                <input type="checkbox" id="addon_${c.id}" value="${c.id}" onchange="calculateEstimate()"
                       ${isChecked ? 'checked' : ''}
                       class="addon-checkbox mt-0.5 rounded text-accent focus:ring-accent cursor-pointer">
                <label for="addon_${c.id}" class="text-xs flex-1 cursor-pointer">
                    <div class="flex items-center justify-between gap-1">
                        <span class="font-semibold" style="color: var(--text-heading);">${c.name}</span>
                        <span class="font-mono text-[11px] font-semibold ${priceColor}">${priceLabel}</span>
                    </div>
                    ${c.description ? `<p class="text-[10.5px] mt-0.5 leading-tight" style="color: var(--muted);">${c.description}</p>` : ''}
                </label>
            `;
            container.appendChild(div);
        });
    }

    function calculateEstimate() {
        const s = getSelectedService();
        if (!s) return;

        const dimInput = document.getElementById('est_dimension');
        const dimension = Math.max(0.5, parseFloat(dimInput.value) || 0.5);
        const grade = getSelectedGrade();
        const includeDesignFee = document.getElementById('incl_design_fee').checked;

        // Ambil komponen terpilih
        const selectedAddonIds = [];
        document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
            selectedAddonIds.push(parseInt(cb.value));
        });

        // 1. Hitung Pekerjaan Utama
        let basePrice = s.base_price_standard;
        if (grade === 'eco') basePrice = s.base_price_eco;
        if (grade === 'premium') basePrice = s.base_price_premium;

        const baseCost = Math.round(dimension * basePrice);

        // 2. Hitung Addons
        let sumAddons = 0;
        const boqItems = [];

        const unitDisplay = s.unit === 'm1' ? 'm¹' : 'm²';

        boqItems.push({
            name: `${s.name} (Grade ${grade.toUpperCase()})`,
            detail: `${dimension.toLocaleString('id-ID')} ${unitDisplay} × ${formatRp(basePrice)}`,
            amount: baseCost
        });

        if (s.components) {
            s.components.forEach(c => {
                if (selectedAddonIds.includes(c.id)) {
                    let amount = 0;
                    let detail = '';
                    if (c.price_type === 'per_unit') {
                        amount = Math.round(c.price * dimension);
                        detail = `${dimension.toLocaleString('id-ID')} ${unitDisplay} × ${formatRp(c.price)}`;
                    } else if (c.price_type === 'percentage') {
                        amount = Math.round((c.price / 100) * baseCost);
                        detail = `${c.price}% × Biaya Pokok`;
                    } else {
                        amount = c.price;
                        detail = 'Paket Flat';
                    }
                    sumAddons += amount;

                    boqItems.push({
                        name: c.name,
                        detail: detail,
                        amount: amount
                    });
                }
            });
        }

        // 3. Hitung Jasa Desain
        let designFee = 0;
        if (includeDesignFee && s.design_supervision_fee > 0) {
            if (s.design_fee_type === 'per_unit') {
                designFee = Math.round(dimension * s.design_supervision_fee);
            } else {
                designFee = s.design_supervision_fee;
            }

            boqItems.push({
                name: 'Jasa Desain 3D, DED & Supervisi',
                detail: `${dimension.toLocaleString('id-ID')} ${unitDisplay} × ${formatRp(s.design_supervision_fee)}`,
                amount: designFee
            });
        }

        // 4. Grand Total & Range
        const grandTotal = Math.max(0, baseCost + sumAddons + designFee);
        const rangeMin = Math.round((grandTotal * 0.95) / 50000) * 50000;
        const rangeMax = Math.round((grandTotal * 1.10) / 50000) * 50000;

        // Render ke UI
        document.getElementById('summary-service').textContent = s.name;
        document.getElementById('summary-dimension').textContent = `${dimension.toLocaleString('id-ID')} ${unitDisplay}`;
        document.getElementById('summary-grade').textContent = grade.toUpperCase();
        document.getElementById('summary-design').textContent = includeDesignFee ? 'Termasuk' : 'Tidak Termasuk';

        document.getElementById('est-grand-total').textContent = formatRp(grandTotal);
        document.getElementById('est-range').textContent = `${formatRp(rangeMin)} – ${formatRp(rangeMax)}`;

        // Render BoQ
        const boqContainer = document.getElementById('boq-items-list');
        boqContainer.innerHTML = '';
        boqItems.forEach(item => {
            const row = document.createElement('div');
            row.className = 'px-4 py-2.5 flex items-center justify-between gap-2';
            row.innerHTML = `
                <div>
                    <span class="font-medium" style="color: var(--text-heading);">${item.name}</span>
                    <span class="block text-[10.5px]" style="color: var(--muted);">${item.detail}</span>
                </div>
                <span class="font-mono font-semibold text-right shrink-0" style="color: ${item.amount < 0 ? '#d97706' : 'var(--text-heading)'};">
                    ${item.amount < 0 ? '-' : ''}${formatRp(Math.abs(item.amount))}
                </span>
            `;
            boqContainer.appendChild(row);
        });

        // Susun Share URL & WhatsApp Message persis sesuai Lampiran B
        const shareUrl = `${window.location.origin}/cost-estimator?service=${s.slug}&dim=${dimension}&grade=${grade}&design=${includeDesignFee ? 1 : 0}&addons=${selectedAddonIds.join(',')}`;

        // Ringkasan Kustomisasi
        const addonNames = [];
        if (s.components) {
            s.components.forEach(c => {
                if (selectedAddonIds.includes(c.id)) {
                    addonNames.push(c.name);
                }
            });
        }
        const customizationSummary = addonNames.length > 0 ? addonNames.join(', ') : 'Standar Tanpa Add-on';

        const gradeLabels = { eco: 'Eco', standard: 'Standar', premium: 'Premium' };
        const gradeLabel = gradeLabels[grade] || 'Standar';

        const waText = `Halo Pratama Design Studio, saya telah melakukan simulasi estimasi biaya melalui website. Berikut rincian kebutuhan saya:\n\n` +
            `- Layanan: ${s.name}\n` +
            `- Dimensi / Luas: ${dimension.toLocaleString('id-ID')} ${unitDisplay}\n` +
            `- Grade Material: ${gradeLabel}\n` +
            `- Kustomisasi: ${customizationSummary}\n` +
            `- Jasa Desain & Supervisi: ${includeDesignFee ? 'Termasuk' : 'Tidak Termasuk'}\n` +
            `- Estimasi Awal: ${formatRp(grandTotal)} (Rentang: ${formatRp(rangeMin)} – ${formatRp(rangeMax)})\n\n` +
            `Tautan Rincian: ${shareUrl}\n\n` +
            `Mohon informasi lebih lanjut terkait jadwal survei lokasi dan konsultasi desain. Terima kasih.`;

        currentCalculation = {
            shareUrl: shareUrl,
            waText: waText
        };

        const btnWa = document.getElementById('btn-wa-direct');
        if (btnWa) {
            btnWa.href = `https://wa.me/{{ $adminWa ?? "6282213641995" }}?text=${encodeURIComponent(waText)}`;
        }
    }

    function copyWhatsAppSummary() {
        if (!currentCalculation) return;
        navigator.clipboard.writeText(currentCalculation.waText).then(() => {
            const btn = document.getElementById('btn-copy-wa-text');
            const orig = btn.textContent;
            btn.textContent = '✓ Ringkasan WA Berhasil Disalin!';
            setTimeout(() => btn.textContent = orig, 3000);
        }).catch(() => {
            prompt('Salin teks ringkasan WhatsApp berikut:', currentCalculation.waText);
        });
    }

    function copyShareLink() {
        if (!currentCalculation) return;
        navigator.clipboard.writeText(currentCalculation.shareUrl).then(() => {
            const btn = document.getElementById('btn-share-link-text');
            const orig = btn.textContent;
            btn.textContent = '✓ Tautan Rincian Berhasil Disalin!';
            window.history.replaceState({}, '', currentCalculation.shareUrl);
            setTimeout(() => btn.textContent = orig, 3000);
        }).catch(() => {
            prompt('Salin tautan rincian estimasi ini:', currentCalculation.shareUrl);
        });
    }

    // Inisialisasi saat halaman selesai dimuat
    window.addEventListener('DOMContentLoaded', () => {
        onServiceChange();
    });
</script>
@endsection
