@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
<div class="space-y-6 max-w-4xl">

    <div class="admin-back-header">
        <a href="{{ route('admin.users.index') }}"
           class="admin-action-btn admin-action-gallery shrink-0"
           style="width: 40px; height: 40px; border-radius: 12px;"
           title="Kembali ke Daftar Pengguna">
            <i class="fas fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h2 class="font-display text-2xl font-bold leading-tight" style="color: var(--admin-heading);"><span data-i18n="admin.users_edit_prefix">Edit Pengguna:</span> {{ $user->name }}</h2>
            <p class="text-xs mt-0.5" style="color: var(--admin-muted);" data-i18n="admin.users_edit_subtitle">Perbarui informasi akun, divisi hak akses, status aktif, atau password.</p>
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-header" style="padding: 16px 24px;">
            <h3 class="admin-panel-title text-lg flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs"
                      style="background: rgba(181, 91, 72, 0.14); color: var(--admin-accent);">
                    <i class="fas fa-user-cog"></i>
                </span>
                <span data-i18n="admin.users_edit_card">Detail Akun &amp; Hak Akses</span>
            </h3>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="admin-label">
                        <span data-i18n="admin.users_label_name">Nama Lengkap</span> <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="admin-input @error('name') border-[#b55b48] @enderror">
                    @error('name')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="admin-label">
                        <span data-i18n="admin.users_label_email">Alamat Email</span> <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="admin-input @error('email') border-[#b55b48] @enderror">
                    @error('email')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="admin-label">
                        <span data-i18n="admin.users_label_role">Divisi / Hak Akses</span> <span style="color: var(--admin-accent);">*</span>
                    </label>
                    <select id="role" name="role" required class="admin-input @error('role') border-[#b55b48] @enderror">
                        @foreach($roles as $roleKey => $roleInfo)
                            <option value="{{ $roleKey }}" {{ old('role', $user->role ?: 'super_admin') === $roleKey ? 'selected' : '' }} data-i18n="admin.role.{{ $roleKey }}">
                                {{ $roleInfo['label'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-end pb-1">
                    <label class="admin-check-pill">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active !== false) ? 'checked' : '' }}>
                        <span class="admin-check-box">
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="3.5 8.5 6.5 11.5 12.5 4.5"></polyline>
                            </svg>
                        </span>
                        <span data-i18n="admin.users_label_active">Akun Aktif (Dapat Login)</span>
                    </label>
                </div>

                <div>
                    <label for="password" class="admin-label">
                        <span data-i18n="admin.users_label_new_pass">Password Baru</span> <span class="text-[11px] font-normal normal-case" style="color: var(--admin-muted);" data-i18n="admin.users_keep_pass">(kosongkan jika tidak diubah)</span>
                    </label>
                    <input type="password" id="password" name="password" minlength="8" placeholder="Minimal 8 karakter" data-i18n-placeholder="admin.users_ph_pass"
                           class="admin-input @error('password') border-[#b55b48] @enderror">
                    @error('password')
                        <p class="mt-1 text-xs font-medium" style="color: var(--admin-accent);">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="admin-label" data-i18n="admin.users_label_new_pass_confirm">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" placeholder="Ulangi password baru" data-i18n-placeholder="admin.users_ph_pass_confirm"
                           class="admin-input">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t" style="border-color: var(--admin-line);">
                <a href="{{ route('admin.users.index') }}" class="admin-btn-secondary" data-i18n="admin.confirm_cancel">Batal</a>
                <button type="submit" class="admin-btn-primary">
                    <i class="fas fa-save text-[11px]"></i>
                    <span data-i18n="admin.users_btn_update">Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
