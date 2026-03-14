@extends('layouts.app')

@section('content')

@include('partials.header')

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="color: white; font-size: 24px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            Manajemen Keuangan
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

    @if($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger); color: var(--danger); padding: 12px 16px; margin-bottom: 24px; border-radius: 4px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px; align-items: flex-start;">
        <div class="card" style="padding: 24px;">
            <h3 style="color: white; font-size: 16px; font-weight: 600; margin-bottom: 16px;">Catat Transaksi Baru</h3>
            <form action="{{ route('admin.transactions.store') }}" method="POST">
                @csrf

                <div class="form-group" style="margin-bottom: 16px;">
                    <label for="type" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Jenis Transaksi</label>
                    <select name="type" id="type" required style="width: 100%; padding: 10px; background: var(--base); border: 1px solid var(--border); border-radius: 6px; color: white;">
                        <option value="income">Pemasukan</option>
                        <option value="expense">Pengeluaran</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label for="amount" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Jumlah (Rp)</label>
                    <input type="number" name="amount" id="amount" min="0" required placeholder="Contoh: 500000" style="width: 100%; padding: 10px; background: var(--base); border: 1px solid var(--border); border-radius: 6px; color: white;">
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label for="date" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Tanggal</label>
                    <input type="date" name="date" id="date" value="{{ date('Y-m-d') }}" required style="width: 100%; padding: 10px; background: var(--base); border: 1px solid var(--border); border-radius: 6px; color: white;">
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label for="description" style="display: block; margin-bottom: 8px; color: var(--ink-secondary); font-size: 14px;">Keterangan / Deskripsi</label>
                    <input type="text" name="description" id="description" required placeholder="Contoh: Pembayaran proyek X" style="width: 100%; padding: 10px; background: var(--base); border: 1px solid var(--border); border-radius: 6px; color: white;">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; background: var(--brand); color: white; padding: 10px 16px; border: none; border-radius: 6px; font-weight: 500; cursor: pointer;">
                    Simpan Transaksi
                </button>
            </form>
        </div>

        <div class="card" style="padding: 24px; overflow-x: auto;">
            <h3 style="color: white; font-size: 16px; font-weight: 600; margin-bottom: 16px;">Riwayat Transaksi</h3>
            <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border); text-align: left;">
                        <th style="padding: 12px; color: var(--ink-muted);">Tanggal</th>
                        <th style="padding: 12px; color: var(--ink-muted);">Keterangan</th>
                        <th style="padding: 12px; color: var(--ink-muted);">Nominal</th>
                        <th style="padding: 12px; color: var(--ink-muted);">Dicatat Oleh</th>
                        <th style="padding: 12px; color: var(--ink-muted); text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 12px; color: var(--ink-secondary);">{{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}</td>
                        <td style="padding: 12px; color: white;">
                            <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 6px; background: {{ $trx->type == 'income' ? 'var(--success)' : 'var(--danger)' }};"></span>
                            {{ $trx->description }}
                        </td>
                        <td style="padding: 12px; color: {{ $trx->type == 'income' ? 'var(--success)' : 'var(--danger)' }}; font-weight: 600;">
                            {{ $trx->type == 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                        <td style="padding: 12px; color: var(--ink-secondary);">{{ $trx->creator->name ?? 'Sistem' }}</td>
                        <td style="padding: 12px; text-align: right;">
                            <form action="{{ route('admin.transactions.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: transparent; border: none; color: var(--danger); cursor: pointer; font-size: 14px;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 24px; text-align: center; color: var(--ink-muted);">Belum ada data transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
