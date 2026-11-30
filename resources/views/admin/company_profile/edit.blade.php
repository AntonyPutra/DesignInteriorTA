@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')
<div class="admin-panel max-w-5xl">
    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title" data-i18n="admin.nav_company">Profil &amp; Identitas Perusahaan</h2>
            <p class="admin-panel-subtitle">Kelola profil brand, visi misi, kontak operasional, dan informasi yang terpajang di footer website.</p>
        </div>
    </div>

    <form action="{{ route('admin.company-profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6 mb-8">

            {{-- Bagian Kiri: Info Utama --}}
            <div class="space-y-5">
                <h3 class="admin-form-section-title">Informasi Identitas Brand</h3>

                {{-- Company Name --}}
                <div>
                    <label for="company_name" class="admin-label">
                        Nama Legal Perusahaan <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $profile->company_name) }}" required
                           class="admin-input @error('company_name') border-[#b55b48] @enderror">
                    @error('company_name') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Brand Name --}}
                <div>
                    <label for="brand_name" class="admin-label">
                        Nama Komersial (Brand) <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <input type="text" id="brand_name" name="brand_name" value="{{ old('brand_name', $profile->brand_name) }}" required
                           class="admin-input @error('brand_name') border-[#b55b48] @enderror">
                    @error('brand_name') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Short Description --}}
                <div>
                    <label for="short_description" class="admin-label">
                        Tagline / Deskripsi Singkat
                    </label>
                    <textarea id="short_description" name="short_description" rows="3"
                              class="admin-textarea @error('short_description') border-[#b55b48] @enderror">{{ old('short_description', $profile->short_description) }}</textarea>
                    <p class="mt-1.5 text-[11px]" style="color: var(--admin-muted);">Digunakan pada meta tag SEO dan perkenalan singkat.</p>
                    @error('short_description') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- About Description --}}
                <div>
                    <label for="about_description" class="admin-label">
                        Tentang Perusahaan (Profil Lengkap)
                    </label>
                    <textarea id="about_description" name="about_description" rows="5"
                              class="admin-textarea @error('about_description') border-[#b55b48] @enderror">{{ old('about_description', $profile->about_description) }}</textarea>
                    @error('about_description') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Vision --}}
                <div>
                    <label for="vision" class="admin-label">
                        Visi Studio
                    </label>
                    <textarea id="vision" name="vision" rows="3"
                              class="admin-textarea @error('vision') border-[#b55b48] @enderror">{{ old('vision', $profile->vision) }}</textarea>
                    @error('vision') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Mission --}}
                <div>
                    <label for="mission" class="admin-label">
                        Misi Studio
                    </label>
                    <textarea id="mission" name="mission" rows="4"
                              class="admin-textarea @error('mission') border-[#b55b48] @enderror">{{ old('mission', $profile->mission) }}</textarea>
                    @error('mission') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Bagian Kanan: Kontak & Aset --}}
            <div class="space-y-5">
                <h3 class="admin-form-section-title">Kontak &amp; Kehadiran Digital</h3>

                {{-- Logo --}}
                <div>
                    <label class="admin-label">Logo Studio</label>
                    @if($profile->logo)
                        <div class="mb-3 relative w-32 h-20 rounded-2xl flex items-center justify-center overflow-hidden p-2"
                             style="background-color: var(--admin-paper-2); border: 1px solid var(--admin-line);">
                            <img src="{{ Storage::url($profile->logo) }}" alt="Logo" class="max-w-full max-h-full object-contain">
                        </div>
                    @endif
                    <input type="file" name="logo" id="logo" accept="image/*"
                           class="admin-input block w-full text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#b55b48]/15 file:text-[#b55b48] hover:file:bg-[#b55b48]/25 transition-colors">
                    <p class="mt-1.5 text-[11px]" style="color: var(--admin-muted);">Format: PNG, JPG, WEBP. Rekomendasi latar transparan.</p>
                    @error('logo') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Address --}}
                <div>
                    <label for="address" class="admin-label">
                        Alamat Studio / Kantor
                    </label>
                    <textarea id="address" name="address" rows="3"
                              class="admin-textarea @error('address') border-[#b55b48] @enderror">{{ old('address', $profile->address) }}</textarea>
                    @error('address') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- WhatsApp --}}
                <div>
                    <label for="whatsapp" class="admin-label">
                        Nomor WhatsApp Resmi
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2" style="color: #3d8240;">
                            <i class="fab fa-whatsapp"></i>
                        </span>
                        <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp) }}" placeholder="+62 812 3456 7890"
                               class="admin-input admin-input-with-icon @error('whatsapp') border-[#b55b48] @enderror">
                    </div>
                    @error('whatsapp') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="admin-label">
                        Email Kontak
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2" style="color: var(--admin-muted);">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" placeholder="studio@pratamaid.com"
                               class="admin-input admin-input-with-icon @error('email') border-[#b55b48] @enderror">
                    </div>
                    @error('email') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Website --}}
                <div>
                    <label for="website" class="admin-label">
                        Alamat Website
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2" style="color: var(--admin-muted);">
                            <i class="fas fa-globe"></i>
                        </span>
                        <input type="url" id="website" name="website" value="{{ old('website', $profile->website) }}" placeholder="https://pratamadesign.com"
                               class="admin-input admin-input-with-icon @error('website') border-[#b55b48] @enderror">
                    </div>
                    @error('website') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Instagram --}}
                <div>
                    <label for="instagram" class="admin-label">
                        Tautan Instagram
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2" style="color: var(--admin-accent);">
                            <i class="fab fa-instagram"></i>
                        </span>
                        <input type="url" id="instagram" name="instagram" value="{{ old('instagram', $profile->instagram) }}" placeholder="https://instagram.com/pratamadesign"
                               class="admin-input admin-input-with-icon @error('instagram') border-[#b55b48] @enderror">
                    </div>
                    @error('instagram') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>

                {{-- Footer Text --}}
                <div>
                    <label for="footer_text" class="admin-label">
                        Teks Hak Cipta (Footer Website)
                    </label>
                    <input type="text" id="footer_text" name="footer_text" value="{{ old('footer_text', $profile->footer_text) }}" placeholder="© 2026 Pratama Design Studio. All rights reserved."
                           class="admin-input @error('footer_text') border-[#b55b48] @enderror">
                    @error('footer_text') <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-6" style="border-top: 1px solid var(--admin-line);">
            <div class="text-xs" style="color: var(--admin-muted);">
                Pembaruan profil terakhir: {{ $profile->updated_at->format('d M Y, H:i') }}
            </div>
            <button type="submit" class="admin-btn-primary">
                <i class="fas fa-save text-[11px]"></i>
                <span>Simpan Profil Perusahaan</span>
            </button>
        </div>
    </form>
</div>
@endsection
