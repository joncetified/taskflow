@extends('layouts.app')

@section('content')

@include('partials.header')

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="color: white; font-size: 24px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            💽 Manajemen Database
        </h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm">← Kembali ke Dashboard</a>
    </div>

    @if(session('success'))
        <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: var(--success); padding: 12px 16px; margin-bottom: 24px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger); color: var(--danger); padding: 12px 16px; margin-bottom: 24px; border-radius: 4px;">
            {{ session('error') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
        <!-- Backup Section -->
        <div class="card" style="padding: 24px; border-top: 4px solid var(--brand);">
            <div style="font-size: 32px; margin-bottom: 16px;">💾</div>
            <h3 style="color: white; font-size: 18px; font-weight: 600; margin-bottom: 8px;">Backup Database</h3>
            <p style="color: var(--ink-muted); font-size: 14px; margin-bottom: 24px; line-height: 1.5;">
                Amankan data Anda dengan mengunduh salinan lengkap (dump file) dari keseluruhan database sistem. Langkah ini penting sebelum melakukan perubahan besar.
            </p>
            <form action="{{ route('admin.database.backup') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary" style="width: 100%; background: var(--brand); color: white; padding: 10px 16px; border: none; border-radius: 6px; font-weight: 500; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 8px;">
                    Unduh Backup (.sql)
                </button>
            </form>
        </div>

        <!-- Reset Section -->
        <div class="card" style="padding: 24px; border-top: 4px solid var(--danger);">
            <div style="font-size: 32px; margin-bottom: 16px;">⚠️</div>
            <h3 style="color: white; font-size: 18px; font-weight: 600; margin-bottom: 8px;">Reset / Format Database</h3>
            <p style="color: var(--ink-muted); font-size: 14px; margin-bottom: 24px; line-height: 1.5;">
                Menghapus <strong>seluruh data</strong> di dalam database dan mereset ke struktur awal (migrate:fresh). Hati-hati, aksi ini tidak dapat dibatalkan!
            </p>
            <form action="{{ route('admin.database.reset') }}" method="POST" onsubmit="return confirm('PERINGATAN KRITIS: Apakah Anda benar-benar yakin ingin MENGHAPUS SEMUA DATA sistem? Anda akan otomatis dikeluarkan dari sistem setelah proses ini selesai.');">
                @csrf
                <button type="submit" class="btn" style="width: 100%; background: transparent; color: var(--danger); border: 1px solid var(--danger); padding: 10px 16px; border-radius: 6px; font-weight: 500; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 8px;">
                    Reset & Format Ulang
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
