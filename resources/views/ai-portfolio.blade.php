@extends('layouts.app')

@section('title', 'Karya Kami — Portfolio Desain Interior')
@section('meta_description', 'Portfolio proyek Pratama Design Studio: Landed House, Apartment, F&B, Booth, Office. Temukan inspirasi desain interior sesuai kebutuhan ruang Anda.')

@section('content')

<x-subpage-hero
    title="Karya Kami"
    title-key="portfolio.title"
    eyebrow="Project Portfolio"
    eyebrow-key="ai_port.eyebrow"
    description="Jelajahi portofolio desain interior kami dan temukan inspirasi ruang yang sesuai dengan gaya, fungsi, dan kebutuhan Anda."
    desc-key="ai_port.page_desc"
    :breadcrumbs="['Portfolio' => '']"
    image-keyword="apartment"
/>

{{-- ============================================================ --}}
{{-- FILTER + PORTFOLIO GRID                                       --}}
{{-- ============================================================ --}}
<section class="py-16 lg:py-20" style="background-color: var(--paper);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Smart Natural-Language Search Form --}}
        <div id="ai-search" class="mb-12 relative z-20" style="scroll-margin-top: 100px;">
            <form action="{{ route('ai-portfolio.index') }}" method="GET" class="relative max-w-4xl mx-auto">
                @if(!empty($activeCategory) && $activeCategory !== 'all')
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif
                @if(!empty($debug))
                    <input type="hidden" name="debug" value="1">
                @endif

                <div class="ai-search-pill flex flex-col sm:flex-row items-center sm:rounded-full rounded-2xl transition-all duration-300 border"
                     style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow); padding: 8px 8px 8px 20px; gap: 12px;">
                    <i class="fas fa-search hidden sm:block text-base shrink-0" style="color: var(--accent);"></i>
                    <input type="text" name="ai_search" value="{{ $aiPrompt ?? '' }}"
                           placeholder="Ceritakan ruangan impian Anda, misal: dapur minimalis kayu hangat..."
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
                    <a href="{{ route('ai-portfolio.index', array_filter(['debug' => !empty($debug) ? 1 : null])) }}"
                       class="underline font-semibold hover:opacity-80" style="color: var(--accent);" data-i18n="ai_port.reset">Reset</a>
                </div>
                @endif
            </form>

            {{-- PANEL EVALUASI TERSEMBUNYI: HANYA DIRENDER UNTUK ADMIN + ?debug=1 --}}
            @if(!empty($debug) && !empty($searchMetadata))
            <div class="mt-6 max-w-4xl mx-auto p-5 rounded-2xl border text-left text-xs shadow-sm"
                 style="background-color: var(--card-bg); border-color: var(--card-border);">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b pb-3 mb-3" style="border-color: var(--line);">
                    <div class="flex items-center gap-2 font-semibold" style="color: var(--text-heading); font-size: 13px;">
                        <i class="fas fa-microchip" style="color: var(--accent);"></i>
                        <span>Panel Evaluasi Pencarian Semantik (Admin Debug)</span>
                    </div>
                    <div class="text-[11px] px-2.5 py-1 rounded-full font-semibold border"
                         style="background-color: rgba(181,91,72,0.12); border-color: rgba(181,91,72,0.25); color: var(--accent);">
                        Sumber Vektor: {{ $searchMetadata['vector_source'] }} ({{ $searchMetadata['elapsed_ms'] }} ms)
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 leading-relaxed" style="color: var(--text-lead);">
                    <div>
                        <span class="font-semibold block mb-1 text-[11px] uppercase tracking-wider" style="color: var(--muted);">
                            Token Terproses:
                        </span>
                        @if(!empty($searchMetadata['tokens']))
                            <div class="flex flex-wrap gap-1.5 mt-1">
                                @foreach($searchMetadata['tokens'] as $tok)
                                    <span class="px-2 py-0.5 rounded-md font-medium text-[11px] border"
                                          style="background-color: var(--paper); border-color: var(--line); color: var(--text-heading);">
                                        {{ $tok }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span class="italic text-[11px] opacity-75">Tidak ada token valid.</span>
                        @endif
                    </div>

                    <div>
                        <span class="font-semibold block mb-1 text-[11px] uppercase tracking-wider" style="color: var(--muted);">
                            Ekspansi Sinonim Kontekstual:
                        </span>
                        @if(!empty($searchMetadata['expanded_tokens']))
                            <div class="flex flex-wrap gap-1 mt-1">
                                @foreach(array_slice($searchMetadata['expanded_tokens'], 0, 12) as $kw)
                                    <span class="px-2 py-0.5 rounded text-[10.5px] border"
                                          style="background-color: var(--paper); border-color: var(--line); color: var(--text-lead);">
                                        #{{ $kw }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span class="italic text-[11px] opacity-75">-</span>
                        @endif
                    </div>

                    <div>
                        <span class="font-semibold block mb-1 text-[11px] uppercase tracking-wider" style="color: var(--muted);">
                            Statistik Korpus:
                        </span>
                        <ul class="space-y-0.5 text-[11.5px]">
                            <li>Kandidat Korpus: <strong style="color: var(--text-heading);">{{ $searchMetadata['total_candidates'] }} proyek</strong></li>
                            <li>Lolos Ambang Batas (&gt; 0): <strong style="color: var(--accent);">{{ $searchMetadata['matched_count'] }} proyek</strong></li>
                            <li>Metrik: <strong>Cosine Similarity (0.0000 - 1.0000)</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- Category Filter Pills --}}
        <div class="flex flex-wrap justify-center gap-2.5 mb-8">
            <a href="{{ route('ai-portfolio.index', array_filter(['category' => 'all', 'ai_search' => $aiPrompt ?: null, 'debug' => !empty($debug) ? 1 : null])) }}"
               class="ai-cat-pill inline-flex items-center px-5 py-2 rounded-full text-xs sm:text-sm font-medium border {{ $activeCategory === 'all' ? 'is-active' : '' }}">
                <i class="fas fa-th-large mr-2 text-xs"></i>
                <span data-i18n="ai_port.all">Semua Kategori</span>
            </a>

            @foreach($categories as $category)
            <a href="{{ route('ai-portfolio.index', array_filter(['category' => $category->slug, 'ai_search' => $aiPrompt ?: null, 'debug' => !empty($debug) ? 1 : null])) }}"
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
            </p>

            @if(!empty($aiPrompt) && $activeCategory !== 'all')
            <a href="{{ route('ai-portfolio.index', array_filter(['ai_search' => $aiPrompt, 'category' => 'all', 'debug' => !empty($debug) ? 1 : null])) }}"
               class="text-xs underline font-semibold" style="color: var(--accent);">
                <i class="fas fa-globe mr-1"></i> Cari di Semua Kategori
            </a>
            @endif
        </div>

        {{-- ============================================================ --}}
        {{-- GRID KARTU PORTOFOLIO                                        --}}
        {{-- ============================================================ --}}
        @if($portfolios->count())
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7" style="opacity: 1 !important; visibility: visible !important;">
            @foreach($portfolios as $portfolio)
            <div class="flex flex-col">
                @if(!empty($debug) && isset($portfolio->similarity_score))
                <div class="px-4 py-2 mb-2 rounded-xl border flex items-center justify-between gap-2"
                     style="background-color: var(--card-bg); border-color: var(--card-border);">
                    <span class="text-[11px] font-semibold" style="color: var(--text-heading);">
                        Cosine Similarity
                    </span>
                    <span class="text-xs font-mono font-bold px-2 py-0.5 rounded border"
                          style="background-color: var(--paper); border-color: var(--line); color: var(--accent);">
                        {{ number_format((float) $portfolio->similarity_score, 4) }}
                    </span>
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
                    Tidak ditemukan proyek yang cocok dengan pencarian <strong>"{{ $aiPrompt }}"</strong>. Coba gunakan kata kunci lain seperti <em>"dapur kayu"</em>, <em>"kamar tidur japandi"</em>, atau <em>"kantor modern"</em>.
                @else
                    Belum ada portofolio dalam kategori ini.
                @endif
            </p>
            <div class="flex items-center justify-center gap-3">
                @if($activeCategory !== 'all' && !empty($aiPrompt))
                <a href="{{ route('ai-portfolio.index', array_filter(['ai_search' => $aiPrompt, 'category' => 'all', 'debug' => !empty($debug) ? 1 : null])) }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-semibold text-white shadow-sm"
                   style="background-color: var(--accent);">
                    <i class="fas fa-globe"></i> Cari di Semua Kategori
                </a>
                @endif
                <a href="{{ route('ai-portfolio.index', array_filter(['debug' => !empty($debug) ? 1 : null])) }}"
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
