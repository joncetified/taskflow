@extends('layouts.app')

@section('content')

@include('partials.header')

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="color: white; font-size: 24px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            ⚙️ Pengaturan Aplikasi
        </h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm">← Kembali ke Dashboard</a>
    </div>

    @if(session('success'))
        <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: var(--success); padding: 12px 16px; margin-bottom: 24px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger); color: var(--danger); padding: 12px 16px; margin-bottom: 24px; border-radius: 4px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="padding: 24px;">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="company_name" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Nama Perusahaan / Aplikasi</label>
                <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $setting->company_name) }}" class="form-control" style="width: 100%; padding: 10px; background: var(--surface); border: 1px solid var(--border); border-radius: 6px; color: white;">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="logo" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Logo (.jpg, .png)</label>
                @if($setting->logo)
                    <div style="margin-bottom: 10px;">
                        <img src="{{ Storage::url($setting->logo) }}" alt="Logo" style="max-height: 50px;">
                    </div>
                @endif
                <input type="file" name="logo" id="logo" class="form-control" style="width: 100%; padding: 10px; background: var(--surface); border: 1px solid var(--border); border-radius: 6px; color: white;">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="address" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Alamat</label>
                <textarea name="address" id="address" rows="3" class="form-control" style="width: 100%; padding: 10px; background: var(--surface); border: 1px solid var(--border); border-radius: 6px; color: white;">{{ old('address', $setting->address) }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="manager" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Nama Manajer / Pimpinan</label>
                <input type="text" name="manager" id="manager" value="{{ old('manager', $setting->manager) }}" class="form-control" style="width: 100%; padding: 10px; background: var(--surface); border: 1px solid var(--border); border-radius: 6px; color: white;">
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="contact_info" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Info Kontak (Email / No Telp)</label>
                <input type="text" name="contact_info" id="contact_info" value="{{ old('contact_info', $setting->contact_info) }}" class="form-control" style="width: 100%; padding: 10px; background: var(--surface); border: 1px solid var(--border); border-radius: 6px; color: white;">
            </div>

            <div class="form-group" style="margin-bottom: 32px; padding: 16px; background: rgba(88, 101, 242, 0.1); border-left: 4px solid #5865F2; border-radius: 4px;">
                <label for="discord_webhook_url" style="display: block; margin-bottom: 8px; color: #5865F2; font-weight: 600; font-size: 14px;">🤖 URL Webhook Discord (Opsional)</label>
                <p style="color: var(--ink-muted); font-size: 12px; margin-bottom: 12px;">URL ini digunakan untuk mengirimkan notifikasi otomatis ke server Discord Anda saat ada transaksi / log aktivitas baru.</p>
                <input type="url" name="discord_webhook_url" id="discord_webhook_url" value="{{ old('discord_webhook_url', $setting->discord_webhook_url) }}" placeholder="https://discord.com/api/webhooks/..." class="form-control" style="width: 100%; padding: 10px; background: var(--surface); border: 1px solid var(--border); border-radius: 6px; color: white;">
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary" style="background: var(--brand); color: white; padding: 10px 24px; border: none; border-radius: 6px; font-weight: 500; cursor: pointer;">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
