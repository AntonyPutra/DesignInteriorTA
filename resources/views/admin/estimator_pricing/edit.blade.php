@extends('layouts.admin')

@section('title', 'Kelola Tarif: ' . $service->name)

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.estimator-pricing.index') }}" 
               class="inline-flex items-center gap-1.5 text-xs text-stone-500 hover:text-[#b55b48] mb-2 transition-colors">
                <i class="fas fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Daftar Tarif Estimator</span>
            </a>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-[#24211d] tracking-tight">
                Kelola Tarif: {{ $service->name }}
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 mt-1">
                Atur tarif dasar per {{ $service->unit == 'm1' ? 'meter lari (m¹)' : 'meter persegi (m²)' }}, spesifikasi tiap grade material, serta daftar komponen kustomisasi add-on.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl font-mono text-xs font-bold bg-[#b55b48]/10 text-[#b55b48] border border-[#b55b48]/30">
                Satuan: {{ $service->unit_label }}
            </span>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2">
            <i class="fas fa-check-circle text-emerald-600 text-base"></i>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(isset($errors) && $errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm">
        <p class="font-bold mb-1">Terdapat kesalahan pengisian data:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Form 1: Tarif Dasar & Grade Material --}}
    <form action="{{ route('admin.estimator-pricing.update', $service) }}" method="POST"
          class="bg-white rounded-3xl border border-[#e8e4dc] p-6 sm:p-8 shadow-sm space-y-6">
        @csrf
        @method('PUT')

        <div class="border-b border-[#e8e4dc] pb-4 flex items-center justify-between">
            <div>
                <h2 class="font-display text-xl font-bold text-[#24211d]">1. Parameter &amp; Tarif Dasar Per Grade Material</h2>
                <p class="text-xs text-stone-500 mt-0.5">Rumus pokok: Dimensi × Tarif Dasar Grade</p>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-semibold uppercase tracking-wider text-white bg-[#b55b48] hover:bg-[#9c4c3b] transition-colors shadow-sm">
                <i class="fas fa-save mr-1.5"></i> Simpan Tarif Dasar
            </button>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-1.5" for="name">
                    Nama Layanan
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}" required
                       class="w-full text-xs sm:text-sm rounded-xl p-3 border border-[#e8e4dc] focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-1.5" for="category">
                    Kategori Layanan
                </label>
                <input type="text" name="category" id="category" value="{{ old('category', $service->category) }}" required
                       class="w-full text-xs sm:text-sm rounded-xl p-3 border border-[#e8e4dc] focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-1.5" for="unit">
                    Tipe Satuan
                </label>
                <select name="unit" id="unit" required
                        class="w-full text-xs sm:text-sm rounded-xl p-3 border border-[#e8e4dc] focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none">
                    <option value="m1" {{ old('unit', $service->unit) === 'm1' ? 'selected' : '' }}>m¹ — Meter Lari (Kitchen Set / Linear Furniture)</option>
                    <option value="m2" {{ old('unit', $service->unit) === 'm2' ? 'selected' : '' }}>m² — Meter Persegi (Ruangan / Luas Lantai)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-1.5" for="unit_label">
                    Label Tampilan Satuan
                </label>
                <input type="text" name="unit_label" id="unit_label" value="{{ old('unit_label', $service->unit_label) }}" required
                       placeholder="Contoh: m¹ (meter lari)"
                       class="w-full text-xs sm:text-sm rounded-xl p-3 border border-[#e8e4dc] focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-1.5" for="description">
                Deskripsi Singkat Layanan
            </label>
            <textarea name="description" id="description" rows="2"
                      class="w-full text-xs sm:text-sm rounded-xl p-3 border border-[#e8e4dc] focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none leading-relaxed">{{ old('description', $service->description) }}</textarea>
        </div>

        {{-- Matriks Tarif & Spesifikasi Tiap Grade --}}
        <div class="grid lg:grid-cols-3 gap-5 pt-3">
            {{-- Grade Eco --}}
            <div class="p-5 rounded-2xl border border-stone-200 bg-stone-50/50 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-md bg-stone-200 text-stone-800">
                        Grade Eco
                    </span>
                    <span class="text-[11px] text-stone-500">Ekonomis</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-600 mb-1">
                        Tarif Dasar (Rp / {{ $service->unit }})
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-stone-500">Rp</span>
                        <input type="number" name="base_price_eco" value="{{ old('base_price_eco', $service->base_price_eco) }}" required
                               class="w-full text-sm font-mono font-bold rounded-xl py-2.5 pl-10 pr-3 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-600 mb-1">
                        Rincian Spesifikasi Material
                    </label>
                    <textarea name="material_specs_eco" rows="3"
                              class="w-full text-xs rounded-xl p-2.5 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white leading-relaxed">{{ old('material_specs_eco', $service->material_specs_eco) }}</textarea>
                </div>
            </div>

            {{-- Grade Standar (Default) --}}
            <div class="p-5 rounded-2xl border-2 border-[#b55b48] bg-[#b55b48]/5 space-y-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-md bg-[#b55b48] text-white">
                        Grade Standar (Populer)
                    </span>
                    <span class="text-[11px] font-semibold text-[#b55b48]">Standar Workshop</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-700 mb-1">
                        Tarif Dasar (Rp / {{ $service->unit }})
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#b55b48]">Rp</span>
                        <input type="number" name="base_price_standard" value="{{ old('base_price_standard', $service->base_price_standard) }}" required
                               class="w-full text-sm font-mono font-bold rounded-xl py-2.5 pl-10 pr-3 border-2 border-[#b55b48]/40 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white text-[#b55b48]">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-700 mb-1">
                        Rincian Spesifikasi Material
                    </label>
                    <textarea name="material_specs_standard" rows="3"
                              class="w-full text-xs rounded-xl p-2.5 border border-[#b55b48]/30 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white leading-relaxed">{{ old('material_specs_standard', $service->material_specs_standard) }}</textarea>
                </div>
            </div>

            {{-- Grade Premium --}}
            <div class="p-5 rounded-2xl border border-stone-300 bg-stone-100/60 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-md bg-stone-800 text-white">
                        Grade Premium
                    </span>
                    <span class="text-[11px] text-stone-600">Luxury High-End</span>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-600 mb-1">
                        Tarif Dasar (Rp / {{ $service->unit }})
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-stone-600">Rp</span>
                        <input type="number" name="base_price_premium" value="{{ old('base_price_premium', $service->base_price_premium) }}" required
                               class="w-full text-sm font-mono font-bold rounded-xl py-2.5 pl-10 pr-3 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-600 mb-1">
                        Rincian Spesifikasi Material
                    </label>
                    <textarea name="material_specs_premium" rows="3"
                              class="w-full text-xs rounded-xl p-2.5 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white leading-relaxed">{{ old('material_specs_premium', $service->material_specs_premium) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Pengaturan Biaya Jasa Desain & Supervisi --}}
        <div class="p-5 rounded-2xl border border-[#e8e4dc] bg-stone-50/50 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#24211d] flex items-center gap-2">
                <i class="fas fa-drafting-compass text-[#b55b48]"></i>
                <span>Pengaturan Jasa Desain &amp; Supervisi Proyek</span>
            </h3>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-semibold text-stone-600 mb-1" for="design_supervision_fee">
                        Nominal Tarif Jasa Desain
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-stone-500">Rp</span>
                        <input type="number" name="design_supervision_fee" id="design_supervision_fee"
                               value="{{ old('design_supervision_fee', $service->design_supervision_fee) }}" required
                               class="w-full text-xs sm:text-sm font-mono font-semibold rounded-xl py-2.5 pl-10 pr-3 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-stone-600 mb-1" for="design_fee_type">
                        Tipe Perhitungan
                    </label>
                    <select name="design_fee_type" id="design_fee_type" required
                            class="w-full text-xs sm:text-sm rounded-xl p-2.5 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white">
                        <option value="per_unit" {{ old('design_fee_type', $service->design_fee_type) === 'per_unit' ? 'selected' : '' }}>
                            Per Satuan Dimensi (Rp / {{ $service->unit }})
                        </option>
                        <option value="flat" {{ old('design_fee_type', $service->design_fee_type) === 'flat' ? 'selected' : '' }}>
                            Flat / Tetap Per Proyek
                        </option>
                        <option value="percentage" {{ old('design_fee_type', $service->design_fee_type) === 'percentage' ? 'selected' : '' }}>
                            Persentase (%) dari Biaya Pokok
                        </option>
                    </select>
                </div>

                <div class="flex items-center pt-5">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="design_fee_default_active" value="1"
                               {{ old('design_fee_default_active', $service->design_fee_default_active) ? 'checked' : '' }}
                               class="rounded text-[#b55b48] focus:ring-[#b55b48]">
                        <span class="text-xs font-medium text-stone-700">Aktif &amp; dicentang secara default</span>
                    </label>
                </div>
            </div>
        </div>
    </form>

    {{-- Form 2: Manajemen Komponen Kustomisasi (Add-on & Pengurang Item) --}}
    <div class="bg-white rounded-3xl border border-[#e8e4dc] p-6 sm:p-8 shadow-sm space-y-6">
        <div class="border-b border-[#e8e4dc] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-xl font-bold text-[#24211d]">2. Komponen Kustomisasi (Add-on &amp; Pengurang Item)</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Komponen fleksibel yang dapat dicentang/dilepas user (seperti kustomisasi pesanan). Nilai positif (+) menambah total, nilai negatif (-) mengurangi total.
                </p>
            </div>
        </div>

        {{-- Tabel Komponen yang Ada --}}
        <div class="overflow-x-auto rounded-2xl border border-[#e8e4dc]">
            <table class="w-full text-xs text-left">
                <thead class="text-[10px] sm:text-[11px] uppercase tracking-wider bg-stone-50 text-stone-600 border-b border-[#e8e4dc]">
                    <tr>
                        <th class="px-4 py-3">Nama Komponen</th>
                        <th class="px-3 py-3">Kode Unik</th>
                        <th class="px-3 py-3 text-center">Tipe</th>
                        <th class="px-4 py-3 text-right">Nilai Harga</th>
                        <th class="px-3 py-3 text-center">Satuan Harga</th>
                        <th class="px-3 py-3 text-center">Default Centang</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e8e4dc]">
                    @forelse($service->components as $c)
                    <tr class="hover:bg-stone-50/70 transition-colors">
                        <td class="px-4 py-3 font-semibold text-stone-800">
                            {{ $c->name }}
                            @if($c->description)
                            <span class="block text-[10.5px] font-normal text-stone-500 mt-0.5">{{ $c->description }}</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 font-mono text-[11px] text-stone-600">{{ $c->code ?? '-' }}</td>
                        <td class="px-3 py-3 text-center">
                            @if($c->type === 'addon')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#b55b48]/15 text-[#b55b48]">Add-on (+)</span>
                            @elseif($c->type === 'deduction')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Pengurang (-)</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-stone-200 text-stone-700">Komponen Dasar</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right font-mono font-bold {{ $c->price < 0 ? 'text-amber-700' : ($c->price > 0 ? 'text-[#b55b48]' : 'text-emerald-700') }}">
                            {{ $c->price < 0 ? '-' : ($c->price > 0 ? '+' : '') }}Rp {{ number_format(abs($c->price), 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-3 text-center text-stone-600">
                            {{ $c->price_type === 'per_unit' ? "per {$service->unit}" : ($c->price_type === 'percentage' ? '% Pokok' : 'Flat') }}
                        </td>
                        <td class="px-3 py-3 text-center">
                            @if($c->is_default)
                                <i class="fas fa-check-circle text-emerald-600" title="Dicentang Default"></i>
                            @else
                                <span class="text-stone-400">&mdash;</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <form action="{{ route('admin.estimator-pricing.components.destroy', [$service, $c]) }}" method="POST"
                                  onsubmit="return confirm('Hapus komponen kustomisasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-stone-400 hover:text-rose-600 transition-colors">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-stone-500 italic">
                            Belum ada komponen kustomisasi untuk layanan ini. Tambahkan melalui form di bawah.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Form Tambah Komponen Baru --}}
        <div class="p-5 rounded-2xl border border-stone-200 bg-stone-50/60 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#24211d] flex items-center gap-1.5">
                <i class="fas fa-plus text-[#b55b48] text-xs"></i>
                <span>Tambah Komponen Kustomisasi Baru</span>
            </h3>

            <form action="{{ route('admin.estimator-pricing.components.store', $service) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-700 mb-1" for="comp_name">Nama Komponen <span class="text-[#b55b48]">*</span></label>
                        <input type="text" name="name" id="comp_name" required placeholder="Contoh: Backsplash Keramik Subway"
                               class="w-full text-xs rounded-xl p-2.5 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-stone-700 mb-1" for="comp_code">Kode Unik / Slug</label>
                        <input type="text" name="code" id="comp_code" placeholder="Contoh: backsplash_subway"
                               class="w-full text-xs rounded-xl p-2.5 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-stone-700 mb-1" for="comp_type">Tipe Komponen <span class="text-[#b55b48]">*</span></label>
                        <select name="type" id="comp_type" required
                                class="w-full text-xs rounded-xl p-2.5 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white">
                            <option value="addon">Add-on (Nilai Tambah +)</option>
                            <option value="deduction">Pengurang Item (Nilai Negatif -)</option>
                            <option value="base_component">Komponen Dasar (Termasuk di Paket)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-stone-700 mb-1" for="comp_price">Nilai Harga (Rp) <span class="text-[#b55b48]">*</span></label>
                        <input type="number" name="price" id="comp_price" required placeholder="Gunakan tanda minus (-) jika pengurang"
                               class="w-full text-xs font-mono rounded-xl p-2.5 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white">
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-700 mb-1" for="comp_price_type">Satuan Harga <span class="text-[#b55b48]">*</span></label>
                        <select name="price_type" id="comp_price_type" required
                                class="w-full text-xs rounded-xl p-2.5 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white">
                            <option value="per_unit">Per Satuan Dimensi (Rp / {{ $service->unit }})</option>
                            <option value="flat">Flat / Paket Tetap</option>
                            <option value="percentage">Persentase (%) dari Biaya Pokok</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-stone-700 mb-1" for="comp_desc">Keterangan / Spesifikasi Komponen</label>
                        <input type="text" name="description" id="comp_desc" placeholder="Contoh: Dinding pelindung cipratan minyak & air"
                               class="w-full text-xs rounded-xl p-2.5 border border-stone-300 focus:ring-2 focus:ring-[#b55b48]/30 focus:border-[#b55b48] outline-none bg-white">
                    </div>

                    <div class="flex items-center pt-4">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_default" value="1"
                                   class="rounded text-[#b55b48] focus:ring-[#b55b48]">
                            <span class="text-xs font-medium text-stone-700">Dicentang secara default</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider text-white bg-[#24211d] hover:bg-[#b55b48] transition-colors shadow-sm">
                        <i class="fas fa-plus text-[10px]"></i>
                        <span>Tambahkan Komponen</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection
