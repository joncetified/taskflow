@extends('layouts.app')

@section('content')

@include('partials.header')

<div class="container" style="display: flex; gap: 24px; padding-top: 24px; flex-wrap: wrap;">
    <div style="flex: 1; min-width: 320px;">
        <aside class="form-card" style="position: static;">
            <div class="form-title">
                <div class="logo-icon" style="width: 24px; height: 24px; font-size: 12px; margin-right: 8px;">👤</div>
                Informasi Profil
            </div>
            
            @if (session('status') === 'profile-updated')
                <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid var(--success); color: #6ee7b7; padding: 12px; border-radius: var(--radius-sm); margin-bottom: 16px; font-size: 13px;">
                    Profil berhasil diperbarui.
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')
                <div class="form-grid" style="grid-template-columns: 1fr;">
                    <div class="field">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus>
                    </div>

                    <div class="field">
                        <label for="email">Alamat Email</label>
                        <input type="email" id="email" value="{{ $user->email }}" disabled style="opacity: 0.7; cursor: not-allowed;">
                    </div>

                    <div class="btn-row" style="margin-top: 16px;">
                        <button type="submit" class="btn btn-primary">Simpan Profil</button>
                    </div>
                </div>
            </form>
        </aside>
    </div>

    <div style="flex: 1; min-width: 320px;">
        <aside class="form-card" style="position: static;">
            <div class="form-title">
                <div class="logo-icon" style="width: 24px; height: 24px; font-size: 12px; margin-right: 8px;">🔒</div>
                Ubah Kata Sandi
            </div>
            
            @if (session('status') === 'password-updated')
                <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid var(--success); color: #6ee7b7; padding: 12px; border-radius: var(--radius-sm); margin-bottom: 16px; font-size: 13px;">
                    Kata sandi berhasil diperbarui.
                </div>
            @elseif($errors->updatePassword->any())
                <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid var(--danger); color: #fca5a5; padding: 12px; border-radius: var(--radius-sm); margin-bottom: 16px; font-size: 13px;">
                    <ul>
                        @foreach ($errors->updatePassword->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.password.update') }}">
                @csrf
                @method('put')
                <div class="form-grid" style="grid-template-columns: 1fr;">
                    <div class="field">
                        <label for="current_password">Kata Sandi Saat Ini</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>

                    <div class="field">
                        <label for="password">Kata Sandi Baru</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <div class="btn-row" style="margin-top: 16px;">
                        <button type="submit" class="btn btn-primary">Ubah Kata Sandi</button>
                    </div>
                </div>
            </form>
        </aside>
    </div>
</div>

@endsection
