@extends('layouts.admin')

@section('title', 'Tambah Portofolio')

@section('content')
<div class="space-y-6 max-w-5xl">

    {{-- Top Header Bar --}}
    <div class="admin-back-header">
        <a href="{{ route('admin.portfolio.index') }}"
           class="admin-action-btn admin-action-gallery shrink-0"
           style="width: 40px; height: 40px; border-radius: 12px;"
           title="Kembali ke Daftar Portofolio">
            <i class="fas fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h2 class="font-display text-2xl font-bold leading-tight" style="color: var(--admin-heading);">Tambah Proyek Baru</h2>
            <p class="text-xs mt-0.5" style="color: var(--admin-muted);">Dokumentasikan hasil karya arsitektur dan interior baru ke dalam portofolio studio.</p>
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-header" style="padding: 16px 24px;">
            <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                      style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                    <i class="fas fa-plus"></i>
                </span>
                <span>Formulir Proyek Portofolio Baru</span>
            </h3>
        </div>

        <form action="{{ route('admin.portfolio.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6 mb-8">

                {{-- Bagian Kiri: Informasi Dasar --}}
                <div class="space-y-5">
                    <h3 class="admin-form-section-title">Informasi Dasar Proyek</h3>

                    {{-- Title --}}
                    <div>
                        <label for="title" class="admin-label">
                            Judul Proyek <span style="color: var(--admin-accent);">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Modern Japandi Residence"
                               class="admin-input @error('title') border-[#b55b48] @enderror">
                        @error('title') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                    </div>

                    {{-- Category --}}
                    <div>
                        <label for="portfolio_category_id" class="admin-label">
                            Kategori Ruang / Bangunan <span style="color: var(--admin-accent);">*</span>
                        </label>
                        <select id="portfolio_category_id" name="portfolio_category_id" required
                                class="admin-input @error('portfolio_category_id') border-[#b55b48] @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('portfolio_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('portfolio_category_id') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status" class="admin-label">
                            Status Publikasi <span style="color: var(--admin-accent);">*</span>
                        </label>
                        <select id="status" name="status" required
                                class="admin-input @error('status') border-[#b55b48] @enderror">
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published (Tampil di Website)</option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Simpan Sementara)</option>
                        </select>
                        @error('status') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                    </div>

                    {{-- Project Type & Room Type --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="project_type" class="admin-label">
                                Jenis Proyek
                            </label>
                            <input type="text" id="project_type" name="project_type" value="{{ old('project_type') }}" placeholder="Residential / Commercial"
                                   class="admin-input">
                        </div>
                        <div>
                            <label for="room_type" class="admin-label">
                                Ruangan Utama
                            </label>
                            <input type="text" id="room_type" name="room_type" value="{{ old('room_type') }}" placeholder="Living Room / Kitchen"
                                   class="admin-input">
                        </div>
                    </div>

                    {{-- Design Style --}}
                    <div>
                        <label for="design_style" class="admin-label">
                            Konsep &amp; Gaya Desain
                        </label>
                        <input type="text" id="design_style" name="design_style" value="{{ old('design_style') }}" placeholder="Contoh: Warm Minimalist, Japandi, Industrial Classic"
                               class="admin-input">
                    </div>
                </div>

                {{-- Bagian Kanan: Detail & Gambar --}}
                <div class="space-y-5">
                    <h3 class="admin-form-section-title">Spesifikasi &amp; Visual</h3>

                    {{-- Location, Year, Client --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="location" class="admin-label">
                                Lokasi Kota
                            </label>
                            <input type="text" id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Jakarta / Tangerang"
                                   class="admin-input">
                        </div>
                        <div>
                            <label for="year" class="admin-label">
                                Tahun Selesai
                            </label>
                            <input type="text" id="year" name="year" value="{{ old('year', date('Y')) }}"
                                   class="admin-input">
                        </div>

                        <div class="col-span-2">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                <label for="client_name" class="admin-label mb-0">
                                    Klien / Pemilik <span class="font-normal normal-case" style="color: var(--admin-muted);">(Opsional / Privasi NDA)</span>
                                </label>
                                <label for="hide_client_name" class="inline-flex items-center gap-2 cursor-pointer select-none">
                                    <input type="checkbox" id="hide_client_name" name="hide_client_name" value="1"
                                           {{ old('hide_client_name') ? 'checked' : '' }}
                                           onchange="var b = document.getElementById('client_privacy_badge'); b.textContent = this.checked ? 'Sensor Aktif (***)' : 'Tampil Normal'; b.className = this.checked ? 'admin-badge admin-badge-warning' : 'admin-badge admin-badge-neutral';"
                                           class="sr-only peer">
                                    <div class="relative w-9 h-5 rounded-full transition-colors peer-checked:bg-[#b55b48] bg-[#cfc9be] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-4"></div>
                                    <span id="client_privacy_badge" class="admin-badge {{ old('hide_client_name') ? 'admin-badge-warning' : 'admin-badge-neutral' }}">
                                        {{ old('hide_client_name') ? 'Sensor Aktif (***)' : 'Tampil Normal' }}
                                    </span>
                                </label>
                            </div>
                            <input type="text" id="client_name" name="client_name" value="{{ old('client_name') }}" placeholder="Nama Pribadi atau Korporasi (kosongkan untuk sembunyikan)"
                                   class="admin-input">
                            <p class="mt-1.5 text-[11px]" style="color: var(--admin-muted);">
                                Kosongkan kolom untuk menyembunyikan baris Klien di publik, atau aktifkan toggle sensor untuk menampilkan <strong>***</strong> (NDA).
                            </p>
                        </div>
                    </div>

                    {{-- Main Image --}}
                    <div>
                        <label class="admin-label">
                            Foto Utama Portofolio <span style="color: var(--admin-accent);">*</span>
                        </label>
                        <div class="mt-1 flex justify-center px-6 pt-6 pb-6 rounded-2xl transition-colors relative overflow-hidden min-h-[180px]"
                             style="border: 2px dashed var(--admin-line); background-color: var(--admin-paper-2);"
                             id="image-dropzone">
                            <div class="space-y-2 text-center my-auto" id="upload-content">
                                <i class="fas fa-image mx-auto text-3xl opacity-40 block" style="color: var(--admin-muted);"></i>
                                <div class="flex text-xs justify-center items-center gap-2" style="color: var(--admin-text);">
                                    <label for="main_image" class="admin-btn-secondary cursor-pointer" style="padding: 6px 12px;">
                                        <span>Pilih Berkas Foto</span>
                                        <input id="main_image" name="main_image" type="file" class="sr-only" accept="image/*" required onchange="previewImage(this)">
                                    </label>
                                    <span style="color: var(--admin-muted);">atau tarik ke sini</span>
                                </div>
                                <p class="text-[11px]" style="color: var(--admin-muted);">JPG, PNG, WebP maks 4MB (Rekomendasi rasio 4:3 / 16:9)</p>
                            </div>
                            <div id="image-preview" class="hidden absolute inset-0 rounded-2xl overflow-hidden" style="background-color: var(--admin-paper);">
                                <img src="" alt="Preview" class="w-full h-full object-cover">
                                <button type="button" onclick="removeImage()"
                                        class="absolute top-3 right-3 w-8 h-8 rounded-full text-white flex items-center justify-center shadow-md transition-opacity hover:opacity-90"
                                        style="background-color: #b55b48;">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </div>
                        </div>
                        @error('main_image') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Deskripsi Penuh --}}
                <div class="md:col-span-2">
                    <label for="description" class="admin-label">
                        Narasi &amp; Deskripsi Lengkap Proyek
                    </label>
                    <textarea id="description" name="description" rows="5" placeholder="Ceritakan konsep arsitektural, material yang dipilih, dan tantangan desain yang berhasil diselesaikan..."
                              class="admin-textarea @error('description') border-[#b55b48] @enderror">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6" style="border-top: 1px solid var(--admin-line);">
                <a href="{{ route('admin.portfolio.index') }}" class="admin-btn-secondary">
                    Batal
                </a>
                <button type="submit" class="admin-btn-primary">
                    <i class="fas fa-save text-[11px]"></i>
                    <span>Simpan Proyek</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('upload-content').classList.add('hidden');
                document.getElementById('image-preview').classList.remove('hidden');
                document.querySelector('#image-preview img').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeImage() {
        document.getElementById('main_image').value = '';
        document.getElementById('image-preview').classList.add('hidden');
        document.getElementById('upload-content').classList.remove('hidden');
        document.querySelector('#image-preview img').src = '';
    }
</script>
@endpush
