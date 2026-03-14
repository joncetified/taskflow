@extends('layouts.app')

@section('content')

@include('partials.header')

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="color: white; font-size: 24px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            Manajemen Pengguna
        </h2>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm">Kembali ke Dashboard</a>
        </div>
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

    @if($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger); color: var(--danger); padding: 12px 16px; margin-bottom: 24px; border-radius: 4px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
        <div class="card" style="padding: 24px; border-top: 4px solid var(--success);">
            <div style="font-size: 24px; margin-bottom: 12px;">EX</div>
            <h3 style="color: white; font-size: 16px; font-weight: 600; margin-bottom: 8px;">Export Data Pengguna</h3>
            <p style="color: var(--ink-muted); font-size: 13px; margin-bottom: 16px;">Unduh seluruh data pengguna ke dalam format Excel (.xlsx).</p>
            <a href="{{ route('admin.users.export') }}" class="btn btn-primary" style="display: inline-block; background: var(--success); color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 14px;">
                Export Akun ke Excel
            </a>
        </div>

        <div class="card" style="padding: 24px; border-top: 4px solid var(--warning);">
            <div style="font-size: 24px; margin-bottom: 12px;">IM</div>
            <h3 style="color: white; font-size: 16px; font-weight: 600; margin-bottom: 8px;">Import Data Pengguna</h3>
            <p style="color: var(--ink-muted); font-size: 13px; margin-bottom: 16px;">Unggah file Excel untuk menambahkan pengguna secara massal.</p>
            <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" style="display: flex; gap: 8px; align-items: center;">
                @csrf
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required style="color: var(--ink-secondary); font-size: 13px;">
                <button type="submit" class="btn" style="background: var(--warning); color: #000; font-weight: 600; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    Import
                </button>
            </form>
            <small style="color: var(--ink-secondary); font-size: 11px; margin-top: 8px; display: block;">Format: [Name] [Email] [Password] [Role: user/admin/manager/superadmin]</small>
        </div>
    </div>

    <div class="card" style="padding: 24px; overflow-x: auto;">
        <h3 style="color: white; font-size: 16px; font-weight: 600; margin-bottom: 16px;">Daftar Pengguna Sistem</h3>
        <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border); text-align: left;">
                    <th style="padding: 12px; color: var(--ink-muted);">ID</th>
                    <th style="padding: 12px; color: var(--ink-muted);">Nama</th>
                    <th style="padding: 12px; color: var(--ink-muted);">Email</th>
                    <th style="padding: 12px; color: var(--ink-muted);">Role</th>
                    <th style="padding: 12px; color: var(--ink-muted);">Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 12px; color: var(--ink-secondary);">{{ $user->id }}</td>
                    <td style="padding: 12px; color: white; font-weight: 500;">{{ $user->name }}</td>
                    <td style="padding: 12px; color: var(--ink-secondary);">{{ $user->email }}</td>
                    <td style="padding: 12px;">
                        @if($user->role === 'superadmin')
                            <span class="badge badge-priority-tinggi">Superadmin</span>
                        @elseif($user->role === 'admin')
                            <span class="badge badge-priority-sedang">Admin</span>
                        @elseif($user->role === 'manager')
                            <span class="badge badge-priority-rendah">Manager</span>
                        @else
                            <span class="badge badge-category">User Biasa</span>
                        @endif
                    </td>
                    <td style="padding: 12px; color: var(--ink-secondary);">{{ $user->created_at->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
