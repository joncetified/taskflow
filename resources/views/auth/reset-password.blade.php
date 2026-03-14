@extends('layouts.app')

@section('content')
<div class="auth-wrapper" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--base); padding: 20px;">
    <div class="auth-card" style="width: 100%; max-width: 420px; background: var(--surface); padding: 32px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid var(--border);">
        <div class="auth-header" style="text-align: center; margin-bottom: 32px;">
            <div class="logo-icon" style="font-size: 32px; margin-bottom: 12px;">🔒</div>
            <h2 style="color: white; font-size: 24px; font-weight: 600; margin-bottom: 8px;">Reset Password</h2>
            <p style="color: var(--ink-secondary); font-size: 14px;">Masukkan password baru Anda di bawah ini.</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="email" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ $email ?? old('email') }}" required autofocus class="form-control" style="width: 100%; padding: 10px; background: var(--base); border: 1px solid var(--border); border-radius: 6px; color: white;">
                @error('email')
                    <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="password" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Password Baru</label>
                <input type="password" name="password" id="password" required class="form-control" style="width: 100%; padding: 10px; background: var(--base); border: 1px solid var(--border); border-radius: 6px; color: white;">
                @error('password')
                    <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="password_confirmation" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required class="form-control" style="width: 100%; padding: 10px; background: var(--base); border: 1px solid var(--border); border-radius: 6px; color: white;">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; background: var(--brand); color: white; border: none; border-radius: 6px; font-weight: 500; cursor: pointer; margin-bottom: 16px;">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
