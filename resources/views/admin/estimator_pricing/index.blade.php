@extends('layouts.admin')

@section('title', 'Manajemen Tarif & Komponen Estimator')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-[#b55b48]/15 text-[#b55b48] border border-[#b55b48]/30 uppercase tracking-wider">
                    SOW Engine
                </span>
                <span class="text-xs text-stone-500">Perhitungan Deterministik</span>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-[#24211d] tracking-tight">
                Tarif Dasar, Grade Material &amp; Add-on Estimator
            </h1>
            <p class="text-xs sm:text-sm text-stone-600 mt-1 max-w-3xl">
                Kelola formula perhitungan biaya interior (SOW Pratama Design Studio): tarif dasar per satuan (m¹/m²), spesifikasi tingkatan material (Eco, Standar, Premium), biaya jasa desain, dan daftar komponen kustomisasi add-on.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('estimator.index') }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold uppercase tracking-wider text-[#24211d] bg-white border border-[#e8e4dc] hover:bg-stone-50 transition-colors shadow-sm">
                <i class="fas fa-external-link-alt text-[10px]"></i>
                <span>Cek Kalkulator Publik</span>
            </a>
            <a href="{{ route('ai-estimator.index') }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold uppercase tracking-wider text-white bg-[#b55b48] hover:bg-[#9c4c3b] transition-colors shadow-sm">
                <i class="fas fa-magic text-[10px]"></i>
                <span>Cek AI Estimator</span>
            </a>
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

    {{-- Services Pricing Table --}}
    <div class="bg-white rounded-3xl border border-[#e8e4dc] overflow-hidden shadow-sm">
        <div class="px-6 py-4.5 border-b border-[#e8e4dc] bg-stone-50/70 flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-[#24211d]">
                Daftar Layanan &amp; Matriks Tarif ({{ $services->count() }} Segmen)
            </span>
            <span class="text-[11px] text-stone-500">Rumus: (Dimensi × Tarif Grade) + Σ Addon + Jasa Desain</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm text-left">
                <thead class="text-[10px] sm:text-[11px] uppercase tracking-wider bg-stone-50 text-stone-600 border-b border-[#e8e4dc]">
                    <tr>
                        <th class="px-5 py-3.5 whitespace-nowrap">Layanan / Segmen</th>
                        <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Satuan</th>
                        <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Grade Eco</th>
                        <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Grade Standar</th>
                        <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Grade Premium</th>
                        <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Jasa Desain</th>
                        <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Add-on</th>
                        <th class="px-4 py-3.5 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e8e4dc]">
                    @foreach($services as $s)
                    <tr class="hover:bg-stone-50/70 transition-colors">
                        <td class="px-5 py-4 min-w-[200px]">
                            <div class="font-bold text-[#24211d] text-sm">{{ $s->name }}</div>
                            <div class="text-[11px] text-stone-500 flex items-center gap-2 mt-0.5 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded bg-stone-100 font-mono text-[10px]">{{ $s->slug }}</span>
                                <span>&bull;</span>
                                <span>{{ $s->category }}</span>
                            </div>
                        </td>

                        <td class="px-3.5 py-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-mono font-semibold whitespace-nowrap {{ $s->unit == 'm1' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-blue-50 text-blue-800 border border-blue-200' }}">
                                {{ $s->unit == 'm1' ? 'm¹ (meter lari)' : 'm² (luas)' }}
                            </span>
                        </td>

                        <td class="px-3.5 py-4 text-right font-mono font-semibold text-stone-700 whitespace-nowrap">
                            Rp {{ number_format($s->base_price_eco, 0, ',', '.') }}
                        </td>

                        <td class="px-3.5 py-4 text-right font-mono font-bold text-[#b55b48] whitespace-nowrap">
                            Rp {{ number_format($s->base_price_standard, 0, ',', '.') }}
                        </td>

                        <td class="px-3.5 py-4 text-right font-mono font-semibold text-stone-800 whitespace-nowrap">
                            Rp {{ number_format($s->base_price_premium, 0, ',', '.') }}
                        </td>

                        <td class="px-3.5 py-4 text-right font-mono text-emerald-700 whitespace-nowrap">
                            +Rp {{ number_format($s->design_supervision_fee, 0, ',', '.') }}
                            <span class="block text-[10px] text-stone-500 font-sans">/ {{ $s->unit == 'm1' ? 'm¹' : 'm²' }}</span>
                        </td>

                        <td class="px-3.5 py-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200 whitespace-nowrap">
                                <i class="fas fa-puzzle-piece text-[10px] text-[#b55b48]"></i>
                                <span>{{ $s->components->count() }} Item</span>
                            </span>
                        </td>

                        <td class="px-4 py-4 text-center whitespace-nowrap">
                            <a href="{{ route('admin.estimator-pricing.edit', $s) }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-white bg-[#24211d] hover:bg-[#b55b48] transition-colors shadow-sm whitespace-nowrap">
                                <i class="fas fa-edit text-[10px]"></i>
                                <span>Kelola Tarif &amp; Add-on</span>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
