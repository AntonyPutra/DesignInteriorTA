@extends('layouts.admin')

@section('title', 'Kelola Portofolio')

@section('content')
<div class="admin-panel">

    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title" data-i18n="admin.nav_portfolio">Daftar Portofolio Proyek</h2>
            <p class="admin-panel-subtitle">Kelola karya arsitektur dan interior yang dipamerkan di website.</p>
        </div>
        <div class="admin-actions-cell">
            <a href="{{ route('admin.portfolio-categories.index') }}" class="admin-btn-secondary">
                <i class="fas fa-tags text-[10px]"></i>
                <span>Kelola Kategori</span>
            </a>
            <a href="{{ route('admin.portfolio.create') }}" class="admin-btn-primary">
                <i class="fas fa-plus text-[10px]"></i>
                <span>Tambah Proyek</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th class="text-center w-24">Gambar</th>
                    <th>Judul Proyek</th>
                    <th>Kategori &amp; Tipe</th>
                    <th>Lokasi &amp; Tahun</th>
                    <th class="text-right w-36">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($portfolios as $portfolio)
                <tr>
                    <td class="text-center">
                        <div class="admin-thumb mx-auto">
                            <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                    </td>
                    <td>
                        <span class="admin-cell-title">{{ Str::limit($portfolio->title, 40) }}</span>
                        <span class="admin-slug">{{ $portfolio->slug }}</span>
                    </td>
                    <td>
                        <span class="admin-badge admin-badge-accent mb-1">{{ $portfolio->category->name ?? '-' }}</span>
                        <div class="admin-cell-sub mt-1">{{ $portfolio->project_type }}</div>
                    </td>
                    <td>
                        <div class="admin-cell-title flex items-center gap-1.5 text-xs">
                            <i class="fas fa-map-marker-alt text-[10px]" style="color: var(--admin-accent);"></i>
                            {{ $portfolio->location ?? '-' }}
                        </div>
                        <div class="admin-cell-sub flex items-center gap-1.5 mt-0.5">
                            <i class="fas fa-calendar text-[10px]"></i>
                            {{ $portfolio->year ?? '-' }}
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="admin-actions-cell justify-end">
                            <a href="{{ route('admin.portfolio.gallery', $portfolio) }}" class="admin-action-btn admin-action-gallery" title="Kelola Galeri Foto">
                                <i class="fas fa-images"></i>
                            </a>
                            <a href="{{ route('admin.portfolio.edit', $portfolio) }}" class="admin-action-btn admin-action-edit" title="Edit Proyek">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.portfolio.destroy', $portfolio) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus portofolio ini beserta gambarnya?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-action-btn admin-action-delete" title="Hapus Proyek">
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
                            <i class="fas fa-images text-3xl mb-3 opacity-30"></i>
                            <h3 class="text-sm font-semibold mb-1" style="color: var(--admin-heading);">Belum Ada Proyek</h3>
                            <p class="text-xs mb-4" style="color: var(--admin-muted);">Tambahkan proyek pertama Anda untuk dipamerkan ke galeri portofolio website.</p>
                            <a href="{{ route('admin.portfolio.create') }}" class="admin-btn-primary text-xs">
                                <i class="fas fa-plus"></i> Tambah Proyek Baru
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($portfolios->hasPages())
    <div class="admin-panel-footer">
        {{ $portfolios->links() }}
    </div>
    @endif

</div>
@endsection
