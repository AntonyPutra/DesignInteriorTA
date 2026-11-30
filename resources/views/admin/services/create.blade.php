@extends('layouts.admin')

@section('title', 'Tambah Layanan Baru')

@section('content')
<div class="space-y-6 max-w-4xl">

    {{-- Top Header Bar --}}
    <div class="admin-back-header">
        <a href="{{ route('admin.services.index') }}"
           class="admin-action-btn admin-action-gallery shrink-0"
           style="width: 40px; height: 40px; border-radius: 12px;"
           title="Kembali ke Daftar Layanan">
            <i class="fas fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h2 class="font-display text-2xl font-bold leading-tight" style="color: var(--admin-heading);">Tambah Layanan Baru</h2>
            <p class="text-xs mt-0.5" style="color: var(--admin-muted);">Buat spesialisasi layanan baru untuk ditampilkan di beranda dan halaman layanan publik.</p>
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-header" style="padding: 16px 24px;">
            <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                      style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                    <i class="fas fa-layer-group"></i>
                </span>
                <span>Formulir Layanan Baru</span>
            </h3>
        </div>

        <form action="{{ route('admin.services.store') }}" method="POST" class="p-6 sm:p-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                {{-- Name --}}
                <div class="md:col-span-2">
                    <label for="name" class="admin-label">
                        Nama Layanan <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Interior Design & 3D Render"
                           class="admin-input @error('name') border-[#b55b48] @enderror">
                    @error('name')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[11px]" style="color: var(--admin-muted);">Slug tautan URL akan dibuat secara otomatis dari nama layanan.</p>
                </div>

                {{-- Icon --}}
                <div>
                    <label for="icon" class="admin-label">
                        Ikon Representasi <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <select id="icon" name="icon" required
                            class="admin-input @error('icon') border-[#b55b48] @enderror">
                        <option value="">-- Pilih Ikon Layanan --</option>
                        @foreach([
                            'chat-bubble-left-right' => 'Konsultasi / Diskusi (Chat)',
                            'calendar-days'          => 'Perencanaan & Jadwal (Calendar)',
                            'calculator'             => 'Estimasi Biaya & RAB (Calculator)',
                            'computer-desktop'       => '3D Visualisasi Render (Desktop)',
                            'wrench-screwdriver'     => 'Produksi & Workshop (Tools)',
                            'home-modern'            => 'Fit Out & Renovasi (House)',
                        ] as $val => $label)
                            <option value="{{ $val }}" {{ old('icon') == $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('icon')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="admin-label">
                        Status Publikasi <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="admin-input @error('status') border-[#b55b48] @enderror">
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Aktif (Tampil di Website)</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif (Sembunyikan)</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[11px]" style="color: var(--admin-muted);">Layanan nonaktif tidak akan muncul di navigasi publik.</p>
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">
                    <label for="description" class="admin-label">
                        Deskripsi Ringkas Layanan <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <textarea id="description" name="description" rows="4" required placeholder="Jelaskan ruang lingkup dan nilai tambah dari layanan ini..."
                              class="admin-textarea @error('description') border-[#b55b48] @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6" style="border-top: 1px solid var(--admin-line);">
                <a href="{{ route('admin.services.index') }}" class="admin-btn-secondary">
                    Batal
                </a>
                <button type="submit" class="admin-btn-primary">
                    <i class="fas fa-save text-[11px]"></i>
                    <span>Simpan Layanan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
