@extends('layouts.admin')

@section('title', 'Kelola Testimoni')

@section('content')
<div class="admin-panel">

    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title" data-i18n="admin.nav_testimonials">Daftar Testimoni &amp; Ulasan Klien</h2>
            <p class="admin-panel-subtitle">Ulasan kepuasan hasil rancangan interior yang tampil di beranda utama website.</p>
        </div>
        <div class="admin-actions-cell">
            <a href="{{ route('admin.testimonials.create') }}" class="admin-btn-primary">
                <i class="fas fa-plus text-[10px]"></i>
                <span>Tambah Testimoni</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Klien &amp; Proyek</th>
                    <th class="w-32">Rating Bintang</th>
                    <th>Kutipan Ulasan</th>
                    <th class="text-center w-28">Status</th>
                    <th class="text-right w-28">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $testimonial)
                <tr class="{{ $testimonial->status !== 'active' ? 'opacity-60' : '' }}">
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="admin-avatar-box">
                                {{ strtoupper(substr($testimonial->client_name, 0, 1)) }}
                            </div>
                            <div>
                                <span class="admin-cell-title">{{ $testimonial->client_name }}</span>
                                <span class="admin-cell-sub">{{ $testimonial->project_name ?? '-' }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="flex text-xs gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star" style="color: {{ $i <= $testimonial->rating ? '#c28438' : 'var(--admin-line)' }};"></i>
                            @endfor
                        </div>
                    </td>
                    <td>
                        <p class="admin-cell-sub italic line-clamp-2 leading-relaxed max-w-md" title="{{ $testimonial->message }}">
                            "{{ Str::limit($testimonial->message, 90) }}"
                        </p>
                    </td>
                    <td class="text-center">
                        @if($testimonial->status === 'active')
                            <span class="admin-badge admin-badge-success">Tampil</span>
                        @else
                            <span class="admin-badge admin-badge-neutral">Sembunyi</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <div class="admin-actions-cell justify-end">
                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="admin-action-btn admin-action-edit" title="Edit Testimoni">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus testimoni ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-action-btn admin-action-delete" title="Hapus Testimoni">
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
                            <i class="fas fa-star text-3xl mb-3 opacity-30"></i>
                            <h3 class="text-sm font-semibold mb-1" style="color: var(--admin-heading);">Belum Ada Testimoni</h3>
                            <p class="text-xs mb-4" style="color: var(--admin-muted);">Tambahkan testimoni kepuasan klien untuk dipajang pada halaman depan.</p>
                            <a href="{{ route('admin.testimonials.create') }}" class="admin-btn-primary text-xs">
                                <i class="fas fa-plus"></i> Tambah Testimoni Baru
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($testimonials->hasPages())
    <div class="admin-panel-footer">
        {{ $testimonials->links() }}
    </div>
    @endif

</div>
@endsection
