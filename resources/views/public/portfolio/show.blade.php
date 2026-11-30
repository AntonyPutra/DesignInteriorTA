@extends('layouts.app')

@section('title', $portfolio->title . ' — Portfolio')
@section('meta_description', Str::limit($portfolio->description ?? $portfolio->title . ' — Proyek desain interior oleh Pratama Design Studio di Jakarta.', 160))

@section('content')

{{-- ============================================================ --}}
{{-- MAIN IMAGE HERO                                               --}}
{{-- ============================================================ --}}
<section class="relative min-h-[55vh] flex items-end overflow-hidden" style="background-color: #1E1812;">
    {{-- Background Image / Placeholder --}}
    @if($portfolio->main_image && Storage::disk('public')->exists($portfolio->main_image))
        <img src="{{ Storage::url($portfolio->main_image) }}"
             alt="{{ $portfolio->title }}"
             class="absolute inset-0 w-full h-full object-cover">
    @else
        <div class="absolute inset-0"
             style="background: linear-gradient(135deg, #2A2219 0%, #3E372C 40%, #5A4A38 70%, #8A6F55 100%);">
            <div class="absolute inset-0 flex items-center justify-center opacity-10">
                <i class="fas fa-couch" style="font-size: 10rem; color: white;"></i>
            </div>
        </div>
    @endif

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
            <span style="color: #B85C4A;">{{ Str::limit($portfolio->title, 30) }}</span>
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
            style="font-family: 'Cormorant Garamond', serif;">
            {{ $portfolio->title }}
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
<section class="py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12 lg:gap-16">

            {{-- Left: Description --}}
            <div class="lg:col-span-2">
                <h2 class="font-display text-2xl font-semibold mb-3"
                    style="font-family: 'Cormorant Garamond', serif; color: #3E372C;">
                    Tentang Proyek
                </h2>
                <div class="w-10 h-0.5 mb-6" style="background-color: #B85C4A;"></div>

                @if($portfolio->description)
                <div class="prose prose-sm max-w-none text-gray-600 leading-relaxed">
                    {!! nl2br(e($portfolio->description)) !!}
                </div>
                @else
                <p class="text-gray-400 italic">Deskripsi proyek tidak tersedia.</p>
                @endif

                {{-- Gallery --}}
                @if($portfolio->images->count())
                <div class="mt-12">
                    <h3 class="font-display text-xl font-semibold mb-2"
                        style="font-family: 'Cormorant Garamond', serif; color: #3E372C;">
                        Galeri Foto
                    </h3>
                    <div class="w-8 h-0.5 mb-6" style="background-color: #B85C4A;"></div>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($portfolio->images as $img)
                        <div class="group relative aspect-square rounded-lg overflow-hidden cursor-pointer"
                             onclick="openLightbox('{{ Storage::url($img->image) }}', '{{ $img->caption }}')"
                             style="background-color: #F8F5EF;">
                            <img src="{{ Storage::url($img->image) }}"
                                 alt="{{ $img->caption ?? $portfolio->title }}"
                                 class="w-full h-full object-cover transition-transform duration-400 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300 flex items-center justify-center">
                                <i class="fas fa-expand-alt text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300"></i>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- CTA --}}
                <div class="mt-12 p-7 rounded-2xl" style="background-color: #F8F5EF; border: 1px solid #E2DDD6;">
                    <h3 class="font-semibold text-base mb-2" style="color: #3E372C;">Tertarik dengan Proyek Serupa?</h3>
                    <p class="text-sm text-gray-500 mb-4">Konsultasikan kebutuhan desain Anda dan dapatkan pre-layout concept gratis.</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('consultation.create') }}?category={{ $portfolio->category?->slug }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded text-sm font-semibold text-white transition-all duration-200 hover:opacity-90"
                           style="background-color: #B85C4A;">
                            <i class="fas fa-comment-dots"></i>
                            Konsultasi Proyek Serupa
                        </a>
                        <a href="{{ route('portfolio.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded text-sm font-semibold transition-all duration-200 hover:opacity-80"
                           style="background-color: #3E372C; color: white;">
                            <i class="fas fa-arrow-left text-xs"></i>
                            Kembali ke Portfolio
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right: Project Details Panel --}}
            <div>
                <div class="sticky top-24 rounded-2xl overflow-hidden" style="border: 1px solid #E2DDD6;">
                    {{-- Header --}}
                    <div class="p-5" style="background-color: #3E372C;">
                        <h3 class="font-semibold text-white text-sm tracking-wider uppercase">Detail Proyek</h3>
                    </div>

                    {{-- Details --}}
                    <div class="divide-y" style="divide-color: #F0EDEA; background: white;">
                        @foreach([
                            ['fas fa-tag',          'Kategori',     $portfolio->category?->name],
                            ['fas fa-tools',        'Jenis Proyek', $portfolio->project_type],
                            ['fas fa-door-open',    'Jenis Ruangan',$portfolio->room_type],
                            ['fas fa-paint-brush',  'Design Style', $portfolio->design_style],
                            ['fas fa-map-marker',   'Lokasi',       $portfolio->location],
                            ['fas fa-user',         'Klien',        $portfolio->client_name],
                            ['fas fa-calendar',     'Tahun',        $portfolio->year],
                        ] as [$icon, $label, $value])
                        @if($value)
                        <div class="flex items-start gap-3 px-5 py-3.5">
                            <div class="w-7 h-7 rounded flex items-center justify-center flex-shrink-0 mt-0.5"
                                 style="background-color: #FEF6F4;">
                                <i class="{{ $icon }} text-xs" style="color: #B85C4A;"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-[0.65rem] font-medium uppercase tracking-wider mb-0.5" style="color: #8A6F55;">{{ $label }}</div>
                                <div class="text-sm font-medium" style="color: #3E372C;">{{ $value }}</div>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>

                    {{-- WhatsApp CTA --}}
                    <div class="p-4" style="background-color: #F8F5EF; border-top: 1px solid #E2DDD6;">
                        <a href="https://wa.me/6282213641995?text=Halo%2C%20saya%20tertarik%20dengan%20proyek%20{{ urlencode($portfolio->title) }}%20di%20Pratama%20Design%20Studio."
                           target="_blank"
                           class="flex items-center justify-center gap-2 w-full py-3 rounded-lg text-sm font-semibold text-white transition-opacity hover:opacity-90"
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
<section class="py-16" style="background-color: #F8F5EF; border-top: 1px solid #E2DDD6;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-2xl font-semibold mb-8"
            style="font-family: 'Cormorant Garamond', serif; color: #3E372C;">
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
      <button class="lightbox-close-btn" type="button" aria-label="Tutup foto" onclick="closeLightbox()">&times;</button>
      <img id="lightboxImg" src="" alt="" class="lightbox-main-img" />
      <p id="lightboxCaption" class="lightbox-caption-text"></p>
    </div>
  </div>

  {{-- ============================================================ --}}
  {{-- KONSULTASI / CONTACT MODAL DIALOG                            --}}
  {{-- ============================================================ --}}
  <dialog class="contact-modal" id="contactModal">
    <div class="contact-modal-backdrop" onclick="document.getElementById('contactModal').close()"></div>
    <div class="contact-modal-box">
      <button class="modal-close-btn" type="button" aria-label="Tutup form" onclick="document.getElementById('contactModal').close()">&times;</button>
      <div class="modal-header">
        <span class="modal-brand-badge">P</span>
        <h3 class="modal-title">Konsultasi Proyek</h3>
        <p class="modal-subtitle">Ceritakan rencana interior atau renovasi Anda. Tim Pratama akan merespons dalam waktu 1x24 jam.</p>
      </div>
      <form class="modal-form" id="consultationModalForm" action="{{ route('consultation.store') }}" method="POST">
        @csrf
        <div class="form-row">
          <div class="form-group">
            <label for="formName">Nama Lengkap</label>
            <input type="text" id="formName" name="name" placeholder="Nama Anda" required />
          </div>
          <div class="form-group">
            <label for="formEmail">Alamat Email</label>
            <input type="email" id="formEmail" name="email" placeholder="nama@email.com" required />
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="formPhone">Nomor WhatsApp / HP</label>
            <input type="tel" id="formPhone" name="phone" placeholder="+62 8..." required />
          </div>
          <div class="form-group">
            <label for="formSubject">Jenis Layanan</label>
            <select id="formSubject" name="subject">
              <option value="residential">Interior Rumah Tinggal (Landed House)</option>
              <option value="apartment">Interior Apartemen</option>
              <option value="commercial">Komersial / F&amp;B / Cafe / Resto</option>
              <option value="office">Kantor / Office &amp; Reception</option>
              <option value="booth">Booth Pameran</option>
              <option value="consultation">Konsultasi &amp; Estimasi Biaya</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label for="formMessage">Detail Proyek / Pesan</label>
          <textarea id="formMessage" name="message" rows="4" placeholder="Ceritakan ukuran lokasi, konsep yang diinginkan, atau estimasi jadwal..." required></textarea>
        </div>
        <button type="submit" class="btn-modal-submit">
          <span>Kirim Pesan Konsultasi</span>
          <span aria-hidden="true">→</span>
        </button>
      </form>
    </div>
  </dialog>

  {{-- ============================================================ --}}
  {{-- 4-COLUMN CONTACT & FOOTER SECTION                             --}}
  {{-- ============================================================ --}}
  <footer class="contact-footer" id="contact" aria-labelledby="footer-title">
    <div class="contact-footer-inner">
      
      <!-- Column 1: Brand Info & Social Media -->
      <div class="footer-col footer-col-brand">
        <div class="brand-badge-row">
          <span class="brand-icon-sm">P</span>
          <div class="brand-title-wrap">
            <strong id="footer-title" class="brand-main-title">Pratama Design Studio</strong>
            <span class="brand-sub-title">PT Pratama Berkah Utama</span>
          </div>
        </div>
        <p class="brand-desc">
          Pratama Design Studio &amp; Build spesialis konsultasi interior dan eksterior, desain arsitektur, perencanaan tata ruang, produksi custom workshop, dan renovasi di Jakarta.
        </p>
        <div class="social-icon-row" aria-label="Media Sosial Pratama">
          <a href="https://instagram.com/pratamaid.studio" target="_blank" rel="noopener noreferrer" class="social-circle-btn" aria-label="Instagram">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
            </svg>
          </a>
          <a href="https://wa.me/6282213641995" target="_blank" rel="noopener noreferrer" class="social-circle-btn" aria-label="WhatsApp">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
            </svg>
          </a>
          <a href="mailto:pratamadsb@gmail.com" class="social-circle-btn" aria-label="Email">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
              <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
          </a>
          <a href="https://pratamadesign.com" target="_blank" rel="noopener noreferrer" class="social-circle-btn" aria-label="Website">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="2" y1="12" x2="22" y2="12"></line>
              <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
            </svg>
          </a>
        </div>
      </div>

      <!-- Column 2: Menu Utama -->
      <div class="footer-col footer-col-menu">
        <h3 class="footer-col-title">Menu Utama</h3>
        <div class="footer-title-bar"></div>
        <ul class="footer-menu-list">
          <li><a href="{{ route('home') }}#home"><span class="menu-chevron">&gt;</span> Home</a></li>
          <li><a href="{{ route('home') }}#about"><span class="menu-chevron">&gt;</span> About Us</a></li>
          <li><a href="{{ route('home') }}#services"><span class="menu-chevron">&gt;</span> Services</a></li>
          <li><a href="{{ route('portfolio.index') }}"><span class="menu-chevron">&gt;</span> Portfolio</a></li>
          <li><a href="{{ route('home') }}#process"><span class="menu-chevron">&gt;</span> How We Work</a></li>
          <li><a href="#contactModal" class="trigger-contact-modal"><span class="menu-chevron">&gt;</span> Konsultasi Form</a></li>
        </ul>
      </div>

      <!-- Column 3: Hubungi Kami -->
      <div class="footer-col footer-col-contact">
        <h3 class="footer-col-title">Hubungi Kami</h3>
        <div class="footer-title-bar"></div>
        <div class="contact-info-list">
          <div class="contact-info-item">
            <span class="info-icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
              </svg>
            </span>
            <div class="info-content">
              <span>Puri Orchard Apt. Orange Grove 21/09, Jakarta Barat 11740</span>
            </div>
          </div>

          <a href="tel:+6282213641995" class="contact-info-item contact-info-link">
            <span class="info-icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
              </svg>
            </span>
            <div class="info-content">
              <span>Telepon: +62 822 1364 1995</span>
            </div>
          </a>

          <a href="mailto:pratamadsb@gmail.com" class="contact-info-item contact-info-link">
            <span class="info-icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
              </svg>
            </span>
            <div class="info-content">
              <span>pratamadsb@gmail.com</span>
            </div>
          </a>

          <a href="https://wa.me/6282213641995" target="_blank" rel="noopener noreferrer" class="contact-info-item contact-info-link">
            <span class="info-icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
              </svg>
            </span>
            <div class="info-content">
              <span>WA : +62 822 1364 1995</span>
            </div>
          </a>

          <div class="contact-info-item">
            <span class="info-icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
              </svg>
            </span>
            <div class="info-content">
              <span>Jam Kerja: Senin – Sabtu 08:30 – 17:30</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Column 4: Lokasi Kami (Map) -->
      <div class="footer-col footer-col-location">
        <h3 class="footer-col-title">Lokasi Kami</h3>
        <div class="footer-title-bar"></div>
        <div class="map-card-container">
          <a href="https://maps.google.com/?q=Puri+Orchard+Apartment+Jakarta" target="_blank" rel="noopener noreferrer" class="map-open-badge">
            <span>Open In Maps</span>
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
              <polyline points="15 3 21 3 21 9"></polyline>
              <line x1="10" y1="14" x2="21" y2="3"></line>
            </svg>
          </a>
          <iframe 
            src="https://maps.google.com/maps?q=Puri+Orchard+Apartment+Jakarta&t=&z=14&ie=UTF8&iwloc=&output=embed" 
            class="map-frame" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade" 
            title="Lokasi Kantor Pratama Design Studio">
          </iframe>
        </div>
      </div>

    </div>

    <!-- Sub-Footer Copyright Bar -->
    <div class="footer-bottom-bar">
      <p class="copyright-text">&copy; {{ date('Y') }} PT Pratama Berkah Utama. All rights reserved.</p>
      <p class="tagline-text">Interior &amp; Exterior Design and Build &middot; Jakarta</p>
    </div>

    <!-- Floating Back to Top Button -->
    <a href="#top" class="back-to-top" id="backToTop" aria-label="Back to top">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <line x1="12" y1="19" x2="12" y2="5"></line>
        <polyline points="5 12 12 5 19 12"></polyline>
      </svg>
    </a>
  </footer>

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
