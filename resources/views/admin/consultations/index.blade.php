@extends('layouts.admin')

@section('title', 'Daftar Konsultasi')

@section('content')
<div class="admin-panel">

    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title" data-i18n="admin.nav_consultations">Manajemen Pengajuan Konsultasi</h2>
            <p class="admin-panel-subtitle">Daftar calon klien yang mengirimkan formulir konsultasi desain &amp; renovasi dari website.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th class="w-32">Tanggal Masuk</th>
                    <th>Data Klien</th>
                    <th>Kebutuhan Proyek</th>
                    <th class="text-center">Status</th>
                    <th class="text-right w-24">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultations as $consultation)
                <tr class="{{ $consultation->status === 'pending' ? 'is-highlight' : '' }}">
                    <td>
                        <div class="admin-cell-title text-xs">{{ $consultation->created_at->format('d M Y') }}</div>
                        <div class="text-[10px] mt-0.5" style="color: var(--admin-muted);">{{ $consultation->created_at->format('H:i') }} WIB</div>
                    </td>
                    <td>
                        <div class="admin-cell-title">{{ $consultation->name }}</div>
                        <div class="flex flex-col gap-1 mt-1">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $consultation->whatsapp) }}" target="_blank" class="text-xs flex items-center gap-1.5 w-fit font-medium hover:underline" style="color: #3d8240;">
                                <i class="fab fa-whatsapp"></i> {{ $consultation->whatsapp }}
                            </a>
                            @if($consultation->email)
                            <a href="mailto:{{ $consultation->email }}" class="text-[11px] flex items-center gap-1.5 w-fit hover:underline" style="color: var(--admin-muted);">
                                <i class="fas fa-envelope text-[10px]"></i> {{ Str::limit($consultation->email, 22) }}
                            </a>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="admin-cell-title text-xs">{{ $consultation->project_type }} &middot; {{ $consultation->room_type }}</div>
                        <div class="admin-cell-sub flex items-center gap-1.5 mt-0.5 flex-wrap">
                            <i class="fas fa-map-marker-alt text-[10px]" style="color: var(--admin-accent);"></i>
                            <span>{{ Str::limit($consultation->project_location, 30) }}</span>
                            @if($consultation->reference_file)
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium"
                                      style="background: rgba(181, 91, 72, 0.12); color: var(--admin-accent);"
                                      title="Klien melampirkan berkas referensi">
                                    <i class="fas fa-paperclip text-[9px]"></i> Lampiran
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="text-center">
                        @if($consultation->status === 'pending')
                            <span class="admin-badge admin-badge-accent">
                                <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: var(--admin-accent);"></span> Baru
                            </span>
                        @elseif($consultation->status === 'contacted')
                            <span class="admin-badge admin-badge-warning">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #c28438;"></span> Dihubungi
                            </span>
                        @elseif($consultation->status === 'scheduled')
                            <span class="admin-badge admin-badge-purple">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #8c6ab5;"></span> Meeting / Survey
                            </span>
                        @elseif($consultation->status === 'finished')
                            <span class="admin-badge admin-badge-success">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #3d8240;"></span> Deal
                            </span>
                        @elseif($consultation->status === 'cancelled')
                            <span class="admin-badge admin-badge-neutral">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--admin-muted);"></span> Batal
                            </span>
                        @endif
                    </td>
                    <td class="text-right">
                        <div class="admin-actions-cell justify-end">
                            <a href="{{ route('admin.consultations.show', $consultation) }}" class="admin-action-btn admin-action-edit" title="Lihat Detail & Proses">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="admin-empty-state">
                            <i class="fas fa-comment-dots text-3xl mb-3 opacity-30"></i>
                            <h3 class="text-sm font-semibold mb-1" style="color: var(--admin-heading);">Belum Ada Pengajuan Konsultasi</h3>
                            <p class="text-xs" style="color: var(--admin-muted);">Form konsultasi yang disubmit pengunjung akan otomatis tercatat di sini.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($consultations->hasPages())
    <div class="admin-panel-footer">
        {{ $consultations->links() }}
    </div>
    @endif

</div>
@endsection
