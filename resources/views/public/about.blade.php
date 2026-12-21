@extends('layouts.app')

@section('title', 'Tentang Kami — Pratama Design Studio')
@section('meta_description', 'Tentang Pratama Design Studio — PT Pratama Berkah Utama. Perusahaan desain interior & exterior design & build berdiri 2021 di Jakarta. Profil, Visi, Misi, dan Keunggulan kami.')

@section('content')

  {{-- ============================================================ --}}
  {{-- MAIN ABOUT CONTENT (4 SCREENSHOT BLOCKS)                     --}}
  {{-- ============================================================ --}}
  <main class="about-standalone-content section-pad" style="max-width: 1200px; margin: 0 auto; padding-top: 40px; padding-bottom: 70px; padding-left: 24px; padding-right: 24px;">

    {{-- Main Page Title: Tentang Kami --}}
    <div class="about-heading reveal" style="margin-bottom: 36px;">
      <h1 id="about-page-title" style="font-size: clamp(44px, 5.2vw, 84px); font-family: var(--font-display, 'Cormorant Garamond', serif); font-weight: 500; color: var(--text-heading, #221F1B); margin: 0; line-height: 1;" data-i18n="about.title">Tentang Kami</h1>
    </div>

    {{-- ============================================================ --}}
    {{-- BLOCK 1: PROFIL PERUSAHAAN + STATS CARD (SCREENSHOT 1)      --}}
    {{-- ============================================================ --}}
    <div class="about-profile-grid reveal">
      <div class="about-profile-text">
        <p class="section-kicker" data-i18n="about.profile_tag">PROFIL PERUSAHAAN</p>
        <h2 class="about-company-name">{{ $company->company_name ?? 'PT Pratama Berkah Utama' }}</h2>
        <div class="about-divider-bar"></div>
        
        <div class="about-paragraphs">
          @if(filled($company?->about_description))
            @if(str_starts_with(trim($company->about_description), 'Pratama Design Studio adalah'))
              <p data-i18n="about.company_default_desc">{!! nl2br(e($company->about_description)) !!}</p>
            @else
              <p>{!! nl2br(e($company->about_description)) !!}</p>
            @endif
          @else
            <p data-i18n="about.p1"><strong>Pratama Design Studio</strong> adalah brand dari PT Pratama Berkah Utama, perusahaan yang bergerak di bidang <em>interior &amp; exterior design &amp; build</em>. Berdiri sejak tahun 2021 dan berkantor di Jakarta, Indonesia.</p>
            <p data-i18n="about.p2">Kami menyediakan layanan lengkap mulai dari konsultasi fit-out, perencanaan proyek, manajemen anggaran, visualisasi 3D digital, proses produksi custom interior, hingga pelaksanaan fit-out dan renovasi secara end-to-end.</p>
            <p data-i18n="about.p3">Dengan pengalaman menangani berbagai jenis proyek — landed house, apartment, F&amp;B, booth, dan office — kami hadir sebagai mitra terpercaya untuk mewujudkan ruang impian Anda dengan standar kualitas tinggi.</p>
          @endif
        </div>

        {{-- Quick Facts Badges (2x2 Grid) --}}
        <div class="about-facts-grid">
          <div class="about-fact-item">
            <span class="fact-icon">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </span>
            <div>
              <span class="fact-label" data-i18n="about.fact_est">Berdiri</span>
              <span class="fact-val">2021</span>
            </div>
          </div>
          <div class="about-fact-item">
            <span class="fact-icon">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            </span>
            <div>
              <span class="fact-label" data-i18n="about.fact_loc">Lokasi</span>
              <span class="fact-val" data-i18n="about.fact_loc_val">Jakarta, Indonesia</span>
            </div>
          </div>
          <div class="about-fact-item">
            <span class="fact-icon">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
            </span>
            <div>
              <span class="fact-label" data-i18n="about.fact_port">Portfolio</span>
              <span class="fact-val" data-i18n="about.fact_port_val">20+ Proyek</span>
            </div>
          </div>
          <div class="about-fact-item">
            <span class="fact-icon">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
            </span>
            <div>
              <span class="fact-label" data-i18n="about.fact_cov">Jangkauan</span>
              <span class="fact-val" data-i18n="about.fact_cov_val">Multi-Kota</span>
            </div>
          </div>
        </div>
      </div>

      {{-- Stats Showcase Card --}}
      <div class="about-profile-card">
        <div class="about-brand-box">
          @php
            $aboutLogo = (!empty($company?->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($company->logo))
                ? $company->logo_url
                : asset('assets/images/logo-mark.png') . '?v=3';
          @endphp
          <div class="about-brand-icon" style="padding: 10px;">
            <img src="{{ $aboutLogo }}"
                 onerror="this.onerror=null; this.src='/assets/images/logo-mark.png?v=3';"
                 alt="{{ $company->brand_name ?? 'Pratama Design Studio' }}"
                 style="width: 100%; height: 100%; object-fit: contain; display: block;">
          </div>
          <h3 class="about-brand-title">{{ $company->brand_name ?? 'Pratama Design Studio' }}</h3>
          <p class="about-brand-sub" data-i18n="about.badge_sub">INTERIOR · EXTERIOR · DESIGN &amp; BUILD</p>
        </div>
        <div class="about-stats-row">
          <div class="about-stat-col">
            <div class="stat-number">20+</div>
            <div class="stat-caption" data-i18n="about.stat_projects">Proyek Selesai</div>
          </div>
          <div class="about-stat-col">
            <div class="stat-number">4+</div>
            <div class="stat-caption" data-i18n="about.stat_years">Tahun Pengalaman</div>
          </div>
          <div class="about-stat-col">
            <div class="stat-number">3+</div>
            <div class="stat-caption" data-i18n="about.stat_cities">Kota Jangkauan</div>
          </div>
        </div>
      </div>
    </div>

    {{-- ============================================================ --}}
    {{-- BLOCK 2: VISI & MISI (SCREENSHOT 2)                          --}}
    {{-- ============================================================ --}}
    <div class="about-vision-section reveal">
      <div class="about-sub-header">
        <p class="section-kicker" data-i18n="about.vision_tag">ARAH PERUSAHAAN</p>
        <h2 class="about-sub-title" data-i18n="about.vision_title">Visi &amp; Misi</h2>
        <div class="about-divider-bar"></div>
      </div>

      <div class="about-vision-cards">
        {{-- Card 1: Visi --}}
        <div class="vision-card">
          <div class="vision-icon-badge">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
          </div>
          <h3 class="vision-card-title" data-i18n="about.vis_title">Visi</h3>
          <div class="vision-line"></div>
          @if(filled($company?->vision))
            @if(str_starts_with(trim($company->vision), 'Menjadi perusahaan desain interior'))
              <p class="vision-card-desc" data-i18n="about.vis_desc">{{ $company->vision }}</p>
            @else
              <p class="vision-card-desc">{{ $company->vision }}</p>
            @endif
          @else
            <p class="vision-card-desc" data-i18n="about.vis_desc">
              Menjadi perusahaan desain interior terpercaya yang tidak hanya mengutamakan estetika, tetapi juga fungsionalitas ruang bagi pemiliknya — menghadirkan karya yang bertahan lama, bermakna, dan mencerminkan kepribadian penghuninya.
            </p>
          @endif
        </div>

        {{-- Card 2: Misi --}}
        <div class="vision-card">
          <div class="vision-icon-badge">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg>
          </div>
          <h3 class="vision-card-title" data-i18n="about.mis_title">Misi</h3>
          <div class="vision-line"></div>
          @if(filled($company?->mission))
            @if(str_starts_with(trim($company->mission), 'Memahami kebutuhan klien'))
              <p class="vision-card-desc" data-i18n="about.mis_desc">{!! nl2br(e($company->mission)) !!}</p>
            @else
              <p class="vision-card-desc">{!! nl2br(e($company->mission)) !!}</p>
            @endif
          @else
            <p class="vision-card-desc" data-i18n="about.mis_desc">
              Memahami kebutuhan klien secara mendalam dan menerjemahkannya menjadi desain yang menarik, praktis, fungsional, dan sesuai dengan anggaran yang tersedia — dengan komunikasi yang transparan sepanjang proses.
            </p>
          @endif
        </div>
      </div>
    </div>

    {{-- ============================================================ --}}
    {{-- BLOCK 3: MENGAPA KAMI / KEUNGGULAN (SCREENSHOT 3)            --}}
    {{-- ============================================================ --}}
    <div class="about-advantages-section reveal">
      <div class="advantages-grid">
        <div class="advantages-intro">
          <p class="section-kicker" data-i18n="about.adv_tag">MENGAPA KAMI</p>
          <h2 class="advantages-title" data-i18n="about.adv_title">Keunggulan Pratama Design Studio</h2>
          <div class="about-divider-bar"></div>
          <p class="advantages-desc" data-i18n="about.adv_desc">
            Kami hadir sebagai mitra terpercaya yang memberikan layanan desain interior komprehensif dengan standar kualitas tinggi dan nilai yang transparan.
          </p>
          <button type="button" class="btn-adv-consult trigger-contact-modal">
            <span data-i18n="about.adv_btn">Mulai Konsultasi</span>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          </button>
        </div>

        <div class="advantages-list">
          <div class="adv-card">
            <div class="adv-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18.178 8c5.096 0 5.096 8 0 8-5.095 0-7.178-8-12.178-8-5.096 0-5.096 8 0 8 5.095 0 7.178-8 12.178-8z"></path></svg>
            </div>
            <div class="adv-content">
              <h4 class="adv-item-title" data-i18n="about.adv1_title">One-Stop Solution</h4>
              <p class="adv-item-desc" data-i18n="about.adv1_desc">Dari konsultasi hingga fit-out selesai, semua ditangani oleh satu tim.</p>
            </div>
          </div>

          <div class="adv-card">
            <div class="adv-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
            </div>
            <div class="adv-content">
              <h4 class="adv-item-title" data-i18n="about.adv2_title">Free Pre-Layout &amp; Konsultasi</h4>
              <p class="adv-item-desc" data-i18n="about.adv2_desc">Klien mendapat konsep denah awal dan konsultasi fit-out gratis sebelum agreement.</p>
            </div>
          </div>

          <div class="adv-card">
            <div class="adv-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </div>
            <div class="adv-content">
              <h4 class="adv-item-title" data-i18n="about.adv3_title">Fleksibel dalam Budget</h4>
              <p class="adv-item-desc" data-i18n="about.adv3_desc">Kami menyesuaikan desain dan material dengan anggaran yang dimiliki klien.</p>
            </div>
          </div>

          <div class="adv-card">
            <div class="adv-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"></path><path d="M18 18h.01"></path><path d="M14 18h.01"></path></svg>
            </div>
            <div class="adv-content">
              <h4 class="adv-item-title" data-i18n="about.adv4_title">Workshop &amp; Fasilitas Produksi Sendiri</h4>
              <p class="adv-item-desc" data-i18n="about.adv4_desc">Produksi furniture dan elemen interior custom dilakukan di workshop kami sendiri.</p>
            </div>
          </div>

          <div class="adv-card">
            <div class="adv-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
            </div>
            <div class="adv-content">
              <h4 class="adv-item-title" data-i18n="about.adv5_title">Pengalaman Multi-Segmen</h4>
              <p class="adv-item-desc" data-i18n="about.adv5_desc">Berpengalaman menangani residential, F&amp;B, retail, dan office project.</p>
            </div>
          </div>

          <div class="adv-card">
            <div class="adv-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon><line x1="8" y1="2" x2="8" y2="18"></line><line x1="16" y1="6" x2="16" y2="22"></line></svg>
            </div>
            <div class="adv-content">
              <h4 class="adv-item-title" data-i18n="about.adv6_title">Mampu Multi-Kota</h4>
              <p class="adv-item-desc" data-i18n="about.adv6_desc">Kami dapat menangani proyek di berbagai kota di Indonesia.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- ============================================================ --}}
    {{-- BLOCK 4: MEET OUR PRINCIPAL (SCREENSHOT 4)                   --}}
    {{-- ============================================================ --}}
    <div class="about-principal-box reveal" style="padding-top: 10px; padding-bottom: 20px;">
      <div class="principal-featured-card">
        <div class="principal-avatar-col">
          <div class="principal-avatar-circle">
            <span>K</span>
          </div>
          <span class="principal-avatar-label">Principal</span>
        </div>
        <div class="principal-bio-col">
          <p class="principal-role-badge" data-i18n="about.principal_tag">FOUNDER &amp; CEO</p>
          <h3 class="principal-person-name" data-i18n="about.principal_name">Kaleb Wahyu Pratama</h3>
          <div class="principal-divider"></div>
          <p class="principal-bio-text" data-i18n="about.principal_desc">
            Sebagai Founder dan CEO Pratama Design Studio, Kaleb memimpin setiap proyek dengan visi desain yang kuat dan komitmen terhadap kualitas. Beliau berpengalaman dalam menangani proyek interior &amp; exterior residential, F&amp;B, dan commercial di berbagai kota Indonesia.
          </p>
          <div class="principal-tag-badges">
            <span class="principal-pill" data-i18n="about.tag_interior">Interior Design</span>
            <span class="principal-pill" data-i18n="about.tag_pm">Project Management</span>
            <span class="principal-pill" data-i18n="about.tag_db">Design &amp; Build</span>
          </div>
        </div>
      </div>
    </div>

  </main>

  {{-- ============================================================ --}}
  {{-- CALL TO ACTION (Tertarik Bekerja Sama?)                       --}}
  {{-- ============================================================ --}}
  <section class="about-page-cta">
    <div class="cta-inner">
      <h3 data-i18n="about.cta_title">Tertarik Bekerja Sama?</h3>
      <p data-i18n="about.cta_desc">Konsultasikan kebutuhan desain Anda bersama kami. Gratis dan tanpa kewajiban.</p>
      <button type="button" class="btn-adv-consult trigger-contact-modal" style="margin: 0 auto;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
        <span data-i18n="about.cta_btn">Konsultasi Sekarang</span>
      </button>
    </div>
  </section>

@endsection

@section('scripts')
<script>
  // Modal triggering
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
