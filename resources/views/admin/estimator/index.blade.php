@extends('layouts.admin')

@section('title', 'Manajemen Cost Estimator')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-display text-2xl font-bold" style="color: var(--admin-heading);">Manajemen Cost Estimator &amp; Harga</h2>
            <p class="text-xs mt-1" style="color: var(--admin-muted);">
                Kelola tarif dasar per meter (m² / m¹), biaya jasa desain, spesifikasi grade material (Eco, Standar, Premium), komponen add-on, dan disclaimer resmi.
            </p>
        </div>
        <a href="{{ route('estimator.index') }}" target="_blank" class="admin-btn-secondary shrink-0">
            <i class="fas fa-external-link-alt text-[11px]"></i>
            <span>Lihat Estimator Publik</span>
        </a>
    </div>

    {{-- ============================================================ --}}
    {{-- 1. PENGATURAN TARIF DESAIN, KONSULTASI & DISCLAIMER (3.1, 3.4) --}}
    {{-- ============================================================ --}}
    <div class="admin-panel">
        <div class="admin-panel-header" style="padding: 16px 24px;">
            <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                      style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                    <i class="fas fa-sliders-h"></i>
                </span>
                <span>Pengaturan Tarif Desain, Konsultasi Awal &amp; Disclaimer</span>
            </h3>
        </div>
        <form action="{{ route('admin.estimator.settings.update') }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="admin-label mb-1.5" for="design_fee_label">Label Biaya Desain / Supervisi *</label>
                    <input type="text" id="design_fee_label" name="design_fee_label"
                           value="{{ old('design_fee_label', $setting->design_fee_label) }}" required
                           class="admin-input">
                </div>
                <div>
                    <label class="admin-label mb-1.5" for="design_fee_description">Keterangan Singkat</label>
                    <input type="text" id="design_fee_description" name="design_fee_description"
                           value="{{ old('design_fee_description', $setting->design_fee_description) }}"
                           class="admin-input">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="admin-label mb-1.5" for="design_fee_type">Skema Tarif Jasa Desain *</label>
                    <select id="design_fee_type" name="design_fee_type" class="admin-input">
                        <option value="percentage" {{ $setting->design_fee_type === 'percentage' ? 'selected' : '' }}>Persentase (%) dari Subtotal</option>
                        <option value="per_unit" {{ $setting->design_fee_type === 'per_unit' ? 'selected' : '' }}>Tarif per m² / m¹ (Rp)</option>
                        <option value="fixed" {{ $setting->design_fee_type === 'fixed' ? 'selected' : '' }}>Nominal Tetap per Proyek (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="admin-label mb-1.5" for="design_fee_value">Nilai Tarif Desain (% atau Rp) *</label>
                    <input type="number" step="0.01" min="0" id="design_fee_value" name="design_fee_value"
                           value="{{ old('design_fee_value', $setting->design_fee_value) }}" required
                           class="admin-input">
                    <p class="text-[11px] mt-1" style="color: var(--admin-muted);">Contoh: <code>12.5</code> untuk 12.5%, atau <code>200000</code> jika per m²/tetap.</p>
                </div>
                <div>
                    <label class="admin-label mb-1.5" for="consultation_fee">Biaya Konsultasi Awal / Survey (Rp) *</label>
                    <input type="number" step="1000" min="0" id="consultation_fee" name="consultation_fee"
                           value="{{ old('consultation_fee', $setting->consultation_fee) }}" required
                           class="admin-input">
                    <p class="text-[11px] mt-1" style="color: var(--admin-muted);">Isi <code>0</code> jika konsultasi &amp; pre-layout gratis.</p>
                </div>
            </div>

            <div>
                <label class="admin-label mb-1.5" for="disclaimer_text">Teks Catatan Penting (Disclaimer Resmi) *</label>
                <textarea id="disclaimer_text" name="disclaimer_text" rows="3" required class="admin-input">{{ old('disclaimer_text', $setting->disclaimer_text ?: \App\Models\EstimatorSetting::DEFAULT_DISCLAIMER) }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="admin-btn-primary">
                    <i class="fas fa-save text-[11px]"></i>
                    <span>Simpan Pengaturan Umum</span>
                </button>
            </div>
        </form>
    </div>

    {{-- ============================================================ --}}
    {{-- 2. MANAJEMEN GRADE MATERIAL (ECO, STANDAR, PREMIUM) (3.2)    --}}
    {{-- ============================================================ --}}
    <div class="admin-panel">
        <div class="admin-panel-header" style="padding: 16px 24px;">
            <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                      style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                    <i class="fas fa-layer-group"></i>
                </span>
                <span>Grade Material &amp; Spesifikasi (Eco, Standar, Premium)</span>
            </h3>
        </div>
        <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-5">
            @foreach($grades as $grade)
            <form action="{{ route('admin.estimator.grades.update', $grade) }}" method="POST"
                  class="rounded-2xl p-5 flex flex-col justify-between gap-4 border"
                  style="background-color: var(--admin-paper-2); border-color: var(--admin-line);">
                @csrf
                @method('PUT')

                <div class="space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="admin-badge admin-badge-accent uppercase">{{ $grade->slug }}</span>
                        <label class="admin-check-pill">
                            <input type="checkbox" name="is_active" value="1" {{ $grade->is_active ? 'checked' : '' }}>
                            <span class="admin-check-box">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="3.5 8.5 6.5 11.5 12.5 4.5"></polyline>
                                </svg>
                            </span>
                            <span>Aktif</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="admin-label mb-1">Nama Grade</label>
                            <input type="text" name="name" value="{{ $grade->name }}" required class="admin-input">
                        </div>
                        <div>
                            <label class="admin-label mb-1">Pengali (×)</label>
                            <input type="number" step="0.05" min="0.1" max="10" name="multiplier" value="{{ $grade->multiplier }}" required class="admin-input">
                        </div>
                    </div>

                    <div>
                        <label class="admin-label mb-1">Tagline Singkat</label>
                        <input type="text" name="tagline" value="{{ $grade->tagline }}" class="admin-input">
                    </div>

                    <div>
                        <label class="admin-label mb-1">Rincian Spesifikasi Material</label>
                        <textarea name="material_specs" rows="4" class="admin-input text-xs" placeholder="Rangka, Finishing, Hardware...">{{ $grade->material_specs }}</textarea>
                    </div>
                </div>

                <button type="submit" class="admin-btn-primary w-full justify-center">
                    <i class="fas fa-save text-[11px]"></i>
                    <span>Simpan Grade {{ $grade->name }}</span>
                </button>
            </form>
            @endforeach
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 3. TARIF DASAR LAYANAN PER METER (m² / m¹) (3.1)             --}}
    {{-- ============================================================ --}}
    <div class="admin-panel">
        <div class="admin-panel-header flex flex-col sm:flex-row sm:items-center justify-between gap-3" style="padding: 16px 24px;">
            <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                      style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                    <i class="fas fa-ruler-combined"></i>
                </span>
                <span>Tarif Dasar Layanan per Meter (m² &amp; m¹)</span>
            </h3>
        </div>

        {{-- Existing Services --}}
        <div class="divide-y" style="border-color: var(--admin-line);">
            @foreach($services as $svc)
            <div class="p-5">
                <form action="{{ route('admin.estimator.services.update', $svc) }}" method="POST" class="est-admin-grid">
                    @csrf
                    @method('PUT')
                    <div class="est-span-4">
                        <label class="admin-label mb-1">Nama Layanan</label>
                        <input type="text" name="name" value="{{ $svc->name }}" required class="admin-input">
                    </div>
                    <div class="est-span-2">
                        <label class="admin-label mb-1">Kategori</label>
                        <input type="text" name="category" value="{{ $svc->category }}" required class="admin-input">
                    </div>
                    <div class="est-span-1">
                        <label class="admin-label mb-1">Satuan</label>
                        <select name="unit" class="admin-input">
                            <option value="m2" {{ $svc->unit === 'm2' ? 'selected' : '' }}>m²</option>
                            <option value="m1" {{ $svc->unit === 'm1' ? 'selected' : '' }}>m¹</option>
                        </select>
                    </div>
                    <div class="est-span-3">
                        <label class="admin-label mb-1">Biaya Desain &amp; Supervisi</label>
                        <div class="flex gap-2">
                            <input type="number" step="10000" min="0" name="design_supervision_fee" value="{{ (int) $svc->design_supervision_fee }}" class="admin-input flex-1">
                            <select name="design_fee_type" class="admin-input w-28">
                                <option value="per_unit" {{ $svc->design_fee_type === 'per_unit' ? 'selected' : '' }}>/ {{ $svc->unitLabel() }}</option>
                                <option value="flat" {{ $svc->design_fee_type === 'flat' ? 'selected' : '' }}>Flat</option>
                                <option value="percentage" {{ $svc->design_fee_type === 'percentage' ? 'selected' : '' }}>%</option>
                            </select>
                        </div>
                    </div>
                    <div class="est-span-2 flex items-end justify-end gap-2 pb-0.5">
                        <label class="admin-check-pill" title="Aktif di kalkulator">
                            <input type="checkbox" name="is_active" value="1" {{ $svc->is_active ? 'checked' : '' }}>
                            <span class="admin-check-box">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="3.5 8.5 6.5 11.5 12.5 4.5"></polyline>
                                </svg>
                            </span>
                            <span>Aktif</span>
                        </label>
                        <button type="submit" class="admin-action-btn admin-action-edit" title="Simpan Perubahan">
                            <i class="fas fa-save"></i>
                        </button>
                        <button type="button"
                                onclick="document.getElementById('del-svc-{{ $svc->id }}').dispatchEvent(new Event('submit', {cancelable: true, bubbles: true}))"
                                class="admin-action-btn admin-action-delete" title="Hapus Layanan">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>

                    <div class="est-span-4">
                        <label class="admin-label mb-1">Harga Eco (Rp / {{ $svc->unitLabel() }})</label>
                        <input type="number" step="50000" min="0" name="base_price_eco" value="{{ (int) $svc->base_price_eco }}" required class="admin-input">
                    </div>
                    <div class="est-span-4">
                        <label class="admin-label mb-1">Harga Standar (Rp / {{ $svc->unitLabel() }})</label>
                        <input type="number" step="50000" min="0" name="base_price_standard" value="{{ (int) $svc->base_price_standard }}" required class="admin-input">
                    </div>
                    <div class="est-span-4">
                        <label class="admin-label mb-1">Harga Premium (Rp / {{ $svc->unitLabel() }})</label>
                        <input type="number" step="50000" min="0" name="base_price_premium" value="{{ (int) $svc->base_price_premium }}" required class="admin-input">
                    </div>

                    <div class="est-span-4">
                        <label class="admin-label mb-1">Spesifikasi Material Eco</label>
                        <textarea name="material_specs_eco" rows="2" class="admin-input text-xs">{{ $svc->material_specs_eco }}</textarea>
                    </div>
                    <div class="est-span-4">
                        <label class="admin-label mb-1">Spesifikasi Material Standar</label>
                        <textarea name="material_specs_standard" rows="2" class="admin-input text-xs">{{ $svc->material_specs_standard }}</textarea>
                    </div>
                    <div class="est-span-4">
                        <label class="admin-label mb-1">Spesifikasi Material Premium</label>
                        <textarea name="material_specs_premium" rows="2" class="admin-input text-xs">{{ $svc->material_specs_premium }}</textarea>
                    </div>

                    <div class="est-span-12 flex flex-col sm:flex-row sm:items-center gap-3">
                        <input type="text" name="description" value="{{ $svc->description }}" placeholder="Catatan cakupan layanan (opsional)" class="admin-input text-xs flex-1">
                        <label class="admin-check-pill shrink-0" title="Centang jasa desain secara default">
                            <input type="checkbox" name="design_fee_default_active" value="1" {{ $svc->design_fee_default_active ? 'checked' : '' }}>
                            <span class="admin-check-box">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="3.5 8.5 6.5 11.5 12.5 4.5"></polyline>
                                </svg>
                            </span>
                            <span>Desain Default Aktif</span>
                        </label>
                    </div>
                </form>
                <form id="del-svc-{{ $svc->id }}" action="{{ route('admin.estimator.services.destroy', $svc) }}" method="POST" class="hidden" data-confirm="Apakah Anda yakin ingin menghapus layanan estimator &quot;{{ $svc->name }}&quot;?">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
            @endforeach
        </div>

        {{-- Add New Service --}}
        <div class="p-6 border-t" style="background-color: var(--admin-paper-2); border-color: var(--admin-line);">
            <h4 class="text-xs font-bold uppercase tracking-wider mb-3" style="color: var(--admin-heading);">+ Tambah Layanan Estimator Baru</h4>
            <form action="{{ route('admin.estimator.services.store') }}" method="POST" class="est-admin-grid">
                @csrf
                <div class="est-span-4">
                    <label class="admin-label mb-1">Nama Layanan *</label>
                    <input type="text" name="name" placeholder="Contoh: Wardrobe Custom" required class="admin-input">
                </div>
                <div class="est-span-2">
                    <label class="admin-label mb-1">Kategori *</label>
                    <input type="text" name="category" value="Residential" required class="admin-input">
                </div>
                <div class="est-span-1">
                    <label class="admin-label mb-1">Satuan *</label>
                    <select name="unit" class="admin-input">
                        <option value="m2">m²</option>
                        <option value="m1">m¹</option>
                    </select>
                </div>
                <div class="est-span-3">
                    <label class="admin-label mb-1">Biaya Desain &amp; Supervisi</label>
                    <div class="flex gap-2">
                        <input type="number" step="10000" min="0" name="design_supervision_fee" value="150000" class="admin-input flex-1">
                        <select name="design_fee_type" class="admin-input w-28">
                            <option value="per_unit">/ unit</option>
                            <option value="flat">Flat</option>
                            <option value="percentage">%</option>
                        </select>
                    </div>
                </div>
                <div class="est-span-2 flex items-end">
                    <button type="submit" class="admin-btn-primary w-full justify-center">
                        <i class="fas fa-plus text-[11px]"></i>
                        <span>Tambah</span>
                    </button>
                </div>
                <div class="est-span-4">
                    <label class="admin-label mb-1">Harga Eco (Rp) *</label>
                    <input type="number" step="50000" min="0" name="base_price_eco" placeholder="1800000" required class="admin-input">
                </div>
                <div class="est-span-4">
                    <label class="admin-label mb-1">Harga Standar (Rp) *</label>
                    <input type="number" step="50000" min="0" name="base_price_standard" placeholder="2600000" required class="admin-input">
                </div>
                <div class="est-span-4">
                    <label class="admin-label mb-1">Harga Premium (Rp) *</label>
                    <input type="number" step="50000" min="0" name="base_price_premium" placeholder="3800000" required class="admin-input">
                </div>
                <div class="est-span-12">
                    <input type="text" name="description" placeholder="Keterangan cakupan layanan (opsional)" class="admin-input text-xs">
                </div>
            </form>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 4. KOMPONEN ADD-ON & PENGURANG ITEM (3.3)                    --}}
    {{-- ============================================================ --}}
    <div class="admin-panel">
        <div class="admin-panel-header" style="padding: 16px 24px;">
            <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                      style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                    <i class="fas fa-check-square"></i>
                </span>
                <span>Komponen Kustomisasi (Add-on &amp; Item Opsional)</span>
            </h3>
        </div>

        {{-- Existing Addons --}}
        <div class="divide-y" style="border-color: var(--admin-line);">
            @foreach($addons as $addon)
            <div class="p-5">
                <form action="{{ route('admin.estimator.addons.update', $addon) }}" method="POST" class="est-admin-grid">
                    @csrf
                    @method('PUT')
                    <div class="est-span-3">
                        <label class="admin-label mb-1">Nama Komponen</label>
                        <input type="text" name="name" value="{{ $addon->name }}" required class="admin-input">
                    </div>
                    <div class="est-span-3">
                        <label class="admin-label mb-1">Berlaku Untuk Layanan</label>
                        <select name="estimator_service_id" class="admin-input">
                            <option value="">Semua Layanan (Umum)</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc->id }}" {{ $addon->estimator_service_id == $svc->id ? 'selected' : '' }}>
                                    {{ $svc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="est-span-2">
                        <label class="admin-label mb-1">Harga (Rp)</label>
                        <input type="number" step="50000" name="price" value="{{ (int) $addon->price }}" required class="admin-input">
                    </div>
                    <div class="est-span-2">
                        <label class="admin-label mb-1">Tipe Hitungan</label>
                        <select name="unit_type" class="admin-input">
                            <option value="fixed" {{ $addon->unit_type === 'fixed' ? 'selected' : '' }}>Tetap per Proyek</option>
                            <option value="per_unit" {{ $addon->unit_type === 'per_unit' ? 'selected' : '' }}>Dikalikan Dimensi (m²/m¹)</option>
                        </select>
                    </div>
                    <div class="est-span-2 flex items-center justify-end gap-2 flex-wrap">
                        <label class="admin-check-pill" title="Tercentang otomatis saat dibuka">
                            <input type="checkbox" name="is_default_checked" value="1" {{ $addon->is_default_checked ? 'checked' : '' }}>
                            <span class="admin-check-box">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="3.5 8.5 6.5 11.5 12.5 4.5"></polyline>
                                </svg>
                            </span>
                            <span>Default</span>
                        </label>
                        <label class="admin-check-pill" title="Aktif">
                            <input type="checkbox" name="is_active" value="1" {{ $addon->is_active ? 'checked' : '' }}>
                            <span class="admin-check-box">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="3.5 8.5 6.5 11.5 12.5 4.5"></polyline>
                                </svg>
                            </span>
                            <span>Aktif</span>
                        </label>
                        <button type="submit" class="admin-action-btn admin-action-edit" title="Simpan">
                            <i class="fas fa-save"></i>
                        </button>
                        <button type="button"
                                onclick="document.getElementById('del-addon-{{ $addon->id }}').dispatchEvent(new Event('submit', {cancelable: true, bubbles: true}))"
                                class="admin-action-btn admin-action-delete" title="Hapus">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                    <div class="est-span-12">
                        <input type="text" name="description" value="{{ $addon->description }}" placeholder="Deskripsi singkat komponen (opsional)" class="admin-input text-xs">
                    </div>
                </form>
                <form id="del-addon-{{ $addon->id }}" action="{{ route('admin.estimator.addons.destroy', $addon) }}" method="POST" class="hidden" data-confirm="Apakah Anda yakin ingin menghapus komponen add-on &quot;{{ $addon->name }}&quot;?">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
            @endforeach
        </div>

        {{-- Add New Addon --}}
        <div class="p-6 border-t" style="background-color: var(--admin-paper-2); border-color: var(--admin-line);">
            <h4 class="text-xs font-bold uppercase tracking-wider mb-3" style="color: var(--admin-heading);">+ Tambah Komponen Add-on Baru</h4>
            <form action="{{ route('admin.estimator.addons.store') }}" method="POST" class="est-admin-grid">
                @csrf
                <div class="est-span-3">
                    <label class="admin-label mb-1">Nama Komponen *</label>
                    <input type="text" name="name" placeholder="Contoh: Top Table Granit" required class="admin-input">
                </div>
                <div class="est-span-3">
                    <label class="admin-label mb-1">Berlaku Untuk Layanan</label>
                    <select name="estimator_service_id" class="admin-input">
                        <option value="">Semua Layanan (Umum)</option>
                        @foreach($services as $svc)
                            <option value="{{ $svc->id }}">{{ $svc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="est-span-2">
                    <label class="admin-label mb-1">Harga (Rp) *</label>
                    <input type="number" step="50000" name="price" placeholder="1350000" required class="admin-input">
                </div>
                <div class="est-span-2">
                    <label class="admin-label mb-1">Tipe Hitungan *</label>
                    <select name="unit_type" class="admin-input">
                        <option value="fixed">Tetap per Proyek</option>
                        <option value="per_unit">Dikalikan Dimensi (m²/m¹)</option>
                    </select>
                </div>
                <div class="est-span-2">
                    <button type="submit" class="admin-btn-primary w-full justify-center">
                        <i class="fas fa-plus text-[11px]"></i>
                        <span>Tambah</span>
                    </button>
                </div>
                <div class="est-span-12 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <input type="text" name="description" placeholder="Keterangan singkat komponen (opsional)" class="admin-input text-xs flex-1">
                    <label class="admin-check-pill shrink-0" title="Tercentang otomatis saat halaman estimator dibuka">
                        <input type="checkbox" name="is_default_checked" value="1">
                        <span class="admin-check-box">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="3.5 8.5 6.5 11.5 12.5 4.5"></polyline>
                            </svg>
                        </span>
                        <span>Default Tercentang</span>
                    </label>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
