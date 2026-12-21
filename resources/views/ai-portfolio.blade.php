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

        {{-- AI Smart Search --}}
        <div id="ai-search" class="mb-14 fade-up relative z-20" style="scroll-margin-top: 100px; margin-bottom: 44px;">
            <form action="{{ route('ai-portfolio.index') }}" method="GET" class="relative max-w-4xl mx-auto">
                <div class="ai-search-pill flex flex-col sm:flex-row items-center sm:rounded-full rounded-2xl transition-all duration-300 border"
                     style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow); padding: 8px 8px 8px 20px; gap: 12px;">
                    <i class="fas fa-magic hidden sm:block text-lg shrink-0" style="color: var(--accent);"></i>
                    <input type="text" name="ai_search" value="{{ $aiPrompt ?? '' }}" 
                           placeholder="Ceritakan ruangan impian Anda (misal: dapur kayu ala Japandi)..."
                           data-i18n-placeholder="ai_port.placeholder"
                           class="ai-search-input w-full bg-transparent border-none text-sm py-3 px-2"
                           style="color: var(--text-heading); outline: none !important; box-shadow: none !important; border: none !important;">
                    <button type="submit" class="w-full sm:w-auto rounded-xl sm:rounded-full text-white text-sm font-semibold transition-all duration-200 hover:opacity-90 flex-shrink-0 flex items-center justify-center gap-2 shadow-sm"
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
                @if(!empty($aiPrompt))
                <div class="mt-4 text-center text-sm font-medium">
                    <span style="color: var(--text-heading);" data-i18n="ai_port.showing_for">Menampilkan hasil AI untuk:</span> <span class="italic" style="color: var(--accent);">"{{ $aiPrompt }}"</span>
                    <span class="mx-2" style="color: var(--line);">|</span>
                    <a href="{{ route('ai-portfolio.index') }}" class="underline" style="color: var(--accent);" data-i18n="ai_port.reset">Reset Pencarian</a>
                </div>
                @endif
            </form>
        </div>

        {{-- Category Filter --}}
        <div class="flex flex-wrap justify-center gap-2.5 mb-10 fade-up">
            <a href="{{ route('ai-portfolio.index', array_filter(['ai_search' => $aiPrompt ?: null])) }}"
               class="ai-cat-pill inline-flex items-center px-5 py-2 rounded-full text-sm font-medium border {{ $activeCategory === 'all' ? 'is-active' : '' }}">
                <i class="fas fa-th-large mr-2 text-xs"></i>
                <span data-i18n="ai_port.all">Semua</span>
            </a>
            @foreach($categories as $category)
            <a href="{{ route('ai-portfolio.index', array_filter(['category' => $category->slug, 'ai_search' => $aiPrompt ?: null])) }}"
               class="ai-cat-pill inline-flex items-center px-5 py-2 rounded-full text-sm font-medium border {{ $activeCategory === $category->slug ? 'is-active' : '' }}">
                {{ $category->name }}
            </a>
            @endforeach
        </div>

        {{-- Portfolio Count --}}
        <div class="mb-6 fade-up">
            <p class="text-sm" style="color: var(--muted);">
                <span data-i18n="portfolio.showing">Menampilkan</span> <strong style="color: var(--text-heading);">{{ $portfolios->total() }}</strong> <span data-i18n="portfolio.projects_unit">proyek</span>
                @if($activeCategory !== 'all')
                <span data-i18n="ai_port.in_category">dalam kategori</span> <strong style="color: var(--accent);">{{ $categories->firstWhere('slug', $activeCategory)?->name }}</strong>
                @endif
            </p>
        </div>

        {{-- Portfolio Grid --}}
        @if($portfolios->count())
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($portfolios as $portfolio)
            <div class="fade-up">
                <x-portfolio-card :portfolio="$portfolio" />
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($portfolios->hasPages())
        <div class="mt-12 fade-up">
            {{ $portfolios->links() }}
        </div>
        @endif

        @else
        <div class="text-center py-20">
            <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 border"
                 style="background-color: var(--card-bg); border-color: var(--card-border);">
                <i class="fas fa-images text-2xl" style="color: var(--muted);"></i>
            </div>
            <h3 class="font-semibold text-lg mb-2" style="font-family: var(--serif); font-size: 1.3rem; color: var(--text-heading);" data-i18n="portfolio.empty_title">Belum Ada Proyek</h3>
            <p class="text-sm mb-6" style="color: var(--text-lead);" data-i18n="portfolio.empty_desc">Proyek dalam kategori ini belum tersedia.</p>
            <a href="{{ route('ai-portfolio.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium text-white shadow-sm"
               style="background-color: var(--accent);">
                <i class="fas fa-arrow-left text-xs"></i>
                <span data-i18n="portfolio.btn_all">Lihat Semua Proyek</span>
            </a>
        </div>
        @endif
    </div>
</section>

{{-- CTA --}}
<section class="py-16 border-t" style="background-color: var(--card-bg); border-color: var(--card-border);">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center fade-up">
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
