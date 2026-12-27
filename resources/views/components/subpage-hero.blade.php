@props([
    'title',
    'eyebrow' => null,
    'description' => null,
    'titleKey' => null,
    'eyebrowKey' => null,
    'descKey' => null,
    'breadcrumbs' => [],
    'image' => null,
    'imageKeyword' => null,
])

@php
    $heroImage = $image ?: \App\Models\Portfolio::getHeaderImage($imageKeyword);
@endphp

<section class="subpage-hero-banner relative overflow-hidden py-20 md:py-28 border-b"
         style="background-color: #161310; border-color: rgba(255, 255, 255, 0.08);">

    {{-- Full-Width Background Photo with Fit, Optical Blur, & Cinematic Studio Overlays --}}
    <div class="absolute inset-0 w-full h-full pointer-events-none select-none overflow-hidden">
        {{-- Full background photo scaled and gently blurred to fit the entire header area --}}
        <img src="{{ $heroImage }}"
             alt="{{ $title }}"
             class="w-full h-full object-cover object-center transform scale-105 motion-safe:transition-transform motion-safe:duration-1000 ease-out"
             style="filter: blur(4px) brightness(0.62); transform: scale(1.08);">

        {{-- 1. Horizontal gradient: Deep warm studio dark on the text side, smoothly opening up across the banner --}}
        <div class="absolute inset-0"
             style="background: linear-gradient(90deg, rgba(16, 13, 10, 0.96) 0%, rgba(22, 18, 14, 0.85) 45%, rgba(28, 22, 17, 0.68) 100%);"></div>

        {{-- 2. Vertical top & bottom vignette: seamless blend into sticky header and content section --}}
        <div class="absolute inset-0"
             style="background: linear-gradient(180deg, rgba(14, 11, 8, 0.75) 0%, transparent 40%, rgba(14, 11, 8, 0.9) 100%);"></div>

        {{-- 3. Subtle ambient studio terracotta radial glow --}}
        <div class="absolute inset-0"
             style="background: radial-gradient(circle at 85% 25%, rgba(181, 91, 72, 0.22) 0%, transparent 65%);"></div>

        {{-- 4. Architectural grid line accent pattern + blueprint motif --}}
        <div class="absolute inset-0 opacity-[0.14]"
             style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23ffffff' stroke-width='0.6'%3E%3Cpath d='M80 0H0v80' stroke-opacity='0.35'/%3E%3Cpath d='M0 40h80M40 0v80' stroke-opacity='0.14' stroke-dasharray='3 3'/%3E%3Ccircle cx='40' cy='40' r='1.2' fill='%23d4b499' fill-opacity='0.45' stroke='none'/%3E%3C/g%3E%3C/svg%3E&quot;);"></div>

        {{-- 5. Subtle floorplan accent on right --}}
        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-[420px] h-full opacity-[0.18]"
             style="background-image: url(&quot;data:image/svg+xml,%3Csvg viewBox='0 0 400 320' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Crect x='40' y='30' width='320' height='260' stroke='%23d4b499' stroke-width='1' stroke-dasharray='4 4'/%3E%3Crect x='80' y='65' width='150' height='110' stroke='%23b55b48' stroke-width='1.4'/%3E%3Crect x='230' y='65' width='90' height='190' stroke='%23ffffff' stroke-opacity='0.45' stroke-width='1'/%3E%3Cpath d='M80 175h150v80H80z' stroke='%23ffffff' stroke-opacity='0.35' stroke-width='1'/%3E%3Cpath d='M230 140c-28 0-50 22-50 50h50' stroke='%23b55b48' stroke-width='1.2'/%3E%3C/svg%3E&quot;); background-repeat: no-repeat; background-position: right center; background-size: contain;"></div>

        {{-- 5. Backdrop blur layer --}}
        <div class="absolute inset-0 backdrop-blur-[2px]"></div>
    </div>

    {{-- Content Area --}}
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl lg:max-w-3xl">
            {{-- Breadcrumbs --}}
            @if(!empty($breadcrumbs))
            <nav class="flex items-center gap-2 text-xs uppercase tracking-wider mb-4" style="color: rgba(255,255,255,0.65);">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                @foreach($breadcrumbs as $label => $url)
                    <i class="fas fa-chevron-right text-[0.55rem] opacity-60"></i>
                    @if($url && !$loop->last)
                        <a href="{{ $url }}" class="hover:text-white transition-colors">{{ $label }}</a>
                    @else
                        <span style="color: #f7a696;" class="font-semibold">{{ $label }}</span>
                    @endif
                @endforeach
            </nav>
            @endif

            {{-- Eyebrow --}}
            @if($eyebrow)
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold tracking-[0.2em] uppercase mb-3.5 border shadow-sm"
                 style="background-color: rgba(181, 91, 72, 0.22); color: #f7a696; border-color: rgba(181, 91, 72, 0.38);">
                <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--accent);"></span>
                <span @if($eyebrowKey) data-i18n="{{ $eyebrowKey }}" @endif>{!! $eyebrow !!}</span>
            </div>
            @endif

            {{-- Title --}}
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-semibold text-white leading-tight tracking-tight drop-shadow-sm"
                style="font-family: var(--serif);"
                @if($titleKey) data-i18n="{{ $titleKey }}" @endif>
                {!! $title !!}
            </h1>

            {{-- Description --}}
            @if($description)
            <p class="mt-4 text-sm sm:text-base leading-relaxed" style="color: rgba(255,255,255,0.85); text-shadow: 0 1px 3px rgba(0,0,0,0.4);"
               @if($descKey) data-i18n="{{ $descKey }}" @endif>
                {{ $description }}
            </p>
            @endif

            {{-- Optional extra slot (e.g. pills, badges, tabs) --}}
            @if(isset($slot) && $slot->isNotEmpty())
            <div class="mt-6">
                {{ $slot }}
            </div>
            @endif
        </div>
    </div>
</section>
