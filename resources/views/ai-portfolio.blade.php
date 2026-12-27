@extends('layouts.app')

@section('title', 'Cari Portfolio AI')
@section('meta_description', 'Portfolio proyek Pratama Design Studio: Landed House, Apartment, F&B, Booth, Office. Cari inspirasi interior dengan asisten AI.')

@section('content')

    <x-subpage-hero title="Karya Kami" eyebrow="Project Portfolio & AI Assistant"
        description="Jelajahi portofolio desain interior kami atau temukan inspirasi spesifik menggunakan asisten pencarian cerdas berbasis AI."
        :breadcrumbs="['Portfolio' => '']" image-keyword="apartment" />

    {{-- ============================================================ --}}
    {{-- FILTER + PORTFOLIO GRID --}}
    {{-- ============================================================ --}}
    <section class="py-16 lg:py-20" style="background-color: var(--paper);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- AI Smart Search Form --}}
            <div id="ai-search" class="mb-10 relative z-20" style="scroll-margin-top: 100px;">
                <form action="{{ route('ai-portfolio.index') }}" method="GET" class="relative max-w-4xl mx-auto">
                    {{-- Pertahankan filter kategori & mode debug jika sedang aktif --}}
                    @if(!empty($activeCategory) && $activeCategory !== 'all')
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                    @if(!empty($isDebug))
                        <input type="hidden" name="debug" value="1">
                    @endif

                    <div class="flex flex-col sm:flex-row items-center sm:rounded-full rounded-2xl shadow-md transition-all duration-300 border p-1.5"
                        style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                        <i class="fas fa-magic hidden sm:block ml-5 mr-2 text-lg" style="color: var(--accent);"></i>
                        <input type="text" name="ai_search" value="{{ $aiPrompt ?? '' }}"
                            placeholder="Ceritakan ruangan impian Anda (misal: dapur kayu ala Japandi, kantor semen ekspos)..."
                            class="w-full bg-transparent border-none focus:ring-0 text-sm py-4 sm:py-3 px-4 sm:px-2 outline-none"
                            style="color: var(--text-heading);">
                        <button type="submit"
                            class="w-full sm:w-auto mt-2 sm:mt-0 px-8 py-3.5 sm:py-3 rounded-xl sm:rounded-full text-white text-sm font-semibold transition-all duration-200 hover:opacity-90 flex-shrink-0 flex items-center justify-center gap-2 shadow-sm cursor-pointer"
                            style="background-color: var(--accent);">
                            <i class="fas fa-search sm:hidden"></i> Cari Inspirasi
                        </button>
                    </div>

                    {{-- Status Pencarian & Reset Link --}}
                    @if(!empty($aiPrompt))
                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-sm font-medium">
                            <span style="color: var(--text-heading);">Menampilkan hasil pencarian untuk:</span>
                            <span class="italic font-semibold" style="color: var(--accent);">"{{ $aiPrompt }}"</span>
                            @if($activeCategory !== 'all')
                                <span class="text-xs opacity-75">dalam kategori
                                    <strong>{{ $categories->firstWhere('slug', $activeCategory)?->name ?? $activeCategory }}</strong></span>
                            @endif
                            <span class="mx-1.5" style="color: var(--line);">|</span>
                            <a href="{{ route('ai-portfolio.index', array_filter(['debug' => !empty($isDebug) ? 1 : null])) }}"
                                class="underline font-semibold hover:opacity-80" style="color: var(--accent);">Reset</a>

                            {{-- Mode Evaluasi TA (Debug) Toggle --}}
                            <span class="mx-1.5" style="color: var(--line);">|</span>
                            @if(!empty($isDebug))
                                <a href="{{ route('ai-portfolio.index', array_filter(['category' => $activeCategory !== 'all' ? $activeCategory : null, 'ai_search' => $aiPrompt])) }}"
                                    class="inline-flex items-center gap-1.5 text-xs px-2.5 py-0.5 rounded-full border transition-all font-medium"
                                    style="background-color: var(--paper); border-color: var(--line); color: var(--text-lead);"
                                    title="Sembunyikan rincian evaluasi algoritma dan kembali ke tampilan bersih">
                                    <i class="fas fa-eye-slash text-[10px]"></i> Sembunyikan Debug
                                </a>
                            @else
                                <a href="{{ route('ai-portfolio.index', array_filter(['category' => $activeCategory !== 'all' ? $activeCategory : null, 'ai_search' => $aiPrompt, 'debug' => 1])) }}"
                                    class="inline-flex items-center gap-1.5 text-xs px-2.5 py-0.5 rounded-full border opacity-70 hover:opacity-100 transition-all font-medium"
                                    style="background-color: var(--card-bg); border-color: var(--card-border); color: var(--muted);"
                                    title="Buka panel evaluasi algoritma IR & skor SAW untuk keperluan sidang TA">
                                    <i class="fas fa-sliders-h text-[10px]"></i> Mode Evaluasi TA
                                </a>
                            @endif
                        </div>

                        {{-- Panel Transparansi Algoritma Hybrid (HANYA TAMPIL KETIKA MODE DEBUG AKTIF) --}}
                        @if(!empty($isDebug) && !empty($searchMetadata))
                            <div class="mt-6 p-5 rounded-2xl border text-left text-xs shadow-sm"
                                style="background-color: var(--card-bg); border-color: var(--card-border);">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b pb-3 mb-3"
                                    style="border-color: var(--line);">
                                    <div class="flex items-center gap-2 font-semibold"
                                        style="color: var(--text-heading); font-size: 13px;">
                                        <i class="fas fa-network-wired" style="color: var(--accent);"></i>
                                        <span>Evaluasi Algoritma Hybrid IR (AI Query Expansion + TF-IDF Cosine Similarity +
                                            SAW)</span>
                                    </div>
                                    <div class="text-[11px] px-2.5 py-1 rounded-full font-medium"
                                        style="background-color: rgba(181,91,72,0.12); color: var(--accent);">
                                        Pembobotan SAW: 70% Cosine Similarity + 30% Attribute Intent
                                    </div>
                                </div>

                                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 leading-relaxed"
                                    style="color: var(--text-lead);">
                                    {{-- AI Query Expansion --}}
                                    <div class="lg:col-span-2">
                                        <span class="font-semibold block mb-1 text-[11px] uppercase tracking-wider"
                                            style="color: var(--muted);">
                                            <i class="fas fa-brain mr-1 text-[10px]" style="color: var(--accent);"></i> AI Expanded
                                            Keywords (9Router):
                                        </span>
                                        @if(!empty($searchMetadata['query_expansion']['expanded_keywords']))
                                            <div class="flex flex-wrap gap-1.5 mt-1">
                                                @foreach($searchMetadata['query_expansion']['expanded_keywords'] as $kw)
                                                    <span class="px-2.5 py-0.5 rounded-md font-medium text-[11px] border"
                                                        style="background-color: var(--paper); border-color: var(--line); color: var(--text-heading);">
                                                        #{{ $kw }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="italic text-[11px] opacity-75">Hanya menggunakan token kueri asli
                                                (fallback).</span>
                                        @endif
                                    </div>

                                    {{-- Extracted Intent --}}
                                    <div>
                                        <span class="font-semibold block mb-1 text-[11px] uppercase tracking-wider"
                                            style="color: var(--muted);">
                                            <i class="fas fa-bullseye mr-1 text-[10px]" style="color: var(--accent);"></i> Intent
                                            Atribut Target:
                                        </span>
                                        <ul class="space-y-0.5 text-[11.5px]">
                                            <li>Ruang: <strong
                                                    style="color: var(--text-heading);">{{ $searchMetadata['query_expansion']['target_room_type'] ?? 'Semua Ruang' }}</strong>
                                            </li>
                                            <li>Gaya: <strong
                                                    style="color: var(--text-heading);">{{ $searchMetadata['query_expansion']['target_design_style'] ?? 'Semua Gaya' }}</strong>
                                            </li>
                                            <li>Tipe: <strong
                                                    style="color: var(--text-heading);">{{ $searchMetadata['query_expansion']['target_project_type'] ?? 'Semua Tipe' }}</strong>
                                            </li>
                                        </ul>
                                    </div>

                                    {{-- Retrieval Metrics --}}
                                    <div>
                                        <span class="font-semibold block mb-1 text-[11px] uppercase tracking-wider"
                                            style="color: var(--muted);">
                                            <i class="fas fa-database mr-1 text-[10px]" style="color: var(--accent);"></i> Statistik
                                            Temu Balik:
                                        </span>
                                        <ul class="space-y-0.5 text-[11.5px]">
                                            <li>Kandidat Korpus: <strong
                                                    style="color: var(--text-heading);">{{ $searchMetadata['metrics']['total_candidates'] }}
                                                    proyek</strong></li>
                                            <li>Lolos Ambang (Score &gt; 0): <strong
                                                    style="color: var(--accent);">{{ $searchMetadata['metrics']['matched_count'] }}
                                                    proyek</strong></li>
                                            <li>Metrik Peringkat: <strong>Simple Additive Weighting</strong></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </form>
            </div>

            {{-- Category Filter Pills (Sinkron dengan Kueri Pencarian & Mode Debug) --}}
            <div class="flex flex-wrap justify-center gap-2 mb-8">
                {{-- Tombol Semua --}}
                <a href="{{ route('ai-portfolio.index', array_filter(['category' => 'all', 'ai_search' => $aiPrompt, 'debug' => !empty($isDebug) ? 1 : null])) }}"
                    class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-all duration-200 border shadow-2xs"
                    style="{{ $activeCategory === 'all' ? 'background-color: var(--accent); color: white; border-color: var(--accent);' : 'background-color: var(--card-bg); color: var(--text-lead); border-color: var(--card-border);' }}">
                    <i class="fas fa-th-large mr-1.5 text-[10px]"></i>
                    Semua Kategori
                </a>

                @foreach($categories as $category)
                    <a href="{{ route('ai-portfolio.index', array_filter(['category' => $category->slug, 'ai_search' => $aiPrompt, 'debug' => !empty($isDebug) ? 1 : null])) }}"
                        class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-all duration-200 border shadow-2xs"
                        style="{{ $activeCategory === $category->slug ? 'background-color: var(--accent); color: white; border-color: var(--accent);' : 'background-color: var(--card-bg); color: var(--text-lead); border-color: var(--card-border);' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            {{-- Jumlah Proyek Ditemukan --}}
            <div class="flex items-center justify-between flex-wrap gap-2 mb-6">
                <p class="text-xs sm:text-sm font-medium" style="color: var(--muted);">
                    Menampilkan <strong style="color: var(--text-heading);">{{ $portfolios->total() }}</strong> proyek
                    @if($activeCategory !== 'all')
                        dalam kategori <strong
                            style="color: var(--accent);">{{ $categories->firstWhere('slug', $activeCategory)?->name }}</strong>
                    @endif
                    @if(!empty($aiPrompt))
                        berdasarkan peringkat relevansi tertinggi
                    @endif
                </p>

                @if(!empty($aiPrompt) && $activeCategory !== 'all')
                    <a href="{{ route('ai-portfolio.index', array_filter(['ai_search' => $aiPrompt, 'category' => 'all', 'debug' => !empty($isDebug) ? 1 : null])) }}"
                        class="text-xs underline font-semibold" style="color: var(--accent);">
                        <i class="fas fa-globe mr-1"></i> Cari kueri ini di Semua Kategori
                    </a>
                @endif
            </div>

            {{-- ============================================================ --}}
            {{-- GRID KARTU PORTOFOLIO (Dijamin Tampil 100% Tanpa Fade-Up Lag) --}}
            {{-- ============================================================ --}}
            @if($portfolios->count())
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7"
                    style="opacity: 1 !important; visibility: visible !important;">
                    @foreach($portfolios as $portfolio)
                        @php
                            $imageUrl = $portfolio->image_url;
                            $categoryName = $portfolio->category->name ?? 'Interior';
                            $projectType = $portfolio->project_type ?? 'Desain & Build';
                            $roomType = $portfolio->room_type ?? '-';
                            $designStyle = $portfolio->design_style ?? 'Minimalist';
                            $location = $portfolio->location ?? 'Jakarta';
                            $year = $portfolio->year ?? '2024';
                            $finalScore = isset($portfolio->final_score) ? (float) $portfolio->final_score : null;
                            $cosineScore = isset($portfolio->cosine_score) ? (float) $portfolio->cosine_score : 0;
                            $attrScore = isset($portfolio->attr_score) ? (float) $portfolio->attr_score : 0;
                        @endphp

                        <div class="flex flex-col rounded-2xl overflow-hidden border transition-all duration-300 hover:-translate-y-1.5 shadow-sm hover:shadow-md"
                            style="background: var(--card-bg); border-color: var(--card-border); opacity: 1 !important;">

                            {{-- 1. Badge Header Skor Algoritma (Khusus Mode Evaluasi / Debug TA) --}}
                            @if(!empty($isDebug) && $finalScore !== null)
                                <div class="px-4 py-2 border-b flex items-center justify-between gap-2"
                                    style="background-color: var(--paper); border-color: var(--line);">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fas fa-award text-xs" style="color: var(--accent);"></i>
                                        <span class="text-xs font-semibold" style="color: var(--text-heading);">
                                            Skor Relevansi:
                                            <strong
                                                style="color: var(--accent); font-size: 13px;">{{ number_format($finalScore * 100, 1) }}%</strong>
                                        </span>
                                    </div>
                                    <div class="text-[10px] font-mono px-2 py-0.5 rounded border"
                                        style="background-color: var(--card-bg); border-color: var(--line); color: var(--text-lead);"
                                        title="Cosine Similarity: {{ number_format($cosineScore, 4) }} (Bobot 70%) | Attribute Intent: {{ number_format($attrScore, 2) }} (Bobot 30%)">
                                        Cos: <strong>{{ number_format($cosineScore, 3) }}</strong> | Attr:
                                        <strong>{{ number_format($attrScore, 2) }}</strong>
                                    </div>
                                </div>
                            @endif

                            {{-- 2. Gambar Proyek (Aspek Rasio 4:3) --}}
                            <div class="relative aspect-[4/3] bg-[#24211d] overflow-hidden group">
                                <img src="{{ $imageUrl }}" alt="{{ $portfolio->title }}" loading="lazy"
                                    onerror="this.onerror=null; this.src='/images/dummy/default.jpg';"
                                    class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">

                                <div class="absolute inset-0 transition-opacity duration-300 opacity-0 group-hover:opacity-100"
                                    style="background: linear-gradient(to top, rgba(26, 24, 22, 0.92) 0%, rgba(26, 24, 22, 0.3) 55%, transparent 100%);">
                                </div>

                                {{-- Category Badge --}}
                                <div class="absolute top-3 left-3 z-10">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-[10.5px] font-semibold tracking-wider uppercase text-white shadow-md"
                                        style="background-color: rgba(181, 91, 72, 0.92); backdrop-filter: blur(6px); border: 1px solid rgba(255,255,255,0.15);">
                                        {{ $categoryName }}
                                    </span>
                                </div>

                                {{-- Year Badge --}}
                                @if($year)
                                    <div class="absolute top-3 right-3 z-10">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[10.5px] font-medium text-white/90 shadow-md"
                                            style="background-color: rgba(0, 0, 0, 0.55); backdrop-filter: blur(6px); border: 1px solid rgba(255,255,255,0.1);">
                                            {{ $year }}
                                        </span>
                                    </div>
                                @endif

                                {{-- Quick Action Button Overlay --}}
                                <div
                                    class="absolute inset-0 z-20 flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-all duration-300 px-4">
                                    <a href="{{ route('portfolio.show', $portfolio->slug) }}"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold text-white shadow-lg transition-transform hover:scale-105"
                                        style="background-color: var(--accent);">
                                        <span>Lihat Detail</span>
                                        <i class="fas fa-arrow-right text-[10px]"></i>
                                    </a>
                                </div>
                            </div>

                            {{-- 3. Body Kartu (Informasi Inti & Ringkasan Deskripsi) --}}
                            <div class="p-5 flex flex-col justify-between flex-1" style="background: var(--card-bg);">
                                <div>
                                    {{-- Atribut Tags (Room Type & Design Style) --}}
                                    <div class="flex flex-wrap items-center gap-1.5 mb-2.5">
                                        @if($roomType && $roomType !== '-')
                                            <span
                                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10.5px] font-semibold"
                                                style="background-color: var(--paper); color: var(--text-heading); border: 1px solid var(--line);">
                                                <i class="fas fa-door-open text-[9px]" style="color: var(--accent);"></i>
                                                {{ $roomType }}
                                            </span>
                                        @endif

                                        @if($designStyle)
                                            <span
                                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10.5px] font-semibold"
                                                style="background-color: rgba(181,91,72,0.1); color: var(--accent); border: 1px solid rgba(181,91,72,0.2);">
                                                <i class="fas fa-palette text-[9px]"></i>
                                                {{ $designStyle }}
                                            </span>
                                        @endif

                                        @if($projectType)
                                            <span class="inline-flex items-center text-[10.5px] opacity-75 ml-auto"
                                                style="color: var(--muted);">
                                                {{ $projectType }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Judul Proyek --}}
                                    <h3 class="font-display font-semibold text-base leading-snug line-clamp-1 mb-2 hover:text-[var(--accent)] transition-colors"
                                        style="color: var(--text-heading);" title="{{ $portfolio->title }}">
                                        <a href="{{ route('portfolio.show', $portfolio->slug) }}">
                                            {{ $portfolio->title }}
                                        </a>
                                    </h3>

                                    {{-- Ringkasan Deskripsi --}}
                                    <p class="text-xs line-clamp-2 leading-relaxed mb-3" style="color: var(--text-lead);">
                                        {{ Str::limit(strip_tags((string) $portfolio->description), 115) }}
                                    </p>
                                </div>

                                {{-- Footer Kartu: Lokasi & Tombol Detail --}}
                                <div class="pt-3 border-t flex items-center justify-between gap-2 text-xs"
                                    style="border-color: var(--line);">
                                    <span class="truncate flex items-center gap-1.5" style="color: var(--muted);">
                                        <i class="fas fa-map-marker-alt text-[10px]" style="color: var(--accent);"></i>
                                        <span class="truncate">{{ $location }}</span>
                                    </span>

                                    <a href="{{ route('portfolio.show', $portfolio->slug) }}"
                                        class="text-xs font-semibold hover:underline flex items-center gap-1 flex-shrink-0"
                                        style="color: var(--accent);">
                                        <span>Detail</span>
                                        <i class="fas fa-chevron-right text-[9px]"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($portfolios->hasPages())
                    <div class="mt-12">
                        {{ $portfolios->links() }}
                    </div>
                @endif

            @else
                {{-- Empty State --}}
                <div class="text-center py-16 px-4 rounded-3xl border my-8"
                    style="background-color: var(--card-bg); border-color: var(--card-border);">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 border"
                        style="background-color: var(--paper); border-color: var(--line);">
                        <i class="fas fa-search text-xl" style="color: var(--muted);"></i>
                    </div>
                    <h3 class="font-semibold text-lg mb-2" style="font-family: var(--serif); color: var(--text-heading);">
                        Tidak Ada Proyek yang Cocok
                    </h3>
                    <p class="text-xs sm:text-sm mb-5 max-w-md mx-auto" style="color: var(--text-lead);">
                        @if(!empty($aiPrompt) && $activeCategory !== 'all')
                            Tidak ditemukan proyek dengan kata kunci <strong>"{{ $aiPrompt }}"</strong> pada kategori
                            <strong>{{ $categories->firstWhere('slug', $activeCategory)?->name }}</strong>.
                        @elseif(!empty($aiPrompt))
                            Tidak ditemukan proyek yang cocok dengan kueri <strong>"{{ $aiPrompt }}"</strong>. Coba gunakan istilah
                            umum seperti <em>"dapur kayu"</em>, <em>"kamar tidur japandi"</em>, atau <em>"kantor industrial"</em>.
                        @else
                            Belum ada portofolio dalam kategori ini.
                        @endif
                    </p>
                    <div class="flex items-center justify-center gap-3">
                        @if($activeCategory !== 'all' && !empty($aiPrompt))
                            <a href="{{ route('ai-portfolio.index', array_filter(['ai_search' => $aiPrompt, 'category' => 'all', 'debug' => !empty($isDebug) ? 1 : null])) }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold text-white shadow-sm"
                                style="background-color: var(--accent);">
                                <i class="fas fa-globe"></i> Cari di Semua Kategori
                            </a>
                        @endif
                        <a href="{{ route('ai-portfolio.index', array_filter(['debug' => !empty($isDebug) ? 1 : null])) }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold border"
                            style="background-color: var(--paper); border-color: var(--line); color: var(--text-heading);">
                            <i class="fas fa-undo"></i> Reset Semua Filter
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16 border-t" style="background-color: var(--card-bg); border-color: var(--card-border);">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-display text-3xl font-semibold mb-3"
                style="font-family: var(--serif); color: var(--text-heading);">
                Tertarik dengan Proyek Serupa?
            </h2>
            <p class="text-sm mb-6 max-w-lg mx-auto" style="color: var(--text-lead);">
                Konsultasikan kebutuhan desain interior Anda bersama kami. Gratis pre-layout concept sebelum agreement.
            </p>
            <a href="{{ route('consultation.create') }}"
                class="consult-button trigger-contact-modal inline-flex items-center gap-2 px-7 py-3.5 rounded-lg text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 shadow-md"
                style="background-color: var(--accent);">
                <i class="fas fa-comment-dots"></i>
                Konsultasi Proyek
            </a>
        </div>
    </section>

@endsection