{{-- Pratama Design Studio - Canonical Site Header --}}
@php
  $navBrandName = $companyProfile->brand_name ?? 'Pratama Design Studio';
  $navLogoUrl = (!empty($companyProfile?->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($companyProfile->logo))
      ? $companyProfile->logo_url
      : asset('assets/images/logo-mark.png') . '?v=3';
@endphp
<header class="site-header {{ !request()->routeIs('home') ? 'is-subpage is-visible' : '' }}" id="top">
  <a class="brand shrink-0" href="{{ route('home') }}" aria-label="{{ $navBrandName }}">
    <span class="brand-icon">
      <img src="{{ $navLogoUrl }}"
        onerror="this.onerror=null; this.src='/assets/images/logo-mark.png?v=3';"
        alt="{{ $navBrandName }}"
        class="h-8 md:h-9 w-auto object-contain block">
    </span>
    <span class="brand-copy">
      <span class="brand-word whitespace-nowrap">{{ $navBrandName }}</span>
      <span class="brand-subtitle whitespace-nowrap">Interior Design &amp; Build</span>
    </span>
  </a>

  <nav class="desktop-nav flex items-center gap-4 xl:gap-5" aria-label="Main navigation">
    <a class="whitespace-nowrap text-[13px] {{ request()->routeIs('home') ? 'active' : '' }}"
      href="{{ route('home') }}" data-i18n="nav.home">Home</a>
    <a class="whitespace-nowrap text-[13px] {{ request()->routeIs('about') ? 'active' : '' }}"
      href="{{ route('about') }}" data-i18n="nav.about">About</a>
    <a class="whitespace-nowrap text-[13px] {{ request()->routeIs('services.*') ? 'active' : '' }}"
      href="{{ route('services.index') }}" data-i18n="nav.services">Services</a>
    <a class="whitespace-nowrap text-[13px] {{ request()->routeIs('portfolio.*') ? 'active' : '' }}"
      href="{{ route('portfolio.index') }}" data-i18n="nav.portfolio">Portfolio</a>
    <a class="whitespace-nowrap text-[13px] {{ request()->routeIs('ai-portfolio.*') ? 'active' : '' }}" href="{{ route('ai-portfolio.index') }}" data-i18n="nav.ai_search">Cari AI</a>

    {{-- Estimator Dropdown for compact 13" laptop viewports --}}
    <div class="nav-dropdown-wrapper relative group shrink-0" x-data="{ open: false }" @mouseenter="open = true"
      @mouseleave="open = false">
      <button type="button" @click="open = !open"
        class="nav-dropdown-trigger whitespace-nowrap text-[13px] flex items-center gap-1 transition-colors cursor-pointer {{ request()->routeIs('estimator.*') || request()->routeIs('ai-estimator.*') || request()->routeIs('ai-room-planner.*') ? 'active font-semibold' : '' }}"
        :class="{ 'active': open }" aria-haspopup="true" :aria-expanded="open">
        <span data-i18n="nav.estimator">Estimator</span>
        <svg class="w-3.5 h-3.5 transition-transform duration-200 opacity-70 group-hover:opacity-100"
          :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
      </button>
      <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
        class="nav-dropdown-menu absolute left-0 top-full mt-2 w-60 rounded-xl shadow-xl py-2 z-50 border backdrop-blur-md"
        style="background-color: var(--card-bg); border-color: var(--card-border);">
        <a href="{{ route('estimator.index') }}"
          class="flex items-center gap-3 px-4 py-2.5 text-xs transition-colors hover:bg-black/5 dark:hover:bg-white/5 {{ request()->routeIs('estimator.*') ? 'font-semibold' : '' }}"
          style="{{ request()->routeIs('estimator.*') ? 'color: var(--accent);' : 'color: var(--ink);' }}">
          <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0"
            style="background-color: rgba(181,91,72,0.12); color: var(--accent);">
            <i class="fas fa-calculator text-xs"></i>
          </div>
          <div>
            <div class="font-semibold text-xs leading-tight" data-i18n="nav.cost_estimator">Cost Estimator</div>
            <div class="text-[10px] opacity-70 mt-0.5" data-i18n="nav.cost_estimator_sub">Kalkulator Standar RAB</div>
          </div>
        </a>
        <a href="{{ route('ai-estimator.index') }}"
          class="flex items-center gap-3 px-4 py-2.5 text-xs transition-colors hover:bg-black/5 dark:hover:bg-white/5 {{ request()->routeIs('ai-estimator.*') ? 'font-semibold' : '' }}"
          style="{{ request()->routeIs('ai-estimator.*') ? 'color: var(--accent);' : 'color: var(--ink);' }}">
          <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0"
            style="background-color: rgba(181,91,72,0.12); color: var(--accent);">
            <i class="fas fa-magic text-xs"></i>
          </div>
          <div>
            <div class="font-semibold text-xs leading-tight" data-i18n="nav.ai_estimator">AI Smart Estimator</div>
            <div class="text-[10px] opacity-70 mt-0.5" data-i18n="nav.ai_estimator_sub">RAB Otomatis via AI</div>
          </div>
        </a>
        <a href="{{ route('ai-room-planner.index') }}"
          class="flex items-center gap-3 px-4 py-2.5 text-xs transition-colors hover:bg-black/5 dark:hover:bg-white/5 {{ request()->routeIs('ai-room-planner.*') ? 'font-semibold' : '' }}"
          style="{{ request()->routeIs('ai-room-planner.*') ? 'color: var(--accent);' : 'color: var(--ink);' }}">
          <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0"
            style="background-color: rgba(181,91,72,0.12); color: var(--accent);">
            <i class="fas fa-drafting-compass text-xs"></i>
          </div>
          <div>
            <div class="font-semibold text-xs leading-tight" data-i18n="nav.room_planner">AI Room Planner</div>
            <div class="text-[10px] opacity-70 mt-0.5" data-i18n="nav.room_planner_sub">Tata Ruang &amp; Konsep</div>
          </div>
        </a>
      </div>
    </div>

    <a class="whitespace-nowrap text-[13px] {{ request()->routeIs('contact') ? 'active' : '' }}"
      href="{{ route('contact') }}" data-i18n="nav.contact">Contact</a>
  </nav>

  <div class="header-actions flex items-center shrink-0 gap-2.5">
    {{-- Language Switcher (ID / EN) --}}
    <button class="lang-toggle-btn whitespace-nowrap shrink-0" id="langToggle" onclick="window.toggleLanguage && window.toggleLanguage()"
      type="button" role="switch" aria-checked="false" aria-label="Ganti Bahasa (ID / EN)"
      title="Ubah Bahasa (ID / EN)">
      <span class="lang-slider" aria-hidden="true"></span>
      <span class="lang-label lang-label-id">ID</span>
      <span class="lang-label lang-label-en">EN</span>
    </button>

    {{-- Dark / Light Mode Switcher (Matching Reference: Rounded Square Button with Moon/Sun Icon) --}}
    <button class="theme-toggle-btn" id="themeToggle" type="button" aria-label="Ganti mode gelap / terang"
      title="Ganti Mode Gelap / Terang">
      {{-- Moon Icon (shown in Light Mode to switch to Dark) --}}
      <svg class="theme-icon moon-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
      </svg>
      {{-- Sun Icon (shown in Dark Mode to switch to Light) --}}
      <svg class="theme-icon sun-icon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="5"></circle>
        <line x1="12" y1="1" x2="12" y2="3"></line>
        <line x1="12" y1="21" x2="12" y2="23"></line>
        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
        <line x1="1" y1="12" x2="3" y2="12"></line>
        <line x1="21" y1="12" x2="23" y2="12"></line>
        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
      </svg>
    </button>

    <a class="consult-button trigger-contact-modal whitespace-nowrap shrink-0" href="{{ route('consultation.create') }}">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path
          d="M20 2H4C2.9 2 2 2.9 2 4V22L6 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2ZM9 11H7V9H9V11ZM13 11H11V9H13V11ZM17 11H15V9H17V11Z" />
      </svg>
      <span data-i18n="nav.consult">Konsultasi</span>
    </a>

    <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
      <span></span><span></span>
    </button>
  </div>
</header>

{{-- Mobile Navigation Dropdown --}}
<div class="mobile-menu" aria-hidden="true">
  <div class="mobile-menu-top">
    <div class="mobile-theme-switch-wrap">
      <span class="mobile-theme-text" data-i18n="nav.mode_label">Mode Tampilan</span>
      <button class="theme-toggle-btn mobile-theme-toggle" type="button" aria-label="Ganti mode gelap / terang">
        <svg class="theme-icon moon-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
        <svg class="theme-icon sun-icon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="5"></circle>
          <line x1="12" y1="1" x2="12" y2="3"></line>
          <line x1="12" y1="21" x2="12" y2="23"></line>
          <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
          <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
          <line x1="1" y1="12" x2="3" y2="12"></line>
          <line x1="21" y1="12" x2="23" y2="12"></line>
          <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
          <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
        </svg>
      </button>
    </div>
    <div class="mobile-theme-switch-wrap" style="margin-top: 14px;">
      <span class="mobile-theme-text" data-i18n="nav.lang_label">Pilihan Bahasa</span>
      <button class="lang-toggle-btn mobile-lang-toggle" onclick="window.toggleLanguage && window.toggleLanguage()"
        type="button" role="switch" aria-checked="false" aria-label="Ganti Bahasa (ID / EN)"
        title="Ubah Bahasa (ID / EN)">
        <span class="lang-slider" aria-hidden="true"></span>
        <span class="lang-label lang-label-id">ID</span>
        <span class="lang-label lang-label-en">EN</span>
      </button>
    </div>
  </div>
  <nav aria-label="Mobile navigation">
    <a class="{{ request()->routeIs('home') ? 'active' : '' }}"
      href="{{ route('home') }}" data-i18n="nav.home">Home</a>
    <a class="{{ request()->routeIs('about') ? 'active' : '' }}"
      href="{{ route('about') }}" data-i18n="nav.about">About</a>
    <a class="{{ request()->routeIs('services.*') ? 'active' : '' }}"
      href="{{ route('services.index') }}" data-i18n="nav.services">Services</a>
    <a class="{{ request()->routeIs('portfolio.*') ? 'active' : '' }}"
      href="{{ route('portfolio.index') }}" data-i18n="nav.portfolio">Portfolio</a>
    <a class="{{ request()->routeIs('ai-portfolio.*') ? 'active' : '' }}" href="{{ route('ai-portfolio.index') }}" data-i18n="nav.ai_portfolio">Cari AI Portofolio</a>
    <div class="mobile-estimator-group py-1 my-1 border-y" style="border-color: rgba(255,255,255,0.08);">
      <div class="px-4 py-1 text-[10px] font-semibold tracking-wider uppercase" style="color: var(--accent);" data-i18n="nav.estimator_group">Kalkulator Estimasi</div>
      <a class="{{ request()->routeIs('estimator.*') ? 'active' : '' }} pl-6 flex items-center gap-2"
        href="{{ route('estimator.index') }}">
        <i class="fas fa-calculator text-xs opacity-75"></i> <span data-i18n="nav.cost_estimator">Cost Estimator</span>
      </a>
      <a class="{{ request()->routeIs('ai-estimator.*') ? 'active' : '' }} pl-6 flex items-center gap-2"
        href="{{ route('ai-estimator.index') }}">
        <i class="fas fa-magic text-xs opacity-75"></i> <span data-i18n="nav.ai_estimator">AI Smart Estimator</span>
      </a>
      <a class="{{ request()->routeIs('ai-room-planner.*') ? 'active' : '' }} pl-6 flex items-center gap-2"
        href="{{ route('ai-room-planner.index') }}">
        <i class="fas fa-drafting-compass text-xs opacity-75"></i> <span data-i18n="nav.room_planner">AI Room Planner</span>
      </a>
    </div>
    <a class="{{ request()->routeIs('contact') ? 'active' : '' }}"
      href="{{ route('contact') }}" data-i18n="nav.contact">Contact</a>
  </nav>
</div>

{{-- Subpage Header Spacer: Prevents content from clipping under fixed 80px navbar when not on homepage --}}
@if(!request()->routeIs('home'))
  <div class="site-header-spacer" style="height: 80px; width: 100%; flex-shrink: 0;" aria-hidden="true"></div>
@endif
