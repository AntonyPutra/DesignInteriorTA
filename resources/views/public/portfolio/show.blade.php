@extends('layouts.app')

@section('title', $portfolio->localizedTitle() . ' — Portfolio')
@section('meta_description', Str::limit($portfolio->localizedDescription() ?? $portfolio->localizedTitle() . ' — Proyek desain interior oleh Pratama Design Studio.', 160))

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
        <div class="flex items-center gap-2 text-sm mb-4" style="color: rgba(255,255,255,0.5);">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
            <i class="fas fa-chevron-right text-[0.6rem]"></i>
            <a href="{{ route('portfolio.index') }}" class="hover:text-white transition-colors">Portfolio</a>
            <i class="fas fa-chevron-right text-[0.6rem]"></i>
            <span style="color: #B85C4A;"
                  data-lang-id="{{ Str::limit($portfolio->title, 30) }}"
                  data-lang-en="{{ Str::limit($portfolio->localizedTitle('en'), 30) }}">{{ Str::limit($portfolio->localizedTitle(), 30) }}</span>
        </div>

        {{-- Category badge --}}
        <div class="mb-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold text-white"
                  style="background-color: rgba(184,92,74,0.85);">
                {{ $portfolio->category->name ?? 'Portfolio' }}
            </span>
        </div>

        {{-- Title --}}
        <h1 class="font-display text-3xl lg:text-5xl font-semibold text-white leading-tight"
            style="font-family: 'Cormorant Garamond', serif;"
            data-lang-id="{{ $portfolio->title }}"
            data-lang-en="{{ $portfolio->localizedTitle('en') }}">
            {{ $portfolio->localizedTitle() }}
        </h1>

        <div class="flex flex-wrap items-center gap-4 mt-3">
            @if($portfolio->location)
            <span class="flex items-center gap-1.5 text-sm" style="color: rgba(255,255,255,0.65);">
                <i class="fas fa-map-marker-alt text-xs" style="color: #B85C4A;"></i>
                {{ $portfolio->location }}
            </span>
            @endif
            @if($portfolio->year)
            <span class="flex items-center gap-1.5 text-sm" style="color: rgba(255,255,255,0.65);">
                <i class="fas fa-calendar text-xs" style="color: #B85C4A;"></i>
                {{ $portfolio->year }}
            </span>
          @endif
        </div>
      </div>
    </section>

{{-- ============================================================ --}}
{{-- PROJECT DETAILS + DESCRIPTION                                 --}}
{{-- ============================================================ --}}
<section class="py-16 lg:py-20 transition-colors duration-300" style="background-color: var(--paper);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12 lg:gap-16">

            {{-- Left: Description --}}
            <div class="lg:col-span-2">
                <h2 class="font-display text-2xl font-semibold mb-3"
                    style="font-family: 'Cormorant Garamond', serif; color: var(--text-heading);" data-i18n="port_show.about">
                    Tentang Proyek
                </h2>
                <div class="w-10 h-0.5 mb-6" style="background-color: var(--accent);"></div>

                @if($portfolio->description)
                @php
                    $descIdHtml = nl2br(e($portfolio->description));
                    $descEnHtml = nl2br(e($portfolio->localizedDescription('en')));
                @endphp
                <div class="prose prose-sm max-w-none leading-relaxed"
                     style="color: var(--text-lead);"
                     data-lang-html="1"
                     data-lang-id="{{ $descIdHtml }}"
                     data-lang-en="{{ $descEnHtml }}">
                    {!! nl2br(e($portfolio->localizedDescription())) !!}
                </div>
                @else
                <p class="italic" style="color: var(--muted);" data-i18n="port_show.no_desc">Deskripsi proyek tidak tersedia.</p>
                @endif

                {{-- Gallery --}}
                @php
                    $galleryImages = $portfolio->getGalleryImages();
                @endphp
                @if(count($galleryImages) > 0)
                <div class="mt-12">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-display text-xl font-semibold"
                            style="font-family: 'Cormorant Garamond', serif; color: var(--text-heading);" data-i18n="port_show.gallery">
                            Galeri Foto
                        </h3>
                        <span class="text-xs px-2.5 py-1 rounded-full border"
                              style="background-color: var(--card-bg); border-color: var(--line); color: var(--muted);">
                            {{ count($galleryImages) }} Foto
                        </span>
                    </div>
                    <div class="w-8 h-0.5 mb-6" style="background-color: var(--accent);"></div>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($galleryImages as $img)
                        <div class="group relative rounded-xl overflow-hidden cursor-pointer border"
                             onclick="openLightbox('{{ $img['url'] }}', '{{ addslashes($img['caption']) }}')"
                             style="aspect-ratio: 1 / 1; background-color: var(--card-bg); border-color: var(--card-border);">
                            <img src="{{ $img['url'] }}"
                                 alt="{{ $img['caption'] }}"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='/images/dummy/default.jpg';"
                                 class="w-full h-full object-cover transition-transform duration-400 group-hover:scale-110"
                                 style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/25 transition-all duration-300 flex items-center justify-center">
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
                <div class="mt-12 p-7 rounded-2xl border transition-colors duration-300"
                     style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                    <h3 class="font-semibold text-base mb-2" style="color: var(--text-heading);" data-i18n="ai_port.cta_title">Tertarik dengan Proyek Serupa?</h3>
                    <p class="text-sm mb-4" style="color: var(--muted);" data-i18n="port_show.cta_desc">Konsultasikan kebutuhan desain Anda dan dapatkan pre-layout concept gratis.</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('consultation.create') }}?category={{ $portfolio->category?->slug }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold text-white transition-all duration-200 hover:opacity-90"
                           style="background-color: var(--accent);">
                            <i class="fas fa-comment-dots"></i>
                            <span data-i18n="port_show.cta_btn">Konsultasi Proyek Serupa</span>
                        </a>
                        <a href="{{ route('portfolio.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 hover:opacity-85"
                           style="background-color: var(--brown-deep); color: #ffffff;">
                            <i class="fas fa-arrow-left text-xs"></i>
                            <span data-i18n="port_show.back">Kembali ke Portfolio</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right: Project Details Panel --}}
            <div>
                <div class="sticky top-24 rounded-2xl overflow-hidden border transition-colors duration-300"
                     style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                    {{-- Header --}}
                    <div class="p-5" style="background-color: var(--brown-deep);">
                        <h3 class="font-semibold text-white text-sm tracking-wider uppercase" data-i18n="port_show.detail_title">Detail Proyek</h3>
                    </div>

                    {{-- Details --}}
                    <div style="background-color: var(--card-bg);">
                        @php
                            $isClientConfidential = (bool) ($portfolio->hide_client_name ?? false)
                                || empty($portfolio->public_client_name)
                                || preg_match('/(?:nda|private|confidential|rahasia|dataset uji|anonym)/i', (string) $portfolio->client_name);
                        @endphp
                        @foreach([
                            ['fas fa-tag',          'Kategori',      $portfolio->category?->name,                        'port_show.lbl_cat'],
                            ['fas fa-tools',        'Jenis Proyek',  $portfolio->project_type,                          'port_show.lbl_type'],
                            ['fas fa-door-open',    'Jenis Ruangan', $portfolio->room_type,                             'port_show.lbl_room'],
                            ['fas fa-paint-brush',  'Design Style',  $portfolio->design_style,                          'port_show.lbl_style'],
                            ['fas fa-map-marker',   'Lokasi',        $portfolio->location,                              'port_show.lbl_loc'],
                            ['fas fa-user',         'Klien',         $isClientConfidential ? null : $portfolio->public_client_name, 'port_show.lbl_client'],
                            ['fas fa-calendar',     'Tahun',         $portfolio->year,                                  'port_show.lbl_year'],
                        ] as [$icon, $label, $value, $lKey])
                        @if($value)
                        <div class="flex items-start gap-3 px-5 py-3.5 border-b last:border-b-0" style="border-color: var(--line);">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5"
                                 style="background-color: rgba(181, 91, 72, 0.12);">
                                <i class="{{ $icon }} text-xs" style="color: var(--accent);"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-[0.65rem] font-medium uppercase tracking-wider mb-0.5" style="color: var(--muted);" data-i18n="{{ $lKey }}">{{ $label }}</div>
                                <div class="text-sm font-medium" style="color: var(--text-heading);">{{ $value }}</div>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>

                    {{-- WhatsApp CTA --}}
                    @php
                        $showWaDigits = preg_replace('/[^0-9]/', '', $companyProfile?->whatsapp ?? '') ?: '6282213641995';
                        if (str_starts_with($showWaDigits, '0')) {
                            $showWaDigits = '62' . substr($showWaDigits, 1);
                        }
                    @endphp
                    <div class="p-4 border-t" style="background-color: var(--paper); border-color: var(--line);">
                        <a href="https://wa.me/{{ $showWaDigits }}?text=Halo%2C%20saya%20tertarik%20dengan%20proyek%20{{ urlencode($portfolio->title) }}%20di%20{{ urlencode($companyProfile->brand_name ?? 'Pratama Design Studio') }}."
                           target="_blank"
                           class="flex items-center justify-center gap-2 w-full py-3 rounded-lg text-sm font-semibold text-white transition-opacity hover:opacity-90"
                           style="background-color: #25D366;">
                            <i class="fab fa-whatsapp text-lg"></i>
                            <span>Chat WhatsApp</span>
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
<section class="py-16 border-t transition-colors duration-300" style="background-color: var(--paper); border-color: var(--line);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-2xl font-semibold mb-8"
            style="font-family: 'Cormorant Garamond', serif; color: var(--text-heading);" data-i18n="portfolio.related_eyebrow">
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
  </main>

  {{-- Lightbox Dialog Modal --}}
  <div id="lightboxModal" class="lightbox-dialog" onclick="closeLightbox()">
    <div class="lightbox-dialog-inner" onclick="event.stopPropagation()">
      <button class="lightbox-close-btn" type="button" aria-label="Tutup foto" data-i18n-aria-label="port_show.close_photo" onclick="closeLightbox()">&times;</button>
      <img id="lightboxImg" src="" alt="" class="lightbox-main-img" />
      <p id="lightboxCaption" class="lightbox-caption-text"></p>
    </div>
  </div>

@endsection

@section('scripts')
<script>
  function openLightbox(src, caption) {
    const modal = document.getElementById('lightboxModal');
    const img = document.getElementById('lightboxImg');
    const cap = document.getElementById('lightboxCaption');
    if (modal && img) {
      img.src = src;
      cap.textContent = caption || '';
      modal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeLightbox() {
    const modal = document.getElementById('lightboxModal');
    if (modal) {
      modal.classList.remove('is-open');
      document.body.style.overflow = '';
    }
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
  });

  document.addEventListener('DOMContentLoaded', function() {
    const triggers = document.querySelectorAll('.trigger-contact-modal');
    const modal = document.getElementById('contactModal');
    triggers.forEach(trigger => {
      trigger.addEventListener('click', function(e) {
        e.preventDefault();
        if (modal) modal.showModal();
      });
    });
  });
</script>
@endsection
