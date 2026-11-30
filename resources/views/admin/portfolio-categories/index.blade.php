@extends('layouts.admin')

@section('title', 'Kategori Portofolio')

@section('content')
<div class="admin-panel">

    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title">Daftar Kategori Portofolio</h2>
            <p class="admin-panel-subtitle">Klasifikasi proyek interior seperti Landed House, Apartemen, F&amp;B, dan Ruang Kerja.</p>
        </div>
        <div class="admin-actions-cell">
            <a href="{{ route('admin.portfolio.index') }}" class="admin-btn-secondary">
                <i class="fas fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Portofolio</span>
            </a>
            <a href="{{ route('admin.portfolio-categories.create') }}" class="admin-btn-primary">
                <i class="fas fa-plus text-[10px]"></i>
                <span>Tambah Kategori</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Slug Identitas</th>
                    <th>Deskripsi Ruang</th>
                    <th class="text-center w-32">Jumlah Proyek</th>
                    <th class="text-center w-28">Status</th>
                    <th class="text-right w-28">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>
                        <span class="admin-cell-title">{{ $category->name }}</span>
                    </td>
                    <td>
                        <span class="admin-slug">{{ $category->slug }}</span>
                    </td>
                    <td>
                        <p class="admin-cell-sub line-clamp-2 leading-relaxed max-w-xs">{{ $category->description ?? '-' }}</p>
                    </td>
                    <td class="text-center">
                        <span class="admin-badge admin-badge-accent">{{ $category->portfolios_count }} Proyek</span>
                    </td>
                    <td class="text-center">
                        @if($category->status === 'active')
                            <span class="admin-badge admin-badge-success">Aktif</span>
                        @else
                            <span class="admin-badge admin-badge-neutral">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <div class="admin-actions-cell justify-end">
                            <a href="{{ route('admin.portfolio-categories.edit', $category) }}" class="admin-action-btn admin-action-edit" title="Edit Kategori">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($category->portfolios_count == 0)
                            <form action="{{ route('admin.portfolio-categories.destroy', $category) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-action-btn admin-action-delete" title="Hapus Kategori">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                            @else
                            <button disabled class="admin-action-btn admin-action-disabled" title="Kategori masih memiliki portofolio aktif">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="admin-empty-state">
                            <i class="fas fa-tags text-3xl mb-3 opacity-30"></i>
                            <h3 class="text-sm font-semibold mb-1" style="color: var(--admin-heading);">Belum Ada Kategori Portofolio</h3>
                            <p class="text-xs" style="color: var(--admin-muted);">Tambahkan kategori pertama untuk mengorganisir karya portofolio Anda.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
    <div class="admin-panel-footer">
        {{ $categories->links() }}
    </div>
    @endif

</div>
@endsection
