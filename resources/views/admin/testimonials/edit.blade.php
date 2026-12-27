@extends('layouts.admin')

@section('title', 'Edit Testimoni')

@section('content')
<div class="space-y-6 max-w-3xl">

    {{-- Top Header Bar --}}
    <div class="admin-back-header">
        <a href="{{ route('admin.testimonials.index') }}"
           class="admin-action-btn admin-action-gallery shrink-0"
           style="width: 40px; height: 40px; border-radius: 12px;"
           title="Kembali ke Daftar Testimoni">
            <i class="fas fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h2 class="font-display text-2xl font-bold leading-tight" style="color: var(--admin-heading);">Edit Testimoni: {{ $testimonial->client_name }}</h2>
            <p class="text-xs mt-0.5" style="color: var(--admin-muted);">Perbarui kutipan testimoni, rating bintang, atau visibilitas ulasan.</p>
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-header" style="padding: 16px 24px;">
            <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                      style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                    <i class="fas fa-star"></i>
                </span>
                <span>Detail Ulasan Klien</span>
            </h3>
        </div>

        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                {{-- Client Name --}}
                <div>
                    <label for="client_name" class="admin-label">
                        Nama Klien <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <input type="text" id="client_name" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required
                           class="admin-input @error('client_name') border-[#b55b48] @enderror">
                    @error('client_name') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Project Name --}}
                <div>
                    <label for="project_name" class="admin-label">
                        Nama Proyek / Ruangan
                    </label>
                    <input type="text" id="project_name" name="project_name" value="{{ old('project_name', $testimonial->project_name) }}" placeholder="Contoh: Interior Rumah Citraland"
                           class="admin-input">
                </div>

                {{-- Rating --}}
                <div>
                    <label for="rating" class="admin-label">
                        Rating Bintang <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <select id="rating" name="rating" required
                            class="admin-input @error('rating') border-[#b55b48] @enderror">
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>
                                {{ $i }} Bintang ({{ str_repeat('★', $i) }})
                            </option>
                        @endfor
                    </select>
                    @error('rating') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Status Publish --}}
                <div class="flex items-center md:pt-5">
                    <label class="flex items-center gap-3 cursor-pointer select-none">
                        <input type="hidden" name="status" value="inactive">
                        <input type="checkbox" name="status" value="active" {{ old('status', $testimonial->status) == 'active' ? 'checked' : '' }}
                               class="sr-only admin-toggle-input">
                        <span class="admin-toggle-track relative inline-block w-11 h-6 rounded-full transition-colors duration-200"
                              style="background-color: var(--admin-line);"></span>
                        <span class="admin-label mb-0">Tampilkan di Beranda</span>
                    </label>
                </div>

                {{-- Message --}}
                <div class="md:col-span-2">
                    <label for="message" class="admin-label">
                        Kutipan Ulasan / Testimoni <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <textarea id="message" name="message" rows="4" required
                              class="admin-textarea @error('message') border-[#b55b48] @enderror">{{ old('message', $testimonial->message) }}</textarea>
                    @error('message') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-6" style="border-top: 1px solid var(--admin-line);">
                <div class="text-xs" style="color: var(--admin-muted);">
                    Pembaruan terakhir: {{ $testimonial->updated_at->format('d M Y, H:i') }}
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.testimonials.index') }}" class="admin-btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="admin-btn-primary">
                        <i class="fas fa-save text-[11px]"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

</div>

<style>
    .admin-toggle-track::after {
        content: '';
        position: absolute;
        left: 4px;
        top: 4px;
        width: 16px;
        height: 16px;
        border-radius: 9999px;
        background-color: #ffffff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
        transition: transform 0.2s ease;
    }
    .admin-toggle-input:checked + .admin-toggle-track {
        background-color: #3d8240 !important;
    }
    .admin-toggle-input:checked + .admin-toggle-track::after {
        transform: translateX(20px);
    }
</style>
@endsection
