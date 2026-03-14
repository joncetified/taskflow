@extends('layouts.app')

@section('content')
<div class="auth-wrapper" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--base); padding: 20px;">
    <div class="auth-card" style="width: 100%; max-width: 420px; background: var(--surface); padding: 32px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid var(--border);">
        <div class="auth-header" style="text-align: center; margin-bottom: 24px;">
            <div class="logo-icon" style="font-size: 32px; margin-bottom: 12px;">✉️</div>
            <h2 style="color: white; font-size: 24px; font-weight: 600; margin-bottom: 8px;">Verifikasi Email Anda</h2>
            <p style="color: var(--ink-secondary); font-size: 14px; line-height: 1.5;">
                Terima kasih telah mendaftar! Sebelum memulai, harap verifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirimkan kepada Anda.
            </p>
        </div>

        @if (session('message'))
            <div class="alert alert-success" style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: var(--success); padding: 12px; border-radius: 4px; font-size: 13px; margin-bottom: 24px;">
                {{ session('message') }}
            </div>
        @endif

        <div style="display: flex; flex-direction: column; gap: 16px;">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; background: var(--brand); color: white; border: none; border-radius: 6px; font-weight: 500; cursor: pointer;">
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-ghost" style="width: 100%; padding: 12px; background: transparent; color: var(--danger); border: 1px solid var(--border); border-radius: 6px; font-weight: 500; cursor: pointer;">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
