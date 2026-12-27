@extends('layouts.admin')

@section('title', 'Detail Konsultasi')

@section('content')
<div class="space-y-6">

    {{-- Top Header Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="admin-back-header">
            <a href="{{ route('admin.consultations.index') }}"
               class="admin-action-btn admin-action-gallery shrink-0"
               style="width: 40px; height: 40px; border-radius: 12px;"
               title="Kembali ke Daftar Konsultasi">
                <i class="fas fa-arrow-left text-xs"></i>
            </a>
            <div>
                <h2 class="font-display text-2xl font-bold leading-tight" style="color: var(--admin-heading);">Detail Konsultasi</h2>
                <p class="text-xs mt-0.5" style="color: var(--admin-muted);">
                    Informasi lengkap pengajuan dari calon klien: <strong style="color: var(--admin-heading);">{{ $consultation->name }}</strong>
                </p>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="flex items-center gap-2.5">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $consultation->whatsapp) }}"
               target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 text-white text-xs font-semibold uppercase tracking-wider transition-all hover:opacity-90"
               style="background-color: #25D366; border-radius: 12px; box-shadow: 0 6px 16px rgba(37, 211, 102, 0.25);">
                <i class="fab fa-whatsapp text-sm"></i>
                <span>Chat Klien via WhatsApp</span>
            </a>
            <form action="{{ route('admin.consultations.destroy', $consultation) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus data konsultasi ini?">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="admin-action-btn admin-action-delete"
                        style="width: 40px; height: 40px; border-radius: 12px;"
                        title="Hapus Data Konsultasi">
                    <i class="fas fa-trash-alt text-xs"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Kolom Kiri: Detail Proyek & Klien --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Data Klien --}}
            <div class="admin-panel">
                <div class="admin-panel-header" style="padding: 16px 24px;">
                    <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                              style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                            <i class="fas fa-user"></i>
                        </span>
                        <span>Informasi Calon Klien</span>
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid sm:grid-cols-2 gap-y-5 gap-x-6">
                        <div>
                            <p class="admin-label mb-1">Nama Lengkap</p>
                            <p class="text-sm font-semibold" style="color: var(--admin-heading);">{{ $consultation->name }}</p>
                        </div>
                        <div>
                            <p class="admin-label mb-1">Waktu Pengajuan</p>
                            <p class="text-sm font-medium" style="color: var(--admin-heading);">{{ $consultation->created_at->format('d M Y, H:i') }} WIB</p>
                        </div>
                        <div>
                            <p class="admin-label mb-1">Nomor WhatsApp</p>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $consultation->whatsapp) }}"
                               target="_blank"
                               class="text-sm font-semibold inline-flex items-center gap-1.5 hover:underline"
                               style="color: #3d8240;">
                                <i class="fab fa-whatsapp"></i> {{ $consultation->whatsapp }}
                            </a>
                        </div>
                        <div>
                            <p class="admin-label mb-1">Alamat Email</p>
                            @if($consultation->email)
                                <a href="mailto:{{ $consultation->email }}" class="text-sm font-medium hover:underline" style="color: var(--admin-heading);">
                                    {{ $consultation->email }}
                                </a>
                            @else
                                <p class="text-sm italic" style="color: var(--admin-muted);">Tidak dicantumkan</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Data Proyek --}}
            <div class="admin-panel">
                <div class="admin-panel-header" style="padding: 16px 24px;">
                    <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                              style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                            <i class="fas fa-house-chimney"></i>
                        </span>
                        <span>Rincian Proyek &amp; Kebutuhan</span>
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid sm:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="sm:col-span-2">
                            <p class="admin-label mb-1">Lokasi Proyek</p>
                            <p class="text-sm font-medium flex items-center gap-2" style="color: var(--admin-heading);">
                                <i class="fas fa-map-marker-alt text-xs" style="color: var(--admin-accent);"></i>
                                <span>{{ $consultation->project_location }}</span>
                            </p>
                        </div>

                        <div class="sm:col-span-2" style="border-top: 1px solid var(--admin-line);"></div>

                        <div>
                            <p class="admin-label mb-1">Jenis Proyek</p>
                            <p class="text-sm font-semibold" style="color: var(--admin-heading);">{{ $consultation->project_type }}</p>
                        </div>
                        <div>
                            <p class="admin-label mb-1">Ruangan yang Dikerjakan</p>
                            <p class="text-sm font-semibold" style="color: var(--admin-heading);">{{ $consultation->room_type }}</p>
                        </div>
                        <div>
                            <p class="admin-label mb-1">Perkiraan Luas Area</p>
                            <p class="text-sm font-semibold" style="color: var(--admin-heading);">{{ $consultation->area_size }} m&sup2;</p>
                        </div>
                        <div>
                            <p class="admin-label mb-1">Gaya / Konsep Desain</p>
                            <p class="text-sm font-semibold" style="color: var(--admin-heading);">{{ $consultation->design_style ?? 'Belum ditentukan' }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="admin-label mb-1.5">Alokasi Anggaran (Budget)</p>
                            <span class="admin-badge admin-badge-warning">
                                {{ $consultation->estimated_budget ?? 'Belum ditentukan' }}
                            </span>
                        </div>

                        <div class="sm:col-span-2" style="border-top: 1px solid var(--admin-line);"></div>

                        <div class="sm:col-span-2">
                            <p class="admin-label mb-2">Pesan &amp; Catatan Tambahan Klien</p>
                            @if($consultation->message)
                                <div class="p-4 rounded-2xl text-xs leading-relaxed italic"
                                     style="background-color: var(--admin-paper-2); color: var(--admin-text); border: 1px solid var(--admin-line);">
                                    "{!! nl2br(e($consultation->message)) !!}"
                                </div>
                            @else
                                <p class="text-xs italic" style="color: var(--admin-muted);">Tidak ada catatan pesan tambahan dari klien.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Status & Dokumen --}}
        <div class="lg:col-span-1 space-y-6">

            {{-- Status Update --}}
            <div class="admin-panel">
                <div class="admin-panel-header" style="padding: 16px 24px;">
                    <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                              style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                            <i class="fas fa-tasks"></i>
                        </span>
                        <span>Perbarui Status</span>
                    </h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.consultations.update-status', $consultation) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-2.5">
                            @foreach([
                                'pending'   => ['Baru Masuk', 'rgba(181, 91, 72, 0.12)', 'rgba(181, 91, 72, 0.35)', 'var(--admin-accent)'],
                                'contacted' => ['Sudah Dihubungi', 'rgba(194, 132, 56, 0.12)', 'rgba(194, 132, 56, 0.35)', '#b87828'],
                                'scheduled' => ['Meeting / Survey Lokasi', 'rgba(124, 92, 160, 0.12)', 'rgba(124, 92, 160, 0.35)', '#8c6ab5'],
                                'finished'  => ['Deal (Proyek Berjalan)', 'rgba(61, 130, 64, 0.12)', 'rgba(61, 130, 64, 0.35)', '#3d8240'],
                                'cancelled' => ['Batal / Ditunda', 'var(--admin-paper-2)', 'var(--admin-line)', 'var(--admin-muted)'],
                            ] as $val => [$label, $bg, $border, $textColor])
                            @php $isActive = $consultation->status === $val; @endphp
                            <label class="flex items-center p-3 rounded-xl cursor-pointer transition-all"
                                   style="border: 1px solid {{ $isActive ? $border : 'var(--admin-line)' }}; background-color: {{ $isActive ? $bg : 'transparent' }}; color: {{ $isActive ? $textColor : 'var(--admin-text)' }};">
                                <input type="radio"
                                       name="status"
                                       value="{{ $val }}"
                                       class="h-4 w-4 accent-[#b55b48]"
                                       {{ $isActive ? 'checked' : '' }}>
                                <span class="ml-3 text-xs {{ $isActive ? 'font-semibold' : 'font-medium' }} tracking-tight">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>

                        <button type="submit" class="admin-btn-primary w-full justify-center mt-5">
                            <i class="fas fa-save text-[11px]"></i>
                            <span>Simpan Status</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Referensi Dokumen --}}
            <div class="admin-panel">
                <div class="admin-panel-header" style="padding: 16px 24px;">
                    <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                              style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                            <i class="fas fa-paperclip"></i>
                        </span>
                        <span>Berkas Referensi</span>
                    </h3>
                </div>
                <div class="p-6 text-center">
                    @if($consultation->reference_file && Storage::disk('public')->exists($consultation->reference_file))
                        @php
                            $refUrl  = Storage::url($consultation->reference_file);
                            $refName = basename($consultation->reference_file);
                            $refExt  = strtolower(pathinfo($refName, PATHINFO_EXTENSION));
                            $isImage = in_array($refExt, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                            $refSizeKB = round(Storage::disk('public')->size($consultation->reference_file) / 1024, 1);
                            $refSizeLabel = $refSizeKB >= 1024 ? round($refSizeKB / 1024, 2) . ' MB' : $refSizeKB . ' KB';
                        @endphp

                        @if($isImage)
                            <a href="{{ $refUrl }}" target="_blank" rel="noopener noreferrer"
                               class="block mb-4 rounded-xl overflow-hidden border group relative"
                               style="border-color: var(--admin-line); background-color: var(--admin-paper-2);"
                               title="Klik untuk memperbesar gambar">
                                <img src="{{ $refUrl }}"
                                     alt="Berkas Referensi {{ $consultation->name }}"
                                     class="w-full max-h-56 object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                <span class="absolute bottom-2 right-2 px-2.5 py-1 rounded-lg text-[10px] font-semibold uppercase tracking-wider text-white"
                                      style="background: rgba(24, 19, 15, 0.72); backdrop-filter: blur(4px);">
                                    <i class="fas fa-expand-alt mr-1"></i> Perbesar
                                </span>
                            </a>
                        @else
                            <div class="admin-icon-box mx-auto mb-3" style="width: 52px; height: 52px; border-radius: 16px;">
                                <i class="fas {{ $refExt === 'pdf' ? 'fa-file-pdf' : 'fa-file-alt' }} text-lg"></i>
                            </div>
                        @endif

                        <p class="text-sm font-semibold mb-0.5 truncate" style="color: var(--admin-heading);" title="{{ $refName }}">
                            {{ $refName }}
                        </p>
                        <p class="text-xs mb-4" style="color: var(--admin-muted);">
                            {{ strtoupper($refExt) }} &middot; {{ $refSizeLabel }}
                        </p>

                        <div class="grid grid-cols-2 gap-2.5">
                            <a href="{{ $refUrl }}" target="_blank" rel="noopener noreferrer" class="admin-btn-secondary justify-center">
                                <i class="fas fa-external-link-alt text-[11px]"></i>
                                <span>Lihat</span>
                            </a>
                            <a href="{{ $refUrl }}" download="{{ $refName }}" class="admin-btn-primary justify-center">
                                <i class="fas fa-download text-[11px]"></i>
                                <span>Unduh</span>
                            </a>
                        </div>
                    @else
                        <div class="w-13 h-13 rounded-2xl flex items-center justify-center mx-auto mb-3"
                             style="width: 52px; height: 52px; background-color: var(--admin-paper-2); border: 1px solid var(--admin-line); color: var(--admin-muted);">
                            <i class="fas fa-file-slash text-lg opacity-60"></i>
                        </div>
                        <p class="text-xs" style="color: var(--admin-muted);">Klien tidak mengunggah berkas lampiran referensi.</p>
                    @endif
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
