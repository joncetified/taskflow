@extends('layouts.app')

@section('content')
<div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
    <aside class="form-card" style="width: 100%; max-width: 460px; position: static;">
        <div class="form-title" style="justify-content: center; font-size: 24px;">
            <div class="logo-icon" style="margin-right: 8px;">TF</div>
            TaskFlow Login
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

        <div style="background: rgba(99, 102, 241, 0.12); border: 1px solid rgba(129, 140, 248, 0.35); color: #c7d2fe; padding: 12px; border-radius: var(--radius-sm); margin-bottom: 18px; font-size: 12px; line-height: 1.6;">
            <strong>Akun demo lokal:</strong><br>
            superadmin: <code>admin@taskflow.test</code><br>
            admin: <code>admin.operasional@taskflow.test</code><br>
            manager: <code>manager@taskflow.test</code><br>
            user: <code>alya@taskflow.test</code><br>
            password semua akun: <code>password123</code>
        </div>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div class="form-grid" style="grid-template-columns: 1fr;">
                <div class="field">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="user@example.com" required autofocus>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                @if(!app()->environment(['local', 'testing']))
                <div class="field" style="margin-bottom: 24px;">
                    <label for="captcha">Verifikasi Keamanan: <strong>{{ $math_captcha }}</strong></label>
                    <input type="text" id="captcha" name="captcha" placeholder="Hasil penjumlahan" required style="width: 100%; padding: 10px; background: var(--base); border: 1px solid var(--border); border-radius: 6px; color: white;">
                </div>
                @endif

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <label style="display: flex; align-items: center; gap: 8px; color: var(--ink-secondary); font-size: 14px; cursor: pointer;">
                        <input type="checkbox" name="remember" id="remember" style="accent-color: var(--brand); cursor: pointer;">
                        Ingat Saya
                    </label>
                    <a href="{{ route('password.request') }}" style="color: var(--brand); text-decoration: none; font-size: 14px;">Lupa Password?</a>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; background: var(--brand); color: white; border: none; border-radius: 6px; font-weight: 500; cursor: pointer; margin-bottom: 16px;">
                    Masuk ke Sistem
                </button>

                <div style="text-align: center; margin-top: 16px; font-size: 13px; color: var(--ink-muted);">
                    Belum punya akun? <a href="{{ route('register') }}" style="color: var(--brand-light); text-decoration: none; font-weight: 600;">Daftar sekarang</a>
                </div>
            </div>
        </form>
    </aside>
</div>
@endsection
