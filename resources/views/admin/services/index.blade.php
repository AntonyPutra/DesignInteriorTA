@extends('layouts.admin')

@section('title', 'Kelola Layanan')

@section('content')
<div class="admin-panel">

    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title" data-i18n="admin.nav_services">Daftar Layanan Desain</h2>
            <p class="admin-panel-subtitle">Kelola paket dan spesialisasi layanan interior yang dipublikasikan ke klien.</p>
        </div>
        <div class="admin-actions-cell">
            <a href="{{ route('admin.services.create') }}" class="admin-btn-primary">
                <i class="fas fa-plus text-[10px]"></i>
                <span data-i18n="admin.btn_add_service">Tambah Layanan</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th class="text-center w-16">Ikon</th>
                    <th>Nama Layanan</th>
                    <th>Deskripsi Singkat</th>
                    <th class="text-center w-28">Status</th>
                    <th class="text-right w-28">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td class="text-center">
                        <div class="admin-icon-box mx-auto">
                            @php
                                $iconMap = [
                                    'chat-bubble-left-right' => 'fas fa-comments',
                                    'calendar-days'          => 'fas fa-calendar-days',
                                    'calculator'             => 'fas fa-calculator',
                                    'computer-desktop'       => 'fas fa-display',
                                    'wrench-screwdriver'     => 'fas fa-screwdriver-wrench',
                                    'home-modern'            => 'fas fa-house-chimney',
                                    'default'                => 'fas fa-layer-group',
                                ];
                                $faIcon = $iconMap[$service->icon] ?? $iconMap['default'];
                            @endphp
                            <i class="{{ $faIcon }} text-base"></i>
                        </div>
                    </td>
                    <td>
                        <span class="admin-cell-title">{{ $service->name }}</span>
                        <span class="admin-slug">{{ $service->slug }}</span>
                    </td>
                    <td>
                        <p class="admin-cell-sub line-clamp-2 leading-relaxed max-w-xs" title="{{ $service->description }}">
                            {{ Str::limit($service->description, 110) }}
                        </p>
                    </td>
                    <td class="text-center">
                        @if($service->status === 'active')
                            <span class="admin-badge admin-badge-success">Aktif</span>
                        @else
                            <span class="admin-badge admin-badge-neutral">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <div class="admin-actions-cell justify-end">
                            <a href="{{ route('admin.services.edit', $service) }}" class="admin-action-btn admin-action-edit" title="Edit Layanan">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-action-btn admin-action-delete" title="Hapus Layanan">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="admin-empty-state">
                            <i class="fas fa-layer-group text-3xl mb-3 opacity-30"></i>
                            <h3 class="text-sm font-semibold mb-1" style="color: var(--admin-heading);">Belum Ada Layanan</h3>
                            <p class="text-xs mb-4" style="color: var(--admin-muted);">Tambahkan layanan interior perdana untuk ditampilkan pada portofolio dan beranda.</p>
                            <a href="{{ route('admin.services.create') }}" class="admin-btn-primary text-xs">
                                <i class="fas fa-plus"></i> Tambah Layanan Baru
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
