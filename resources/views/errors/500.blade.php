@extends('layouts.app')

@section('content')
<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--base);">
    <div style="text-align: center; max-width: 500px; padding: 40px; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
        <div style="font-size: 64px; margin-bottom: 20px;">🔥</div>
        <h1 style="color: white; font-size: 32px; font-weight: 700; margin-bottom: 12px;">500 - Kesalahan Server</h1>
        <p style="color: var(--ink-secondary); font-size: 16px; margin-bottom: 32px; line-height: 1.6;">
            Maaf, terjadi kesalahan tak terduga pada server kami. Silakan coba lagi nanti atau hubungi administrator sistem.
        </p>
        <div style="display: flex; justify-content: center; gap: 16px;">
            <button onclick="window.location.reload()" class="btn btn-primary" style="background: var(--brand); color: white; padding: 10px 24px; border: none; border-radius: 6px; font-weight: 500; text-decoration: none;">↻ Coba Lagi</button>
            <a href="{{ url('/') }}" class="btn btn-ghost" style="padding: 10px 24px; text-decoration: none;">Ke Beranda</a>
        </div>
    </div>
</div>
@endsection
