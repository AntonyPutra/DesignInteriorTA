@extends('layouts.app')

@section('title', $portfolio->title)
@section('meta_description', Str::limit($portfolio->description ?? $portfolio->title . ' — Proyek desain interior oleh Pratama Design Studio.', 160))

@section('content')

{{-- ============================================================ --}}
{{-- MAIN IMAGE HERO                                               --}}
{{-- ============================================================ --}}
<section class="relative min-h-[55vh] flex items-end overflow-hidden" style="background-color: #1E1812;">
    {{-- Background Image with Fallback --}}
    <img src="{{ $portfolio->image_url }}"
         alt="{{ $portfolio->title }}"
         onerror="this.onerror=null; this.src='/images/dummy/default.jpg';"
         class="absolute inset-0 w-full h-full object-cover">

    {{-- Dark gradient overlay --}}
    <div class="absolute inset-0"
         style="background: linear-gradient(to top, rgba(20,16,12,0.92) 0%, rgba(20,16,12,0.4) 50%, rgba(20,16,12,0.15) 100%);"></div>

    {{-- Content --}}
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 pt-24">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm mb-4" style="color: rgba(255,255,255,0.6);">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
            <i class="fas fa-chevron-right text-[0.6rem]"></i>
            <a href="{{ route('portfolio.index') }}" class="hover:text-white transition-colors">Portfolio</a>
            <i class="fas fa-chevron-right text-[0.6rem]"></i>
            <span style="color: var(--accent);">{{ Str::limit($portfolio->title, 30) }}</span>
        </div>

        {{-- Category badge --}}
        <div class="mb-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold text-white"
                  style="background-color: rgba(181,91,72,0.85); backdrop-filter: blur(4px);">
                {{ $portfolio->category->name ?? 'Portfolio' }}
            </span>
        </div>

        {{-- Title --}}
        <h1 class="font-display text-3xl lg:text-5xl font-semibold text-white leading-tight"
            style="font-family: var(--serif);">
            {{ $portfolio->title }}
        </h1>

        <div class="flex flex-wrap items-center gap-4 mt-3">
            @if($portfolio->location)
            <span class="flex items-center gap-1.5 text-sm" style="color: rgba(255,255,255,0.7);">
                <i class="fas fa-map-marker-alt text-xs" style="color: var(--accent);"></i>
                {{ $portfolio->location }}
            </span>
            @endif
            @if($portfolio->year)
            <span class="flex items-center gap-1.5 text-sm" style="color: rgba(255,255,255,0.7);">
                <i class="fas fa-calendar text-xs" style="color: var(--accent);"></i>
                {{ $portfolio->year }}
            </span>
            @endif
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- PROJECT DETAILS + DESCRIPTION                                 --}}
{{-- ============================================================ --}}
<section class="py-16 lg:py-20" style="background-color: var(--paper);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12 lg:gap-16">

            {{-- Left: Description --}}
            <div class="lg:col-span-2">
                <h2 class="font-display text-2xl font-semibold mb-3"
                    style="font-family: var(--serif); color: var(--text-heading);">
                    Tentang Proyek
                </h2>
                <div class="w-10 h-0.5 mb-6" style="background-color: var(--accent);"></div>

                @if($portfolio->description)
                <div class="prose prose-sm max-w-none leading-relaxed" style="color: var(--text-lead);">
                    {!! nl2br(e($portfolio->description)) !!}
                </div>
                @else
                <p class="italic" style="color: var(--muted);">Deskripsi proyek tidak tersedia.</p>
                @endif

                {{-- Gallery --}}
                @php
                    $galleryImages = $portfolio->getGalleryImages();
                @endphp
                @if(count($galleryImages) > 0)
                <div class="mt-12">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-display text-xl font-semibold"
                            style="font-family: var(--serif); color: var(--text-heading);">
                            Galeri Foto Proyek
                        </h3>
                        <span class="text-xs px-2.5 py-1 rounded-full border"
                              style="background-color: var(--card-bg); border-color: var(--line); color: var(--muted);">
                            {{ count($galleryImages) }} Foto
                        </span>
                    </div>
                    <div class="w-8 h-0.5 mb-6" style="background-color: var(--accent);"></div>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($galleryImages as $img)
                        <div class="group relative aspect-square rounded-xl overflow-hidden cursor-pointer border"
                             onclick="openLightbox('{{ $img['url'] }}', '{{ addslashes($img['caption']) }}')"
                             style="background-color: var(--card-bg); border-color: var(--card-border);">
                            <img src="{{ $img['url'] }}"
                                 alt="{{ $img['caption'] }}"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='/images/dummy/default.jpg';"
                                 class="w-full h-full object-cover transition-transform duration-400 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-all duration-300 flex items-center justify-center">
                                <i class="fas fa-expand-alt text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300"></i>
                            </div>
                            @if(!empty($img['caption']))
                            <div class="absolute bottom-0 inset-x-0 p-2 text-[11px] text-white/90 truncate bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                {{ $img['caption'] }}
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- CTA --}}
                <div class="mt-12 p-7 rounded-2xl border" style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                    <h3 class="font-semibold text-base mb-2" style="font-family: var(--serif); font-size: 1.25rem; color: var(--text-heading);">Tertarik dengan Proyek Serupa?</h3>
                    <p class="text-sm mb-5 leading-relaxed" style="color: var(--text-lead);">Konsultasikan kebutuhan desain Anda dan dapatkan pre-layout concept gratis.</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('consultation.create') }}?category={{ $portfolio->category?->slug }}"
                           class="consult-button trigger-contact-modal inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 shadow-md"
                           style="background-color: var(--accent);">
                            <i class="fas fa-comment-dots"></i>
                            Konsultasi Proyek Serupa
                        </a>
                        <a href="{{ route('portfolio.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 hover:opacity-80"
                           style="background-color: var(--brown-deep); color: white;">
                            <i class="fas fa-arrow-left text-xs"></i>
                            Kembali ke Portfolio
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right: Project Details Panel --}}
            <div>
                <div class="sticky top-28 rounded-2xl overflow-hidden border" style="border-color: var(--card-border); box-shadow: var(--card-shadow);">
                    {{-- Header --}}
                    <div class="p-5" style="background-color: var(--brown-deep);">
                        <h3 class="font-semibold text-white text-sm tracking-wider uppercase">Detail Proyek</h3>
                    </div>

                    {{-- Details --}}
                    <div class="divide-y" style="background: var(--card-bg); divide-color: var(--line);">
                        @php
                            $isClientConfidential = empty($portfolio->client_name) 
                                || preg_match('/(?:nda|private|confidential|rahasia|dataset uji|anonym)/i', (string) $portfolio->client_name);
                        @endphp
                        @foreach([
                            ['fas fa-tag',          'Kategori',     $portfolio->category?->name],
                            ['fas fa-tools',        'Jenis Proyek', $portfolio->project_type],
                            ['fas fa-door-open',    'Jenis Ruangan',$portfolio->room_type],
                            ['fas fa-paint-brush',  'Design Style', $portfolio->design_style],
                            ['fas fa-map-marker',   'Lokasi',       $portfolio->location],
                            ['fas fa-user',         'Klien',        $isClientConfidential ? null : $portfolio->client_name],
                            ['fas fa-calendar',     'Tahun',        $portfolio->year],
                        ] as [$icon, $label, $value])
                        @if($value)
                        <div class="flex items-start gap-3 px-5 py-3.5 border-b last:border-b-0" style="border-color: var(--line);">
                            <div class="w-7 h-7 rounded flex items-center justify-center flex-shrink-0 mt-0.5"
                                 style="background-color: var(--paper); border: 1px solid var(--line);">
                                <i class="{{ $icon }} text-xs" style="color: var(--accent);"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-[0.65rem] font-medium uppercase tracking-wider mb-0.5" style="color: var(--muted);">{{ $label }}</div>
                                <div class="text-sm font-medium" style="color: var(--text-heading);">{{ $value }}</div>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>

                    {{-- WhatsApp CTA --}}
                    <div class="p-4 border-t" style="background-color: var(--card-bg); border-color: var(--card-border);">
                        <a href="https://wa.me/6282213641995?text=Halo%2C%20saya%20tertarik%20dengan%20proyek%20{{ urlencode($portfolio->title) }}%20di%20Pratama%20Design%20Studio."
                           target="_blank" rel="noopener noreferrer"
                           class="flex items-center justify-center gap-2 w-full py-3 rounded-lg text-sm font-semibold text-white transition-opacity hover:opacity-90 shadow-sm"
                           style="background-color: #25D366;">
                            <i class="fab fa-whatsapp text-lg"></i>
                            Chat WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- RELATED PORTFOLIOS                                            --}}
{{-- ============================================================ --}}
@if($related->count())
<section class="py-16 border-t" style="background-color: var(--card-bg); border-color: var(--card-border);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-2xl font-semibold mb-8"
            style="font-family: var(--serif); color: var(--text-heading);">
            Proyek Serupa
        </h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($related as $rel)
            <x-portfolio-card :portfolio="$rel" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Lightbox Modal --}}
<div id="lightbox" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 opacity-0 pointer-events-none transition-opacity duration-300"
     onclick="closeLightbox()">
    <div class="relative max-w-5xl max-h-[90vh] mx-4" onclick="event.stopPropagation()">
        <img id="lightbox-img" src="" alt="" class="max-w-full max-h-[80vh] rounded-lg object-contain">
        <p id="lightbox-caption" class="text-white/70 text-sm text-center mt-3"></p>
        <button onclick="closeLightbox()" class="absolute -top-10 right-0 text-white/70 hover:text-white text-2xl">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

@endsection

@section('scripts')
<script>
function openLightbox(src, caption) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = caption || '';
    const lb = document.getElementById('lightbox');
    lb.style.opacity = '1';
    lb.style.pointerEvents = 'auto';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lb = document.getElementById('lightbox');
    lb.style.opacity = '0';
    lb.style.pointerEvents = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLightbox();
});
</script>
@endsection
