@extends('layouts.admin')

@section('title', 'Galeri Portofolio: ' . $portfolio->title)

@section('content')
<div class="space-y-6">

    {{-- Top Header Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="admin-back-header">
            <a href="{{ route('admin.portfolio.index') }}"
               class="admin-action-btn admin-action-gallery shrink-0"
               style="width: 40px; height: 40px; border-radius: 12px;"
               title="Kembali ke Daftar Portofolio">
                <i class="fas fa-arrow-left text-xs"></i>
            </a>
            <div>
                <h2 class="font-display text-2xl font-bold leading-tight" style="color: var(--admin-heading);">Galeri Proyek: {{ $portfolio->title }}</h2>
                <p class="text-xs mt-0.5" style="color: var(--admin-muted);">Kelola kumpulan foto dokumentasi ruangan, detail material, dan sudut estetika proyek ini.</p>
            </div>
        </div>

        <a href="{{ route('admin.portfolio.edit', $portfolio) }}" class="admin-btn-secondary self-start sm:self-auto">
            <i class="fas fa-edit text-[10px]"></i>
            <span>Edit Info Proyek</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Kolom Kiri: Form Tambah Gambar --}}
        <div class="lg:col-span-1">
            <div class="admin-panel">
                <div class="admin-panel-header" style="padding: 16px 24px;">
                    <div>
                        <h3 class="admin-panel-title text-lg">Unggah Foto Baru</h3>
                        <p class="admin-panel-subtitle">Tambahkan satu atau beberapa foto galeri sekaligus.</p>
                    </div>
                </div>

                <form action="{{ route('admin.portfolio.gallery.store', $portfolio) }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf

                    {{-- Multiple File Upload --}}
                    <div class="mb-5">
                        <label class="admin-label">
                            Pilih Berkas Foto <span style="color: var(--admin-accent);">*</span>
                        </label>
                        <input type="file" name="images[]" id="images" multiple accept="image/*" required
                               class="admin-input block w-full text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#b55b48]/15 file:text-[#b55b48] hover:file:bg-[#b55b48]/25 transition-colors @error('images.*') border-[#b55b48] @enderror">
                        <p class="mt-1.5 text-[11px]" style="color: var(--admin-muted);">Dapat memilih beberapa file foto sekaligus. Maks 4MB per foto.</p>
                        @error('images.*')
                            <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">Beberapa berkas gagal diunggah.</p>
                        @enderror
                    </div>

                    {{-- Caption --}}
                    <div class="mb-6">
                        <label for="caption" class="admin-label">
                            Keterangan Foto / Sudut Ruang (Opsional)
                        </label>
                        <input type="text" id="caption" name="caption" value="{{ old('caption') }}" placeholder="Contoh: Detail Lemari Built-in Kayu Jati"
                               class="admin-input">
                        <p class="mt-1.5 text-[11px]" style="color: var(--admin-muted);">Keterangan ini akan disematkan ke seluruh foto yang diunggah bersamaan.</p>
                    </div>

                    <button type="submit" class="admin-btn-primary w-full justify-center">
                        <i class="fas fa-upload text-[11px]"></i>
                        <span>Unggah ke Galeri</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Kolom Kanan: Daftar Galeri --}}
        <div class="lg:col-span-2">
            <div class="admin-panel">
                <div class="admin-panel-header" style="padding: 16px 24px;">
                    <h3 class="admin-panel-title text-lg">Foto Tersimpan</h3>
                    <span class="admin-badge admin-badge-accent">
                        {{ $portfolio->images->count() }} Foto
                    </span>
                </div>

                <div class="p-6">
                    @if($portfolio->images->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                            @foreach($portfolio->images as $img)
                            <div class="group relative rounded-2xl overflow-hidden aspect-square"
                                 style="border: 1px solid var(--admin-line); background-color: var(--admin-paper-2);">
                                <img src="{{ $img->image_url }}" alt="{{ $img->caption }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">

                                {{-- Overlay & Actions --}}
                                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-between p-2.5 backdrop-blur-[2px]"
                                     style="background-color: rgba(30, 24, 18, 0.72);">
                                    <div class="flex justify-end">
                                        <form action="{{ route('admin.portfolio.gallery.destroy', [$portfolio, $img->id]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-7 h-7 rounded-lg text-white flex items-center justify-center shadow-sm transition-all hover:opacity-90"
                                                    style="background-color: #b55b48;"
                                                    title="Hapus Foto">
                                                <i class="fas fa-trash-alt text-[10px]"></i>
                                            </button>
                                        </form>
                                    </div>
                                    @if($img->caption)
                                    <div class="rounded-lg p-1.5 backdrop-blur-sm" style="background-color: rgba(0,0,0,0.6);">
                                        <p class="text-[10px] text-white text-center leading-tight line-clamp-2" title="{{ $img->caption }}">
                                            {{ $img->caption }}
                                        </p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="admin-empty-state">
                            <i class="fas fa-images text-3xl mb-3 opacity-30"></i>
                            <h3 class="text-sm font-semibold mb-1" style="color: var(--admin-heading);">Belum Ada Foto di Galeri</h3>
                            <p class="text-xs" style="color: var(--admin-muted);">Gunakan formulir di sebelah kiri untuk mengunggah foto-foto dokumentasi proyek ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
