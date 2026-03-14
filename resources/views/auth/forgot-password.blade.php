@extends('layouts.app')

@section('content')
<div class="auth-wrapper" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--base); padding: 20px;">
    <div class="auth-card" style="width: 100%; max-width: 420px; background: var(--surface); padding: 32px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid var(--border);">
        <div class="auth-header" style="text-align: center; margin-bottom: 32px;">
            <div class="logo-icon" style="font-size: 32px; margin-bottom: 12px;">🔑</div>
            <h2 style="color: white; font-size: 24px; font-weight: 600; margin-bottom: 8px;">Lupa Password?</h2>
            <p style="color: var(--ink-secondary); font-size: 14px;">Masukkan email Anda untuk menerima tautan reset password.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success" style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: var(--success); padding: 12px; border-radius: 4px; font-size: 13px; margin-bottom: 24px;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="email" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus class="form-control" style="width: 100%; padding: 10px; background: var(--base); border: 1px solid var(--border); border-radius: 6px; color: white;">
                @error('email')
                    <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; background: var(--brand); color: white; border: none; border-radius: 6px; font-weight: 500; cursor: pointer; margin-bottom: 16px;">
                Kirim Tautan Reset Password
            </button>
            
            <div style="text-align: center;">
                <a href="{{ route('login') }}" style="color: var(--ink-secondary); text-decoration: none; font-size: 14px;">← Kembali ke halaman Login</a>
            </div>
        </form>
    </div>
</div>
@endsection
