@extends('layouts.app')

@section('title', 'AI Smart Cost Estimator — Rencana Anggaran Biaya Interior')
@section('meta_description', 'Kalkulasi estimasi Rencana Anggaran Biaya (RAB) desain & bangun interior otomatis secara cerdas dan transparan bersama AI Pratama Design Studio.')

@section('content')

    {{-- Subpage Hero with Database Image & Gradient Blend --}}
    <x-subpage-hero title="AI Smart Cost Estimator" title-key="ai_est.page_title" eyebrow="Kalkulator Cerdas Berbasis AI" eyebrow-key="ai_est.page_eyebrow"
        description="Ceritakan impian, ukuran, dan kebutuhan ruangan Anda secara bebas. AI studio kami akan membedah parameter kebutuhan dan menyusun draf estimasi deterministik transparan."
        desc-key="ai_est.page_desc"
        :breadcrumbs="['Cost Estimator' => route('estimator.index'), 'AI Smart Estimator' => '']" image-keyword="bedroom">
        {{-- Estimator Mode Switcher Tabs --}}
        <div class="est-mode-tabs">
            <a href="{{ route('estimator.index') }}" class="est-mode-tab">
                <i class="fas fa-calculator"></i>
                <span data-i18n="est.tab_std">Kalkulator Standar (SOW)</span>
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
            <div class="rounded-3xl overflow-hidden shadow-md transition-all duration-300 border"
                style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                
                {{-- Card Header --}}
                <div class="px-7 sm:px-8 py-5 flex items-center justify-between" style="background-color: var(--brown-deep);">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white"
                             style="background-color: var(--accent);">
                            <i class="fas fa-robot text-sm"></i>
                        </div>
                        <div>
                            <h2 class="text-white font-display font-semibold text-lg sm:text-xl tracking-wide leading-tight">
                                Parameter &amp; Kebutuhan Ruang via AI
                            </h2>
                            <p class="text-[11px] text-white/60">Didukung oleh AI 9Router &amp; Mesin Hitung Deterministik Pratama Studio</p>
                        </div>
                    </div>
                    <span class="text-xs px-3 py-1 rounded-full text-amber-300 border border-amber-400/30 bg-amber-400/10 font-medium hidden sm:inline">
                        Standar SOW Resmi
                    </span>
                </div>

                <div class="p-6 sm:p-8">
                    {{-- Quick Presets / Templates --}}
                    <div class="mb-7 pb-6 border-b" style="border-color: var(--line);">
                        <div class="flex items-center justify-between mb-3.5">
                            <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-1.5" style="color: var(--text-heading);">
                                <i class="fas fa-bolt text-amber-500"></i>
                                <span>Inspirasi Cepat / Quick Presets:</span>
                            </span>
                            <span class="text-[11px]" style="color: var(--muted);">(Klik untuk mengisi otomatis)</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <button type="button"
                                class="preset-chip text-left p-3 rounded-xl border transition-all hover:scale-[1.01] hover:border-[#b55b48] group"
                                style="background-color: var(--paper); border-color: var(--line);"
                                data-room="Master Bedroom" data-size="20" data-style="Japandi Modern"
                                data-details="Saya ingin renovasi kamar tidur utama ukuran 20 m2 gaya Japandi Modern dengan lemari pakaian full plafon, headboard kayu, dan meja rias. Butuh jasa desain juga.">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-semibold text-xs text-[var(--text-heading)] group-hover:text-[var(--accent)]">🛏️ Master Bedroom 20m²</span>
                                    <span class="text-[10px] text-[var(--muted)]">Japandi Modern</span>
                                </div>
                                <p class="text-[11px] line-clamp-1 text-[var(--text-lead)]">Wardrobe full plafon, bed frame, nakas, meja rias...</p>
                            </button>

                            <button type="button"
                                class="preset-chip text-left p-3 rounded-xl border transition-all hover:scale-[1.01] hover:border-[#b55b48] group"
                                style="background-color: var(--paper); border-color: var(--line);"
                                data-room="Kitchen Set & Pantry" data-size="3.5" data-style="Modern Minimalist"
                                data-details="Saya ingin membuat kitchen set dapur bersih sepanjang 3.5 meter lari grade standar. Butuh kabinet atas, kabinet bawah, top table solid surface, backsplash keramik subway, dan hidden LED strip.">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-semibold text-xs text-[var(--text-heading)] group-hover:text-[var(--accent)]">🍳 Kitchen Set 3.5 Meter (m¹)</span>
                                    <span class="text-[10px] text-[var(--muted)]">Modern Minimalist</span>
                                </div>
                                <p class="text-[11px] line-clamp-1 text-[var(--text-lead)]">Kabinet atas &amp; bawah, top table granit, LED strip...</p>
                            </button>

                            <button type="button"
                                class="preset-chip text-left p-3 rounded-xl border transition-all hover:scale-[1.01] hover:border-[#b55b48] group"
                                style="background-color: var(--paper); border-color: var(--line);"
                                data-room="Full Interior" data-size="45" data-style="Modern Compact Luxury"
                                data-details="Fit-out full interior rumah 45 m2 dengan lantai SPC dan plafon drop ceiling berlampu hangat grade premium.">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-semibold text-xs text-[var(--text-heading)] group-hover:text-[var(--accent)]">🏢 Full Interior Rumah 45m²</span>
                                    <span class="text-[10px] text-[var(--muted)]">Full Fit-out</span>
                                </div>
                                <p class="text-[11px] line-clamp-1 text-[var(--text-lead)]">Lantai SPC, drop ceiling, living &amp; bedroom...</p>
                            </button>

                            <button type="button"
                                class="preset-chip text-left p-3 rounded-xl border transition-all hover:scale-[1.01] hover:border-[#b55b48] group"
                                style="background-color: var(--paper); border-color: var(--line);"
                                data-room="Cafe / F&B / Komersial" data-size="30" data-style="Industrial Warm"
                                data-details="Interior coffee shop ukuran 30 m2 tema industrial warm dengan meja bar counter barista dan built-in sofa booth seating.">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-semibold text-xs text-[var(--text-heading)] group-hover:text-[var(--accent)]">☕ Cafe / Coffee Shop 30m²</span>
                                    <span class="text-[10px] text-[var(--muted)]">Commercial F&B</span>
                                </div>
                                <p class="text-[11px] line-clamp-1 text-[var(--text-lead)]">Bar counter barista, booth sofa seating...</p>
                            </button>
                        </div>
                    </div>

                    {{-- AI Estimator Form --}}
                    <form id="ai-estimator-form" class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2 flex items-center justify-between"
                                style="color: var(--text-heading);" for="prompt">
                                <span class="flex items-center gap-1.5">
                                    <i class="fas fa-pen-fancy" style="color: var(--accent);"></i>
                                    <span>Ceritakan Rencana &amp; Kebutuhan Ruangan Anda:</span>
                                </span>
                                <span class="text-[10.5px] font-normal" style="color: var(--muted);">AI 9Router akan membedah parameter</span>
                            </label>
                            <textarea id="prompt" rows="4" required
                                placeholder="Contoh: Saya ingin membuat kitchen set dapur bersih sepanjang 3.5 meter lari grade standar. Butuh kabinet atas dan bawah lengkap, top table solid surface, aksen lampu LED, serta jasa desain..."
                                class="w-full text-xs sm:text-sm rounded-2xl p-4 border transition-colors focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] focus:outline-none leading-relaxed"
                                style="background-color: var(--paper); border-color: var(--line); color: var(--text-heading);"></textarea>
                        </div>

                        {{-- Submit Button --}}
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
                            <div class="text-[11px] flex items-center gap-2" style="color: var(--muted);">
                                <i class="fas fa-shield-alt text-emerald-600"></i>
                                <span>Perhitungan akhir deterministik 100% konsisten sesuai SOW.</span>
                            </div>

                            <button type="submit" id="btn-generate"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl text-xs font-semibold uppercase tracking-wider text-white shadow-md transition-all duration-200 hover:opacity-90 cursor-pointer"
                                style="background-color: var(--accent);">
                                <i class="fas fa-magic text-amber-300"></i>
                                <span>Analisis &amp; Hitung Estimasi</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Loading State --}}
            <div id="loading-state" class="hidden my-12 text-center py-12 rounded-3xl border"
                style="background-color: var(--card-bg); border-color: var(--card-border);">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-full mb-4 animate-spin text-xl border-2 border-t-transparent"
                     style="border-color: var(--accent); border-top-color: transparent;">
                    <i class="fas fa-circle-notch text-lg" style="color: var(--accent);"></i>
                </div>
                <h3 class="font-display font-semibold text-lg" style="color: var(--text-heading);">Sedang Menganalisis Kebutuhan Ruang...</h3>
                <p class="text-xs max-w-sm mx-auto mt-1" style="color: var(--muted);">
                    AI sedang mengekstrak parameter dimensi, grade material, dan mencocokkan tarif resmi workshop Pratama Design Studio.
                </p>
            </div>

            <!-- Result Section: High-End RAB Quotation Breakdown -->
            <div id="result-section" class="hidden mt-12 rounded-3xl overflow-hidden shadow-xl border fade-up"
                style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                
                {{-- Quotation Header Banner --}}
                <div class="px-7 sm:px-8 py-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 text-white"
                    style="background-color: var(--accent);">
                    <div>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-white/80 block mb-0.5">Draf Rencana Anggaran Biaya (SOW)</span>
                        <h2 class="font-display font-semibold text-2xl text-white flex items-center gap-2">
                            <i class="fas fa-file-invoice-dollar text-lg"></i>
                            <span>Estimasi RAB Interior</span>
                        </h2>
                    </div>
                    <div class="flex items-center gap-2 print:hidden">
                        <button type="button" onclick="window.print()"
                            class="px-4 py-2 rounded-xl text-xs font-semibold bg-white/15 hover:bg-white/25 text-white border border-white/20 transition-all flex items-center gap-1.5 shadow-sm">
                            <i class="fas fa-print"></i>
                            <span>Cetak PDF</span>
                        </button>
                    </div>
                </div>

                <div class="p-6 sm:p-8 overflow-x-auto print:p-0 space-y-6">

                    {{-- Extracted Parameters Pill --}}
                    <div class="p-4 rounded-2xl border text-xs grid grid-cols-2 sm:grid-cols-4 gap-3"
                         style="background-color: var(--paper); border-color: var(--line);">
                        <div>
                            <span class="block text-[10px] uppercase font-bold" style="color: var(--muted);">Layanan Terpilih</span>
                            <span id="res-service-name" class="font-semibold" style="color: var(--text-heading);">-</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase font-bold" style="color: var(--muted);">Dimensi Proyek</span>
                            <span id="res-dimension" class="font-semibold font-mono" style="color: var(--text-heading);">-</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase font-bold" style="color: var(--muted);">Grade Material</span>
                            <span id="res-grade" class="font-semibold" style="color: var(--accent);">-</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase font-bold" style="color: var(--muted);">Jasa Desain</span>
                            <span id="res-design-fee" class="font-semibold" style="color: var(--text-heading);">-</span>
                        </div>
                    </div>

                    {{-- Table of Work Items --}}
                    <div class="rounded-2xl overflow-hidden border" style="border-color: var(--line);">
                        <table class="w-full text-xs sm:text-sm text-left">
                            <thead class="text-[10px] sm:text-[11px] uppercase tracking-wider"
                                style="background-color: var(--paper); color: var(--text-heading);">
                                <tr>
                                    <th class="px-5 py-3.5 border-b" style="border-color: var(--line);">No</th>
                                    <th class="px-5 py-3.5 border-b" style="border-color: var(--line);">Rincian Pekerjaan / Material</th>
                                    <th class="px-5 py-3.5 border-b text-center" style="border-color: var(--line);">Vol</th>
                                    <th class="px-5 py-3.5 border-b text-center" style="border-color: var(--line);">Sat</th>
                                    <th class="px-5 py-3.5 border-b text-right" style="border-color: var(--line);">Tarif Satuan</th>
                                    <th class="px-5 py-3.5 border-b text-right" style="border-color: var(--line);">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="rab-table-body" class="divide-y text-xs" style="divide-color: var(--line);">
                                <!-- Items injected via JS -->
                            </tbody>
                            <tfoot>
                                <tr class="font-bold border-t" style="background-color: var(--paper); border-color: var(--line);">
                                    <td colspan="5" class="px-5 py-4 text-right uppercase tracking-wider text-xs"
                                        style="color: var(--text-heading);">
                                        Total Estimasi RAB:
                                        <span class="block text-[10.5px] font-normal" style="color: var(--muted);">
                                            Rentang Estimasi: <span id="rab-range-display" class="font-semibold text-stone-700">-</span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right font-display text-2xl sm:text-3xl font-bold"
                                        style="color: var(--accent);" id="rab-grand-total">Rp 0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- AI Designer Notes Card --}}
                    <div class="p-5 rounded-2xl border"
                        style="background-color: var(--paper); border-color: var(--line);">
                        <div class="flex items-start gap-3.5">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 text-white"
                                 style="background-color: var(--accent);">
                                <i class="fas fa-brain text-xs"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider mb-1"
                                    style="color: var(--text-heading);">Analisis &amp; Saran Arsitek AI:</h4>
                                <p class="text-xs leading-relaxed" style="color: var(--text-lead);" id="rab-catatan">-</p>
                            </div>
                        </div>
                    </div>

                    {{-- CATATAN PENTING (DISCLAIMER) RESMI PERSIS SESUAI LAMPIRAN A SOW --}}
                    <div class="p-4 sm:p-5 rounded-2xl border text-xs leading-relaxed"
                         style="background-color: rgba(181,91,72,0.06); border-color: rgba(181,91,72,0.25); color: var(--text-lead);">
                        <div class="flex items-center gap-2 font-bold mb-1.5" style="color: var(--accent);">
                            <i class="fas fa-exclamation-circle text-sm"></i>
                            <span>Catatan Penting (Disclaimer Resmi):</span>
                        </div>
                        <p class="italic">
                            "{{ \App\Services\EstimatorCalculationService::OFFICIAL_DISCLAIMER }}"
                        </p>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="print:hidden flex flex-wrap justify-center items-center gap-3 pt-2">
                        {{-- Tombol Salin Ringkasan WhatsApp (Lampiran B) --}}
                        <button type="button" onclick="copyAiWhatsAppSummary()"
                                class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-200 border cursor-pointer hover:bg-black/5"
                                style="border-color: var(--accent); color: var(--accent); background-color: transparent;">
                            <i class="fas fa-copy"></i>
                            <span id="btn-copy-ai-wa">Salin Ringkasan WhatsApp (Lampiran B)</span>
                        </button>

                        {{-- Tombol Konsultasikan ke WhatsApp --}}
                        <a id="btn-wa-consult" href="#" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white transition-all hover:scale-105 shadow-md"
                            style="background-color: #25D366;">
                            <i class="fab fa-whatsapp text-base"></i>
                            <span>Kirim Rincian ke WhatsApp</span>
                        </a>

                        {{-- Tombol Buka di Kalkulator Standar --}}
                        <a id="btn-open-standard" href="{{ route('estimator.index') }}"
                            class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all hover:bg-black/5 border"
                            style="border-color: var(--line); color: var(--text-heading); background-color: var(--paper);">
                            <i class="fas fa-sliders-h text-xs"></i>
                            <span>Kustomisasi di Kalkulator Standar</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
    <script>
        let latestAiResult = null;

        function formatRp(angka) {
            return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Quick Presets Handler
        document.querySelectorAll('.preset-chip').forEach(btn => {
            btn.addEventListener('click', function () {
                const promptEl = document.getElementById('prompt');
                promptEl.value = this.dataset.details;
                promptEl.focus();
            });
        });

        document.getElementById('ai-estimator-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const promptText = document.getElementById('prompt').value.trim();
            const btn = document.getElementById('btn-generate');
            const loading = document.getElementById('loading-state');
            const resultSection = document.getElementById('result-section');

            if (!promptText) {
                alert('Silakan ceritakan rencana atau kebutuhan ruangan Anda terlebih dahulu.');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Sedang Menganalisis...';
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
                    body: JSON.stringify({ prompt: promptText })
                });

                const res = await response.json();

                if (!response.ok || !res.success) {
                    throw new Error(res.error || 'Terjadi kendala saat menganalisis kebutuhan ruangan.');
                }

                latestAiResult = res.data;

                // Render parameters pill
                document.getElementById('res-service-name').textContent = latestAiResult.service.name;
                const unitDisplay = latestAiResult.service.unit === 'm1' ? 'm¹' : 'm²';
                document.getElementById('res-dimension').textContent = `${latestAiResult.parameters.dimension} ${unitDisplay}`;
                document.getElementById('res-grade').textContent = latestAiResult.parameters.grade_label;
                document.getElementById('res-design-fee').textContent = latestAiResult.parameters.include_design_fee ? 'Termasuk' : 'Tidak Termasuk';

                // Populate Table
                const tbody = document.getElementById('rab-table-body');
                tbody.innerHTML = '';

                let i = 1;
                latestAiResult.items.forEach(item => {
                    tbody.innerHTML += `
                        <tr class="transition-colors hover:bg-black/5 dark:hover:bg-white/5">
                            <td class="px-5 py-3.5 border-b" style="border-color: var(--line); color: var(--muted);">${i++}</td>
                            <td class="px-5 py-3.5 border-b" style="border-color: var(--line);">
                                <span class="font-medium block" style="color: var(--text-heading);">${item.nama_pekerjaan}</span>
                                <span class="text-[11px] block mt-0.5" style="color: var(--muted);">${item.keterangan || ''}</span>
                            </td>
                            <td class="px-5 py-3.5 border-b text-center font-semibold font-mono" style="border-color: var(--line); color: var(--text-lead);">${item.volume}</td>
                            <td class="px-5 py-3.5 border-b text-center" style="border-color: var(--line); color: var(--muted);">${item.satuan}</td>
                            <td class="px-5 py-3.5 border-b text-right font-mono" style="border-color: var(--line); color: var(--text-lead);">${formatRp(item.harga_satuan)}</td>
                            <td class="px-5 py-3.5 border-b text-right font-mono font-semibold" style="border-color: var(--line); color: var(--text-heading);">${formatRp(item.total)}</td>
                        </tr>
                    `;
                });

                document.getElementById('rab-grand-total').textContent = formatRp(latestAiResult.grand_total);
                document.getElementById('rab-range-display').textContent = `${formatRp(latestAiResult.range_min)} – ${formatRp(latestAiResult.range_max)}`;
                document.getElementById('rab-catatan').textContent = latestAiResult.catatan || 'Estimasi berhasil disimulasikan sesuai standar studio.';

                // Update WhatsApp links
                const waBtn = document.getElementById('btn-wa-consult');
                if (waBtn) {
                    waBtn.href = `https://wa.me/{{ $adminWa ?? "6282213641995" }}?text=${encodeURIComponent(latestAiResult.wa_message)}`;
                }

                // Update Open Standard Estimator Link
                const stdBtn = document.getElementById('btn-open-standard');
                if (stdBtn && latestAiResult.share_url) {
                    stdBtn.href = latestAiResult.share_url;
                }

                resultSection.classList.remove('hidden');
                resultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });

            } catch (error) {
                alert(error.message);
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-magic text-amber-300"></i> Analisis &amp; Hitung Estimasi';
                btn.classList.remove('opacity-70');
                loading.classList.add('hidden');
            }
        });

        function copyAiWhatsAppSummary() {
            if (!latestAiResult || !latestAiResult.wa_message) return;
            navigator.clipboard.writeText(latestAiResult.wa_message).then(() => {
                const btn = document.getElementById('btn-copy-ai-wa');
                const orig = btn.textContent;
                btn.textContent = '✓ Ringkasan WA Berhasil Disalin!';
                setTimeout(() => btn.textContent = orig, 3000);
            }).catch(() => {
                prompt('Salin ringkasan pesan WhatsApp berikut:', latestAiResult.wa_message);
            });
        }
    </script>
@endsection
