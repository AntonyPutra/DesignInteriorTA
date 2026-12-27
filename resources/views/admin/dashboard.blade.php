@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">

    {{-- Welcome Hero Card --}}
    <div class="admin-hero-card relative p-6 sm:p-8 overflow-hidden">
        {{-- Subtle decorative watermark --}}
        <div class="pointer-events-none select-none font-display font-bold text-white"
             style="position: absolute; right: 28px; bottom: -28px; font-size: 160px; line-height: 1; opacity: 0.05;">
            P
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6 w-full">
            <div class="space-y-2.5 flex-1 min-w-0">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold tracking-wider uppercase"
                      style="background-color: rgba(181, 91, 72, 0.24); color: #e59e98; border: 1px solid rgba(181, 91, 72, 0.38);">
                    <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: #b55b48;"></span>
                    <span data-i18n="admin.welcome_badge">Studio Management</span>
                </span>
                <h2 class="font-display text-2xl sm:text-4xl font-bold text-white tracking-tight leading-tight">
                    <span data-i18n="admin.welcome_prefix">Selamat Datang,</span> {{ Auth::user()->name }}
                </h2>
                <p class="text-sm sm:text-base leading-relaxed max-w-3xl" style="color: #d0c8bc;" data-i18n="admin.welcome_desc">
                    Kelola portofolio karya, konfigurasi layanan interior, respon konsultasi klien masuk, dan testimoni publik dalam satu kendali terpadu.
                </p>
            </div>

            <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 shrink-0">
                <a href="{{ route('admin.portfolio.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 text-white text-xs font-semibold uppercase tracking-wider transition-all duration-200"
                   style="background: linear-gradient(135deg, #c2644f 0%, #b55b48 100%); border-radius: 12px; box-shadow: 0 8px 20px rgba(181, 91, 72, 0.35);">
                    <i class="fas fa-plus text-[10px]"></i>
                    <span data-i18n="admin.btn_new_project">Proyek Baru</span>
                </a>
                <a href="{{ route('admin.consultations.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 text-white text-xs font-semibold uppercase tracking-wider backdrop-blur-sm transition-all duration-200"
                   style="background-color: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.18); border-radius: 12px;">
                    <i class="fas fa-comment-dots text-[10px]"></i>
                    <span data-i18n="admin.btn_check_consult">Cek Konsultasi</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
        @foreach([
            ['Layanan', 'admin.nav_services', $stats['services'], 'fas fa-layer-group', '#b55b48', 'rgba(181, 91, 72, 0.12)', route('admin.services.index')],
            ['Tarif Estimator', 'admin.nav_estimator', $stats['estimator_services'] ?? 6, 'fas fa-calculator', '#b55b48', 'rgba(181, 91, 72, 0.12)', route('admin.estimator-pricing.index')],
            ['Portofolio', 'admin.nav_portfolio', $stats['portfolios'], 'fas fa-images', '#8a7965', 'rgba(138, 121, 101, 0.14)', route('admin.portfolio.index')],
            ['Konsultasi', 'admin.nav_consultations', $stats['consultations'], 'fas fa-comment-dots', '#3d8240', 'rgba(61, 130, 64, 0.12)', route('admin.consultations.index')],
            ['Testimoni', 'admin.nav_testimonials', $stats['testimonials'], 'fas fa-star', '#c28438', 'rgba(194, 132, 56, 0.14)', route('admin.testimonials.index')],
        ] as [$label, $i18nKey, $count, $icon, $iconColor, $bgColor, $link])
        <a href="{{ $link }}" class="admin-card admin-stat-card block rounded-2xl p-6 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider mb-1.5" style="color: var(--admin-muted);" data-i18n="{{ $i18nKey }}">{{ $label }}</p>
                    <h3 class="font-display text-4xl font-bold leading-none" style="color: var(--admin-heading);">{{ $count }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-200 group-hover:scale-110"
                     style="background-color: {{ $bgColor }}; border: 1px solid var(--admin-line);">
                    <i class="{{ $icon }} text-lg" style="color: {{ $iconColor }};"></i>
                </div>
            </div>
            <div class="mt-5 pt-3.5 flex items-center justify-between text-xs font-semibold transition-colors"
                 style="border-top: 1px solid var(--admin-line); color: var(--admin-muted);">
                <span><span data-i18n="admin.stat_manage">Kelola</span> <span data-i18n="{{ $i18nKey }}">{{ $label }}</span></span>
                <i class="fas fa-arrow-right text-[10px] transform group-hover:translate-x-1 transition-transform" style="color: var(--admin-accent);"></i>
            </div>
        </a>
        @endforeach
    </div>

    {{-- Recent Consultations --}}
    <div class="admin-panel">
        <div class="admin-panel-header">
            <div>
                <h3 class="admin-panel-title" data-i18n="admin.recent_title">Konsultasi Terbaru Masuk</h3>
                <p class="admin-panel-subtitle" data-i18n="admin.recent_desc">Permintaan rancangan interior yang dikirimkan calon klien melalui website.</p>
            </div>
            <a href="{{ route('admin.consultations.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider transition-colors"
               style="color: var(--admin-accent);">
                <span data-i18n="admin.recent_all">Lihat Semua Konsultasi</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th data-i18n="admin.col_date">Tanggal Masuk</th>
                        <th data-i18n="admin.col_client">Nama Klien</th>
                        <th data-i18n="admin.col_type">Tipe Proyek &amp; Ruangan</th>
                        <th class="text-center" data-i18n="admin.col_status">Status</th>
                        <th class="text-right" data-i18n="admin.col_action">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentConsultations as $consultation)
                    <tr class="{{ $consultation->status === 'pending' ? 'is-highlight' : '' }}">
                        <td>
                            <div class="admin-cell-title text-xs">{{ $consultation->created_at->format('d M Y') }}</div>
                            <div class="text-[10px] mt-0.5" style="color: var(--admin-muted);">{{ $consultation->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td>
                            <div class="admin-cell-title">{{ $consultation->name }}</div>
                            <div class="text-xs flex items-center gap-1 mt-0.5 font-medium" style="color: #3d8240;">
                                <i class="fab fa-whatsapp text-xs"></i>
                                <span>{{ $consultation->whatsapp }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="admin-cell-title text-xs">{{ $consultation->project_type }}</div>
                            <div class="admin-cell-sub">{{ $consultation->room_type }}</div>
                        </td>
                        <td class="text-center">
                            @if($consultation->status === 'pending')
                                <span class="admin-badge admin-badge-accent">
                                    <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: var(--admin-accent);"></span> Baru
                                </span>
                            @elseif($consultation->status === 'contacted')
                                <span class="admin-badge admin-badge-warning">Dihubungi</span>
                            @elseif($consultation->status === 'scheduled')
                                <span class="admin-badge admin-badge-purple">Meeting / Survey</span>
                            @elseif($consultation->status === 'finished')
                                <span class="admin-badge admin-badge-success">Deal</span>
                            @elseif($consultation->status === 'cancelled')
                                <span class="admin-badge admin-badge-neutral">Batal</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="admin-actions-cell justify-end">
                                <a href="{{ route('admin.consultations.show', $consultation) }}"
                                   class="admin-action-btn admin-action-edit"
                                   title="Lihat Detail Konsultasi">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="admin-empty-state">
                                <i class="fas fa-inbox text-3xl mb-2 opacity-30"></i>
                                <p class="text-sm font-medium" style="color: var(--admin-muted);" data-i18n="admin.empty_consult">Belum ada data konsultasi masuk saat ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
