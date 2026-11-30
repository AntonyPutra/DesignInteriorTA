@extends('layouts.app')

@section('title', 'Portfolio â€” Karya Kami')
@section('meta_description', 'Portfolio proyek Pratama Design Studio: Landed House, Apartment, F&B, Booth, Office. Lihat karya desain interior dan exterior terbaik kami di Jakarta.')

@section('content')

  <main class="portfolio-page-main">
    {{-- ============================================================ --}}
    {{-- PAGE HERO (Minimalist & Luxury Editorial)                    --}}
    {{-- ============================================================ --}}
    <section class="page-hero" aria-labelledby="page-hero-title">
      <div class="page-hero-inner">
        <nav class="page-breadcrumb" aria-label="Breadcrumb">
          <a href="{{ route('home') }}">Home</a>
          <span class="breadcrumb-sep" aria-hidden="true">â€º</span>
          <span class="breadcrumb-current">Portfolio</span>
        </nav>
        
        <p class="page-hero-eyebrow" data-i18n="portfolio.eyebrow">Portofolio Proyek</p>
        <h1 class="page-hero-title" id="page-hero-title" data-i18n="portfolio.title">Karya Kami</h1>
        <p class="page-hero-desc" data-i18n="portfolio.page_desc">
          Setiap proyek adalah cerminan dari kolaborasi kami dengan klien â€” menciptakan ruang yang fungsional, estetis, dan penuh makna.
        </p>
      </div>
    </section>

    {{-- ============================================================ --}}
    {{-- PORTFOLIO CONTENT & FILTER SECTION                            --}}
    {{-- ============================================================ --}}
    <section class="portfolio-content-section section-pad">
      <div class="portfolio-container">
        
        {{-- Category Filter Bar --}}
        <div class="portfolio-filter-wrap">
          <div class="portfolio-filter-bar" role="tablist" aria-label="Kategori Portfolio">
            <a href="{{ route('portfolio.index') }}"
               class="filter-pill {{ $activeCategory === 'all' ? 'is-active' : '' }}"
               role="tab"
               aria-selected="{{ $activeCategory === 'all' ? 'true' : 'false' }}">
              <span class="filter-pill-icon">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
              </span>
              <span data-i18n="portfolio.filter_all">Semua Karya</span>
            </a>
            @foreach($categories as $category)
            <a href="{{ route('portfolio.index', ['category' => $category->slug]) }}"
               class="filter-pill {{ $activeCategory === $category->slug ? 'is-active' : '' }}"
               role="tab"
               aria-selected="{{ $activeCategory === $category->slug ? 'true' : 'false' }}">
              {{ $category->name }}
            </a>
            @endforeach
          </div>

          {{-- Filter Counter --}}
          <div class="portfolio-count-meta">
            <span><span data-i18n="portfolio.showing">Menampilkan</span> <strong>{{ $portfolios->total() }}</strong> <span data-i18n="portfolio.projects_unit">proyek</span></span>
            @if($activeCategory !== 'all')
              <span class="count-category-badge"><span data-i18n="portfolio.category_prefix">Kategori:</span> <em>{{ $categories->firstWhere('slug', $activeCategory)?->name }}</em></span>
            @endif
          </div>
        </div>

        {{-- Portfolio Grid --}}
        @if($portfolios->count())
          <div class="portfolio-grid" id="portfolioGalleryGrid">
            @foreach($portfolios as $portfolio)
              <x-portfolio-card :portfolio="$portfolio" />
            @endforeach
          </div>

          {{-- Custom Minimalist Pagination --}}
          @if($portfolios->hasPages())
            <div class="portfolio-pagination-wrap">
              {{ $portfolios->links('vendor.pagination.portfolio') }}
            </div>
          @endif
        @else
          {{-- Clean Empty State --}}
          <div class="portfolio-empty-state">
            <div class="empty-state-icon">
              <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21 15 16 10 5 21"></polyline>
              </svg>
            </div>
            <h3 data-i18n="portfolio.empty_title">Belum Ada Proyek</h3>
            <p data-i18n="portfolio.empty_desc">Proyek dalam kategori ini belum tersedia saat ini.</p>
            <a href="{{ route('portfolio.index') }}" class="btn-return-all">
              <span data-i18n="portfolio.btn_all">Lihat Semua Proyek</span>
              <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="M3 8H13M13 8L8.5 3.5M13 8L8.5 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
          </div>
        @endif

        {{-- Consultation Callout Strip --}}
        <div class="portfolio-callout-strip">
          <div class="callout-copy">
            <p class="callout-eyebrow">Konsultasi Desain &amp; Build</p>
            <h3>Tertarik Mewujudkan Ruang Impian Anda?</h3>
            <p class="callout-desc">Diskusikan ide, ukuran ruang, dan preferensi estetika Anda bersama tim arsitek dan desainer interior Pratama.</p>
          </div>
          <div class="callout-action">
            <a href="#contactModal" class="btn-callout-consult trigger-contact-modal">
              <span>Konsultasikan Proyek</span>
              <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="M3 8H13M13 8L8.5 3.5M13 8L8.5 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
          </div>
        </div>

      </div>
    </section>
  </main>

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
          <span aria-hidden="true">â†’</span>
        </button>
      </form>
    </div>
  </dialog>


@endsection

@section('scripts')
<script>
  // Subpage script for modal triggering and active header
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
