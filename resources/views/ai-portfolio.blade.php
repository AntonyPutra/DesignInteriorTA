@extends('layouts.app')

@section('title', 'Cari Portfolio AI')
@section('meta_description', 'Portfolio proyek Pratama Design Studio: Landed House, Apartment, F&B, Booth, Office. Cari inspirasi interior dengan asisten AI.')

@section('content')

<x-subpage-hero
    title="Karya Kami"
    title-key="portfolio.title"
    eyebrow="Project Portfolio & AI Assistant"
    eyebrow-key="ai_port.eyebrow"
    description="Jelajahi portofolio desain interior kami atau temukan inspirasi spesifik menggunakan asisten pencarian cerdas berbasis AI."
    desc-key="ai_port.page_desc"
    :breadcrumbs="['Portfolio' => '']"
    image-keyword="apartment"
/>

{{-- ============================================================ --}}
{{-- FILTER + PORTFOLIO GRID                                       --}}
{{-- ============================================================ --}}
<section class="py-16 lg:py-20" style="background-color: var(--paper);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- AI Smart Search Form --}}
        <div id="ai-search" class="mb-12 relative z-20" style="scroll-margin-top: 100px;">
            <form action="{{ route('ai-portfolio.index') }}" method="GET" class="relative max-w-4xl mx-auto">
                {{-- Pertahankan filter kategori & mode debug jika sedang aktif --}}
                @if(!empty($activeCategory) && $activeCategory !== 'all')
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif
                @if(!empty($isDebug))
                    <input type="hidden" name="debug" value="1">
                @endif

                <div class="ai-search-pill flex flex-col sm:flex-row items-center sm:rounded-full rounded-2xl transition-all duration-300 border"
                     style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow); padding: 8px 8px 8px 20px; gap: 12px;">
                    <i class="fas fa-magic hidden sm:block text-lg shrink-0" style="color: var(--accent);"></i>
                    <input type="text" name="ai_search" value="{{ $aiPrompt ?? '' }}"
                           placeholder="Ceritakan ruangan impian Anda (misal: dapur kayu ala Japandi, kantor semen ekspos)..."
                           data-i18n-placeholder="ai_port.placeholder"
                           class="ai-search-input w-full bg-transparent border-none text-sm py-3 px-2"
                           style="color: var(--text-heading); outline: none !important; box-shadow: none !important; border: none !important;">
                    <button type="submit"
                            class="w-full sm:w-auto rounded-xl sm:rounded-full text-white text-sm font-semibold transition-all duration-200 hover:opacity-90 flex-shrink-0 flex items-center justify-center gap-2 shadow-sm cursor-pointer"
                            style="background-color: var(--accent); padding: 12px 26px;">
                        <i class="fas fa-search"></i>
                        <span data-i18n="ai_port.btn_search">Cari Inspirasi</span>
                    </button>
                </div>

                <style>
                    .ai-search-pill:focus-within {
                        border-color: var(--accent) !important;
                        box-shadow: 0 0 0 3px rgba(181, 91, 72, 0.16), var(--card-shadow) !important;
                    }
                    .ai-search-input:focus,
                    .ai-search-input:focus-visible {
                        outline: none !important;
                        box-shadow: none !important;
                    }
                    .ai-cat-pill {
                        background-color: var(--card-bg);
                        color: var(--text-lead);
                        border-color: var(--card-border);
                        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.22s ease, color 0.22s ease, background-color 0.22s ease, box-shadow 0.22s ease;
                    }
                    .ai-cat-pill:hover {
                        transform: translateY(-2px);
                        border-color: var(--accent);
                        color: var(--accent);
                        background-color: rgba(181, 91, 72, 0.08);
                        box-shadow: 0 6px 16px rgba(181, 91, 72, 0.14);
                    }
                    .ai-cat-pill.is-active,
                    .ai-cat-pill.is-active:hover {
                        background-color: var(--accent);
                        color: #ffffff;
                        border-color: var(--accent);
                        box-shadow: 0 6px 16px rgba(181, 91, 72, 0.25);
                    }
                </style>

                {{-- Status Pencarian & Reset Link --}}
                @if(!empty($aiPrompt))
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-sm font-medium">
                    <span style="color: var(--text-heading);" data-i18n="ai_port.showing_for">Menampilkan hasil pencarian untuk:</span>
                    <span class="italic font-semibold" style="color: var(--accent);">"{{ $aiPrompt }}"</span>
                    @if($activeCategory !== 'all')
                        <span class="text-xs opacity-75">dalam kategori <strong>{{ $categories->firstWhere('slug', $activeCategory)?->name ?? $activeCategory }}</strong></span>
                    @endif
                    <span class="mx-1.5" style="color: var(--line);">|</span>
                    <a href="{{ route('ai-portfolio.index', array_filter(['debug' => !empty($isDebug) ? 1 : null])) }}"
                       class="underline font-semibold hover:opacity-80" style="color: var(--accent);" data-i18n="ai_port.reset">Reset</a>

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
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b pb-3 mb-3" style="border-color: var(--line);">
                        <div class="flex items-center gap-2 font-semibold" style="color: var(--text-heading); font-size: 13px;">
                            <i class="fas fa-network-wired" style="color: var(--accent);"></i>
                            <span>Evaluasi Algoritma Hybrid IR (AI Query Expansion + TF-IDF Cosine Similarity + SAW)</span>
                        </div>
                        <div class="text-[11px] px-2.5 py-1 rounded-full font-medium" style="background-color: rgba(181,91,72,0.12); color: var(--accent);">
                            Pembobotan SAW: 70% Cosine Similarity + 30% Attribute Intent
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 leading-relaxed" style="color: var(--text-lead);">
                        {{-- AI Query Expansion --}}
                        <div class="lg:col-span-2">
                            <span class="font-semibold block mb-1 text-[11px] uppercase tracking-wider" style="color: var(--muted);">
                                <i class="fas fa-brain mr-1 text-[10px]" style="color: var(--accent);"></i> AI Expanded Keywords (9Router):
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
                                <span class="italic text-[11px] opacity-75">Hanya menggunakan token kueri asli (fallback).</span>
                            @endif
                        </div>

                        {{-- Extracted Intent --}}
                        <div>
                            <span class="font-semibold block mb-1 text-[11px] uppercase tracking-wider" style="color: var(--muted);">
                                <i class="fas fa-bullseye mr-1 text-[10px]" style="color: var(--accent);"></i> Intent Atribut Target:
                            </span>
                            <ul class="space-y-0.5 text-[11.5px]">
                                <li>Ruang: <strong style="color: var(--text-heading);">{{ $searchMetadata['query_expansion']['target_room_type'] ?? 'Semua Ruang' }}</strong></li>
                                <li>Gaya: <strong style="color: var(--text-heading);">{{ $searchMetadata['query_expansion']['target_design_style'] ?? 'Semua Gaya' }}</strong></li>
                                <li>Tipe: <strong style="color: var(--text-heading);">{{ $searchMetadata['query_expansion']['target_project_type'] ?? 'Semua Tipe' }}</strong></li>
                            </ul>
                        </div>

                        {{-- Retrieval Metrics --}}
                        <div>
                            <span class="font-semibold block mb-1 text-[11px] uppercase tracking-wider" style="color: var(--muted);">
                                <i class="fas fa-database mr-1 text-[10px]" style="color: var(--accent);"></i> Statistik Temu Balik:
                            </span>
                            <ul class="space-y-0.5 text-[11.5px]">
                                <li>Kandidat Korpus: <strong style="color: var(--text-heading);">{{ $searchMetadata['metrics']['total_candidates'] }} proyek</strong></li>
                                <li>Lolos Ambang (Score &gt; 0): <strong style="color: var(--accent);">{{ $searchMetadata['metrics']['matched_count'] }} proyek</strong></li>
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
        <div class="flex flex-wrap justify-center gap-2.5 mb-8">
            <a href="{{ route('ai-portfolio.index', array_filter(['category' => 'all', 'ai_search' => $aiPrompt ?: null, 'debug' => !empty($isDebug) ? 1 : null])) }}"
               class="ai-cat-pill inline-flex items-center px-5 py-2 rounded-full text-xs sm:text-sm font-medium border {{ $activeCategory === 'all' ? 'is-active' : '' }}">
                <i class="fas fa-th-large mr-2 text-xs"></i>
                <span data-i18n="ai_port.all">Semua</span>
            </a>

            @foreach($categories as $category)
            <a href="{{ route('ai-portfolio.index', array_filter(['category' => $category->slug, 'ai_search' => $aiPrompt ?: null, 'debug' => !empty($isDebug) ? 1 : null])) }}"
               class="ai-cat-pill inline-flex items-center px-5 py-2 rounded-full text-xs sm:text-sm font-medium border {{ $activeCategory === $category->slug ? 'is-active' : '' }}">
                {{ $category->name }}
            </a>
            @endforeach
        </div>

        {{-- Jumlah Proyek Ditemukan --}}
        <div class="flex items-center justify-between flex-wrap gap-2 mb-6">
            <p class="text-xs sm:text-sm font-medium" style="color: var(--muted);">
                <span data-i18n="portfolio.showing">Menampilkan</span> <strong style="color: var(--text-heading);">{{ $portfolios->total() }}</strong> <span data-i18n="portfolio.projects_unit">proyek</span>
                @if($activeCategory !== 'all')
                <span data-i18n="ai_port.in_category">dalam kategori</span> <strong style="color: var(--accent);">{{ $categories->firstWhere('slug', $activeCategory)?->name }}</strong>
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
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7" style="opacity: 1 !important; visibility: visible !important;">
            @foreach($portfolios as $portfolio)
            @php
                $finalScore = isset($portfolio->final_score) ? (float) $portfolio->final_score : null;
                $cosineScore = isset($portfolio->cosine_score) ? (float) $portfolio->cosine_score : 0;
                $attrScore = isset($portfolio->attr_score) ? (float) $portfolio->attr_score : 0;
            @endphp

            <div class="flex flex-col">
                {{-- Badge Header Skor Algoritma (Khusus Mode Evaluasi / Debug TA) --}}
                @if(!empty($isDebug) && $finalScore !== null)
                <div class="px-4 py-2 mb-2 rounded-xl border flex items-center justify-between gap-2"
                     style="background-color: var(--card-bg); border-color: var(--card-border);">
                    <div class="flex items-center gap-1.5">
                        <i class="fas fa-award text-xs" style="color: var(--accent);"></i>
                        <span class="text-xs font-semibold" style="color: var(--text-heading);">
                            SAW: <strong style="color: var(--accent); font-size: 13px;">{{ number_format($finalScore * 100, 1) }}%</strong>
                        </span>
                    </div>
                    <div class="text-[10px] font-mono px-2 py-0.5 rounded border"
                         style="background-color: var(--paper); border-color: var(--line); color: var(--text-lead);"
                         title="Cosine Similarity: {{ number_format($cosineScore, 4) }} (Bobot 70%) | Attribute Intent: {{ number_format($attrScore, 2) }} (Bobot 30%)">
                        Cos: <strong>{{ number_format($cosineScore, 3) }}</strong> | Attr: <strong>{{ number_format($attrScore, 2) }}</strong>
                    </div>
                </div>
                @endif

                <x-portfolio-card :portfolio="$portfolio" />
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
            <h3 class="font-semibold text-lg mb-2" style="font-family: var(--serif); color: var(--text-heading);" data-i18n="portfolio.empty_title">
                Tidak Ada Proyek yang Cocok
            </h3>
            <p class="text-xs sm:text-sm mb-5 max-w-md mx-auto" style="color: var(--text-lead);">
                @if(!empty($aiPrompt) && $activeCategory !== 'all')
                    Tidak ditemukan proyek dengan kata kunci <strong>"{{ $aiPrompt }}"</strong> pada kategori <strong>{{ $categories->firstWhere('slug', $activeCategory)?->name }}</strong>.
                @elseif(!empty($aiPrompt))
                    Tidak ditemukan proyek yang cocok dengan kueri <strong>"{{ $aiPrompt }}"</strong>. Coba gunakan istilah umum seperti <em>"dapur kayu"</em>, <em>"kamar tidur japandi"</em>, atau <em>"kantor industrial"</em>.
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
                    <i class="fas fa-undo"></i> <span data-i18n="portfolio.btn_all">Lihat Semua Proyek</span>
                </a>
            </div>
        </div>
        @endif

    </div>
</section>

{{-- CTA --}}
<section class="py-16 border-t" style="background-color: var(--card-bg); border-color: var(--card-border);">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-3xl font-semibold mb-3" style="font-family: var(--serif); color: var(--text-heading);" data-i18n="ai_port.cta_title">
            Tertarik dengan Proyek Serupa?
        </h2>
        <p class="text-sm mb-6 max-w-lg mx-auto" style="color: var(--text-lead);" data-i18n="ai_port.cta_desc">
            Konsultasikan kebutuhan desain interior Anda bersama kami. Gratis pre-layout concept sebelum agreement.
        </p>
        <a href="{{ route('consultation.create') }}"
           class="consult-button trigger-contact-modal inline-flex items-center gap-2 px-7 py-3.5 rounded-lg text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 shadow-md"
           style="background-color: var(--accent);">
            <i class="fas fa-comment-dots"></i>
            <span data-i18n="ai_port.cta_btn">Konsultasi Proyek</span>
        </a>
    </div>
</section>

@endsection
