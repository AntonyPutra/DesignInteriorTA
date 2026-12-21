@extends('layouts.app')

@section('title', 'Contact')
@section('meta_description', 'Hubungi Pratama Design Studio. WhatsApp +6282213641995, email pratamadsb@gmail.com, Instagram @pratamaid.studio. Jakarta, Indonesia.')

@section('content')

@php
    $ctWa       = filled($companyProfile?->whatsapp) ? $companyProfile->whatsapp : '+62 822 1364 1995';
    $ctWaDigits = preg_replace('/[^0-9]/', '', $ctWa) ?: '6282213641995';
    if (str_starts_with($ctWaDigits, '0')) {
        $ctWaDigits = '62' . substr($ctWaDigits, 1);
    }
    $ctEmail    = filled($companyProfile?->email) ? $companyProfile->email : 'pratamadsb@gmail.com';
    $ctIgUrl    = filled($companyProfile?->instagram) ? $companyProfile->instagram : 'https://instagram.com/pratamaid.studio';
    $ctIgHandle = '@' . ltrim(parse_url($ctIgUrl, PHP_URL_PATH) ?: 'pratamaid.studio', '/');
    $ctAddress  = filled($companyProfile?->address) ? $companyProfile->address : "Puri Orchard Apartment\nOrange Grove Tower 21/09\nJakarta, Indonesia";
    $ctWebUrl   = filled($companyProfile?->website) ? $companyProfile->website : 'https://pratamadesign.com';
    $ctWebHost  = preg_replace('#^https?://#', '', rtrim($ctWebUrl, '/'));
@endphp

<x-subpage-hero
    title="Contact Us"
    title-key="contact.page_title"
    eyebrow="Hubungi Kami"
    eyebrow-key="contact.page_eyebrow"
    description="Ada pertanyaan atau ingin mendiskusikan proyek Anda? Kami siap membantu. Hubungi kami melalui saluran yang paling nyaman untuk Anda."
    desc-key="contact.page_desc"
    :breadcrumbs="['Contact' => '']"
    image-keyword="office"
/>

{{-- ============================================================ --}}
{{-- CONTACT INFO CARDS (MODERN MINIMALIST STUDIO LAYOUT)          --}}
{{-- ============================================================ --}}
<section class="py-16 lg:py-24" style="background-color: var(--paper); font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- 3 Primary Contact Channels --}}
        <div class="grid md:grid-cols-3 gap-6 mb-6">

            {{-- WhatsApp --}}
            <a href="https://wa.me/{{ $ctWaDigits }}?text=Halo%20{{ urlencode($companyProfile->brand_name ?? 'Pratama Design Studio') }}%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20desain%20interior."
               target="_blank" rel="noopener noreferrer"
               class="group flex flex-col justify-between p-7 rounded-2xl transition-all duration-300 hover:-translate-y-1 fade-up border"
               style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);"
               onmouseover="this.style.borderColor='var(--accent)'; this.style.boxShadow='0 14px 34px rgba(37, 34, 28, 0.08)';"
               onmouseout="this.style.borderColor='var(--card-border)'; this.style.boxShadow='var(--card-shadow)';">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center transition-colors duration-200"
                             style="background-color: rgba(181, 91, 72, 0.10); border: 1px solid rgba(181, 91, 72, 0.22); color: var(--accent);">
                            <i class="fab fa-whatsapp text-lg"></i>
                        </div>
                        <i class="fas fa-arrow-up-right-from-square text-xs transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                           style="color: var(--muted);"></i>
                    </div>
                    <div class="text-[11px] font-semibold tracking-[0.14em] uppercase mb-1.5" style="color: var(--muted);" data-i18n="contact.wa_label">
                        WhatsApp (Utama)
                    </div>
                    <div class="text-lg font-semibold tracking-tight mb-1.5" style="color: var(--text-heading); font-variant-numeric: tabular-nums;">
                        {{ $ctWa }}
                    </div>
                    <p class="text-xs leading-relaxed" style="color: var(--text-lead);" data-i18n="contact.wa_sub">
                        Respon cepat &middot; Setiap hari
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t flex items-center justify-between text-xs font-semibold" style="border-color: var(--line); color: var(--accent);">
                    <span data-i18n="contact.wa_btn">Chat Sekarang</span>
                    <i class="fas fa-arrow-right text-[11px] transition-transform duration-200 group-hover:translate-x-1"></i>
                </div>
            </a>

            {{-- Email --}}
            <a href="mailto:{{ $ctEmail }}"
               class="group flex flex-col justify-between p-7 rounded-2xl transition-all duration-300 hover:-translate-y-1 fade-up border"
               style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);"
               onmouseover="this.style.borderColor='var(--accent)'; this.style.boxShadow='0 14px 34px rgba(37, 34, 28, 0.08)';"
               onmouseout="this.style.borderColor='var(--card-border)'; this.style.boxShadow='var(--card-shadow)';">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center transition-colors duration-200"
                             style="background-color: rgba(181, 91, 72, 0.10); border: 1px solid rgba(181, 91, 72, 0.22); color: var(--accent);">
                            <i class="fas fa-envelope text-base"></i>
                        </div>
                        <i class="fas fa-arrow-up-right-from-square text-xs transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                           style="color: var(--muted);"></i>
                    </div>
                    <div class="text-[11px] font-semibold tracking-[0.14em] uppercase mb-1.5" style="color: var(--muted);">
                        Email
                    </div>
                    <div class="text-lg font-semibold tracking-tight mb-1.5 truncate" style="color: var(--text-heading);" title="{{ $ctEmail }}">
                        {{ $ctEmail }}
                    </div>
                    <p class="text-xs leading-relaxed" style="color: var(--text-lead);" data-i18n="contact.email_sub">
                        Respon dalam 1&times;24 jam
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t flex items-center justify-between text-xs font-semibold" style="border-color: var(--line); color: var(--accent);">
                    <span data-i18n="contact.email_btn">Kirim Email</span>
                    <i class="fas fa-arrow-right text-[11px] transition-transform duration-200 group-hover:translate-x-1"></i>
                </div>
            </a>

            {{-- Instagram --}}
            <a href="{{ $ctIgUrl }}" target="_blank" rel="noopener noreferrer"
               class="group flex flex-col justify-between p-7 rounded-2xl transition-all duration-300 hover:-translate-y-1 fade-up border"
               style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);"
               onmouseover="this.style.borderColor='var(--accent)'; this.style.boxShadow='0 14px 34px rgba(37, 34, 28, 0.08)';"
               onmouseout="this.style.borderColor='var(--card-border)'; this.style.boxShadow='var(--card-shadow)';">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center transition-colors duration-200"
                             style="background-color: rgba(181, 91, 72, 0.10); border: 1px solid rgba(181, 91, 72, 0.22); color: var(--accent);">
                            <i class="fab fa-instagram text-lg"></i>
                        </div>
                        <i class="fas fa-arrow-up-right-from-square text-xs transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                           style="color: var(--muted);"></i>
                    </div>
                    <div class="text-[11px] font-semibold tracking-[0.14em] uppercase mb-1.5" style="color: var(--muted);">
                        Instagram
                    </div>
                    <div class="text-lg font-semibold tracking-tight mb-1.5 truncate" style="color: var(--text-heading);">
                        {{ $ctIgHandle }}
                    </div>
                    <p class="text-xs leading-relaxed" style="color: var(--text-lead);" data-i18n="contact.ig_sub">
                        Lihat portofolio terbaru
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t flex items-center justify-between text-xs font-semibold" style="border-color: var(--line); color: var(--accent);">
                    <span data-i18n="contact.ig_btn">Follow Kami</span>
                    <i class="fas fa-arrow-right text-[11px] transition-transform duration-200 group-hover:translate-x-1"></i>
                </div>
            </a>
        </div>

        {{-- Additional Info (Office Address & Official Website + Hours) --}}
        <div class="grid md:grid-cols-2 gap-6 items-stretch">

            {{-- Address --}}
            <div class="flex flex-col justify-between p-7 rounded-2xl fade-up border h-full"
                 style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background-color: rgba(181, 91, 72, 0.10); border: 1px solid rgba(181, 91, 72, 0.22); color: var(--accent);">
                        <i class="fas fa-map-marker-alt text-base"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[11px] font-semibold tracking-[0.14em] uppercase mb-1" style="color: var(--muted);" data-i18n="contact.addr_title">
                            Alamat Kantor
                        </div>
                        <p class="text-sm font-medium leading-relaxed" style="color: var(--text-heading);">
                            {!! nl2br(e($ctAddress)) !!}
                        </p>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t flex items-center gap-2 text-xs" style="border-color: var(--line); color: var(--muted);">
                    <i class="fas fa-info-circle shrink-0" style="color: var(--accent);"></i>
                    <span data-i18n="contact.addr_note">Kunjungan sebaiknya dengan janji terlebih dahulu</span>
                </div>
            </div>

            {{-- Website & Hours --}}
            <div class="flex flex-col justify-between p-7 rounded-2xl fade-up border h-full"
                 style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background-color: rgba(181, 91, 72, 0.10); border: 1px solid rgba(181, 91, 72, 0.22); color: var(--accent);">
                        <i class="fas fa-globe text-base"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-[11px] font-semibold tracking-[0.14em] uppercase mb-1" style="color: var(--muted);" data-i18n="contact.web_title">
                            Website Resmi
                        </div>
                        <a href="{{ $ctWebUrl }}" target="_blank" rel="noopener noreferrer"
                           class="text-sm font-semibold transition-colors hover:underline inline-flex items-center gap-1.5"
                           style="color: var(--accent);">
                            <span>{{ $ctWebHost }}</span>
                            <i class="fas fa-external-link-alt text-[10px]"></i>
                        </a>
                        <p class="text-xs mt-1" style="color: var(--text-lead);" data-i18n="contact.web_desc">
                            Kunjungi website resmi kami untuk informasi terlengkap
                        </p>
                    </div>
                </div>

                {{-- Operational hours --}}
                <div class="mt-6 pt-4 border-t" style="border-color: var(--line);">
                    <div class="text-[10px] font-bold uppercase tracking-[0.14em] mb-2.5" style="color: var(--muted);" data-i18n="contact.hours_title">
                        Jam Operasional
                    </div>
                    <div class="space-y-1.5 text-xs" style="color: var(--text-lead); font-variant-numeric: tabular-nums;">
                        <div class="flex justify-between items-center">
                            <span data-i18n="contact.hours_mon_sat">Senin &mdash; Sabtu</span>
                            <span class="font-semibold" style="color: var(--text-heading);">08:30 &mdash; 17:30 WIB</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span data-i18n="contact.hours_sun">Minggu / Hari Libur</span>
                            <span class="font-medium" style="color: var(--muted);" data-i18n="contact.hours_sun_val">Hanya via WhatsApp</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- QUICK INQUIRY / CTA                                           --}}
{{-- ============================================================ --}}
<section class="py-16 lg:py-20" style="background-color: var(--brown-deep); color: #fbfaf7;">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 items-center">

            <div class="fade-up">
                <p class="text-xs font-semibold tracking-[0.18em] uppercase mb-3" style="color: var(--accent);" data-i18n="contact.cta_eyebrow">Mulai Proyek</p>
                <h2 class="font-display text-3xl lg:text-4xl font-semibold text-white mb-4"
                    style="font-family: var(--serif);" data-i18n="contact.cta_title">
                    Siap Berdiskusi tentang Proyek Anda?
                </h2>
                <p class="text-sm leading-relaxed mb-6" style="color: rgba(255,255,255,0.7);" data-i18n="contact.cta_desc">
                    Isi form konsultasi kami untuk mendapatkan respons lebih cepat. Tim kami akan menghubungi Anda dalam 1×24 jam untuk mendiskusikan kebutuhan desain Anda.
                </p>

                <div class="space-y-3">
                    @foreach([
                        ['fas fa-check', 'Konsultasi awal gratis, tanpa komitmen', 'contact.cta_b1'],
                        ['fas fa-check', 'Pre-layout concept gratis sebelum agreement', 'contact.cta_b2'],
                        ['fas fa-check', 'Tim berpengalaman multi-segmen', 'contact.cta_b3'],
                        ['fas fa-check', 'Transparansi anggaran & timeline', 'contact.cta_b4'],
                    ] as [$icon, $text, $bKey])
                    <div class="flex items-center gap-3">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0"
                             style="background-color: rgba(181,91,72,0.35);">
                            <i class="{{ $icon }} text-[0.5rem]" style="color: #f7a696;"></i>
                        </div>
                        <span class="text-sm" style="color: rgba(255,255,255,0.8);" data-i18n="{{ $bKey }}">{{ $text }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="fade-up rounded-2xl p-7 border" style="background-color: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.12); box-shadow: 0 8px 32px rgba(0,0,0,0.3);">
                <h3 class="font-semibold mb-5" style="font-family: var(--serif); font-size: 1.25rem; color: #f5f0e8;" data-i18n="contact.direct_title">Hubungi Kami Langsung</h3>

                <div class="space-y-3">
                    {{-- WhatsApp --}}
                    <a href="https://wa.me/{{ $ctWaDigits }}?text=Halo%20{{ urlencode($companyProfile->brand_name ?? 'Pratama Design Studio') }}%2C%20saya%20ingin%20konsultasi%20desain%20interior."
                       target="_blank" rel="noopener noreferrer"
                       class="flex items-center gap-4 p-4 rounded-xl transition-all duration-200 hover:-translate-y-0.5 group border"
                       style="background-color: rgba(37,211,102,0.12); border-color: rgba(37,211,102,0.3);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 shadow-sm"
                             style="background-color: #25D366;">
                            <i class="fab fa-whatsapp text-white text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-medium mb-0.5" style="color: #4ade80;">WhatsApp</div>
                            <div class="text-sm font-semibold truncate" style="color: #f5f0e8;">{{ $ctWa }}</div>
                        </div>
                        <i class="fas fa-arrow-right text-xs flex-shrink-0" style="color: #4ade80; transition: transform 0.2s;"></i>
                    </a>

                    {{-- Form Konsultasi --}}
                    <a href="{{ route('consultation.create') }}"
                       class="trigger-contact-modal flex items-center gap-4 p-4 rounded-xl transition-all duration-200 hover:-translate-y-0.5 group border"
                       style="background-color: rgba(181,91,72,0.15); border-color: rgba(181,91,72,0.35);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 shadow-sm"
                             style="background-color: var(--accent);">
                            <i class="fas fa-file-alt text-white"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-medium mb-0.5" style="color: #f7a696;" data-i18n="contact.form_label">Form Konsultasi</div>
                            <div class="text-sm font-semibold truncate" style="color: #f5f0e8;" data-i18n="contact.form_sub">Isi Form Detail Proyek</div>
                        </div>
                        <i class="fas fa-arrow-right text-xs flex-shrink-0 transition-transform duration-200 group-hover:translate-x-1" style="color: var(--accent);"></i>
                    </a>

                    {{-- Email --}}
                    <a href="mailto:{{ $ctEmail }}"
                       class="flex items-center gap-4 p-4 rounded-xl transition-all duration-200 hover:-translate-y-0.5 group border"
                       style="background-color: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 shadow-sm"
                             style="background-color: rgba(255,255,255,0.15);">
                            <i class="fas fa-envelope text-white text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-medium mb-0.5" style="color: rgba(255,255,255,0.5);">Email</div>
                            <div class="text-sm font-semibold truncate" style="color: #f5f0e8;">{{ $ctEmail }}</div>
                        </div>
                        <i class="fas fa-arrow-right text-xs flex-shrink-0" style="color: rgba(255,255,255,0.4); transition: transform 0.2s;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
