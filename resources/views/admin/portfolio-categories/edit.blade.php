@extends('layouts.admin')

@section('title', 'Edit Kategori Portofolio')

@section('content')
<div class="space-y-6 max-w-2xl">

    {{-- Top Header Bar --}}
    <div class="admin-back-header">
        <a href="{{ route('admin.portfolio-categories.index') }}"
           class="admin-action-btn admin-action-gallery shrink-0"
           style="width: 40px; height: 40px; border-radius: 12px;"
           title="Kembali ke Daftar Kategori">
            <i class="fas fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h2 class="font-display text-2xl font-bold leading-tight" style="color: var(--admin-heading);">Edit Kategori: {{ $portfolioCategory->name }}</h2>
            <p class="text-xs mt-0.5" style="color: var(--admin-muted);">Perbarui nama kategori, deskripsi, atau status ketersediaan.</p>
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-header" style="padding: 16px 24px;">
            <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                      style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                    <i class="fas fa-tags"></i>
                </span>
                <span>Detail Kategori Portofolio</span>
            </h3>
        </div>

        <form action="{{ route('admin.portfolio-categories.update', $portfolioCategory) }}" method="POST" class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                {{-- Name --}}
                <div>
                    <label for="name" class="admin-label">
                        Nama Kategori <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $portfolioCategory->name) }}" required
                           class="admin-input @error('name') border-[#b55b48] @enderror">
                    @error('name')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-[11px]" style="color: var(--admin-muted);">
                        Slug saat ini: <span class="admin-slug">{{ $portfolioCategory->slug }}</span>
                    </p>
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="admin-label">
                        Deskripsi Kategori (Opsional)
                    </label>
                    <textarea id="description" name="description" rows="3"
                              class="admin-textarea @error('description') border-[#b55b48] @enderror">{{ old('description', $portfolioCategory->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="admin-label">
                        Status <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="admin-input @error('status') border-[#b55b48] @enderror">
                        <option value="active" {{ old('status', $portfolioCategory->status) === 'active' ? 'selected' : '' }}>Aktif (Dapat dipilih pada portofolio)</option>
                        <option value="inactive" {{ old('status', $portfolioCategory->status) === 'inactive' ? 'selected' : '' }}>Nonaktif (Sembunyikan)</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 pt-6 flex items-center justify-end gap-3" style="border-top: 1px solid var(--admin-line);">
                <a href="{{ route('admin.portfolio-categories.index') }}" class="admin-btn-secondary">
                    Batal
                </a>
                <button type="submit" class="admin-btn-primary">
                    <i class="fas fa-save text-[11px]"></i>
                    <span>Perbarui Kategori</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
