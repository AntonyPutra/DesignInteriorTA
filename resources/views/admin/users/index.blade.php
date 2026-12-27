@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">

    {{-- Role Overview Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach($roles as $roleKey => $roleInfo)
        <a href="{{ route('admin.users.index', request('role') === $roleKey ? [] : ['role' => $roleKey]) }}"
           class="admin-panel p-5 transition-all hover:-translate-y-0.5 block"
           style="{{ request('role') === $roleKey ? 'border-color: var(--admin-accent); box-shadow: 0 8px 24px rgba(181,91,72,0.14);' : '' }}">
            <div class="flex items-center justify-between mb-2.5">
                <span class="admin-badge {{ $roleInfo['badge'] }}" data-i18n="admin.role.{{ $roleKey }}">{{ $roleInfo['label'] }}</span>
                <span class="text-xs font-bold" style="color: var(--admin-heading);">
                    {{ \App\Models\User::where('role', $roleKey)->count() }} <span data-i18n="admin.users_count_unit">akun</span>
                </span>
            </div>
            <p class="text-xs leading-relaxed" style="color: var(--admin-muted);" data-i18n="admin.role_desc.{{ $roleKey }}">{{ $roleInfo['description'] }}</p>
        </a>
        @endforeach
    </div>

    {{-- Users Table Panel --}}
    <div class="admin-panel">
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title" data-i18n="admin.nav_users">Daftar Akun Pengguna &amp; Divisi</h2>
                <p class="admin-panel-subtitle" data-i18n="admin.users_subtitle">Kelola akun login karyawan dan pembagian hak akses divisi operasional.</p>
            </div>
            <div class="admin-actions-cell">
                @if(request('role'))
                <a href="{{ route('admin.users.index') }}" class="admin-btn-secondary">
                    <i class="fas fa-times text-[10px]"></i>
                    <span data-i18n="admin.users_reset_filter">Reset Filter</span>
                </a>
                @endif
                <a href="{{ route('admin.users.create') }}" class="admin-btn-primary">
                    <i class="fas fa-user-plus text-[10px]"></i>
                    <span data-i18n="admin.users_add">Tambah Pengguna</span>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th data-i18n="admin.users_col_user">Pengguna</th>
                        <th data-i18n="admin.users_col_role">Divisi / Role</th>
                        <th class="text-center w-32" data-i18n="admin.col_status">Status</th>
                        <th class="w-40" data-i18n="admin.users_col_registered">Terdaftar</th>
                        <th class="text-right w-28" data-i18n="admin.col_action">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="admin-avatar-box">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="admin-cell-title flex items-center gap-2">
                                        <span>{{ $user->name }}</span>
                                        @if(Auth::id() === $user->id)
                                            <span class="admin-badge admin-badge-neutral text-[10px]" data-i18n="admin.users_you">Anda</span>
                                        @endif
                                    </div>
                                    <div class="admin-cell-sub truncate">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="admin-badge {{ $user->roleBadgeClass() }}" data-i18n="admin.role.{{ $user->role ?: 'super_admin' }}">
                                {{ $user->roleLabel() }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($user->is_active !== false)
                                <span class="admin-badge admin-badge-success" data-i18n="admin.users_active">Aktif</span>
                            @else
                                <span class="admin-badge admin-badge-neutral" data-i18n="admin.users_inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <span class="text-xs" style="color: var(--admin-muted);">
                                {{ $user->created_at?->format('d M Y') ?? '-' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="admin-actions-cell justify-end">
                                <a href="{{ route('admin.users.edit', $user) }}" class="admin-action-btn admin-action-edit" title="Edit Pengguna">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(Auth::id() !== $user->id)
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block"
                                      data-confirm="Apakah Anda yakin ingin menghapus akun &quot;{{ $user->name }}&quot;?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-action-btn admin-action-delete" title="Hapus Pengguna">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                @else
                                <span class="admin-action-btn admin-action-disabled" title="Akun sedang digunakan">
                                    <i class="fas fa-lock"></i>
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="admin-empty-state">
                                <i class="fas fa-users text-3xl mb-3 opacity-30"></i>
                                <h3 class="text-sm font-semibold mb-1" style="color: var(--admin-heading);" data-i18n="admin.users_empty_title">Belum Ada Pengguna</h3>
                                <p class="text-xs" style="color: var(--admin-muted);" data-i18n="admin.users_empty_desc">Tambahkan akun karyawan sesuai divisi operasional.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="admin-panel-footer">
            {{ $users->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
