@extends('layouts.app')

@section('content')
<div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
    <aside class="form-card" style="width: 100%; max-width: 460px; position: static;">
        <div class="form-title" style="justify-content: center; font-size: 24px;">
            <div class="logo-icon" style="margin-right: 8px;">TF</div>
            Daftar TaskFlow
        </div>

        @if ($errors->any())
            <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid var(--danger); color: #fca5a5; padding: 12px; border-radius: var(--radius-sm); margin-bottom: 16px; font-size: 13px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <div class="form-grid" style="grid-template-columns: 1fr;">
                <div class="field">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
                </div>

                <div class="field">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="user@example.com" required>
                </div>

                <div class="field">
                    <label for="password">Kata Sandi (minimal 8 karakter)</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                </div>

                <div class="field" style="margin-bottom: 24px;">
                    <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                </div>

                @if(!app()->environment(['local', 'testing']))
                <div class="field" style="margin-bottom: 24px;">
                    <label for="captcha">Verifikasi Keamanan: <strong>{{ $math_captcha }}</strong></label>
                    <input type="text" id="captcha" name="captcha" placeholder="Hasil penjumlahan" required style="width: 100%; padding: 10px; background: var(--base); border: 1px solid var(--border); border-radius: 6px; color: white;">
                </div>
                @endif

                <div class="btn-row" style="margin-top: 16px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Buat Akun</button>
                </div>

                <div style="text-align: center; margin-top: 16px; font-size: 13px; color: var(--ink-muted);">
                    Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--brand-light); text-decoration: none; font-weight: 600;">Masuk di sini</a>
                </div>
            </div>
        </form>
    </aside>
</div>
@endsection
