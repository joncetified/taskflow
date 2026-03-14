@extends('layouts.app')

@section('content')

@include('partials.header')

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="color: white; font-size: 24px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            🗑️ Recycle Bin (Data Terhapus)
        </h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm">← Kembali ke Dashboard</a>
    </div>

    @if(session('success'))
        <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: var(--success); padding: 12px 16px; margin-bottom: 24px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="list-panel">
        <div class="list-title" style="display: flex; align-items: center; gap: 10px;">
            <span class="logo-icon" style="width: 32px; height: 32px; font-size: 16px;">📂</span>
            Daftar Tugas yang Dihapus
        </div>
        
        <div class="task-list" style="margin-top: 16px;">
            @foreach($trashedTasks as $task)
            <div class="task-card" style="border-left-color: var(--danger)">
                <div class="task-head" style="align-items: flex-start;">
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <h3 class="task-card-title">{{ $task->title }}</h3>
                        <span style="font-size: 13px; color: var(--ink-muted);">Dibuat oleh: {{ $task->user->name ?? 'Unknown' }}</span>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <form action="{{ route('admin.trash.restore', $task->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm" style="background: var(--success); color: white; border: none;">Pulihkan</button>
                        </form>
                        <form action="{{ route('admin.trash.forceDelete', $task->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini secara permanen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus Permanen</button>
                        </form>
                    </div>
                </div>
                <div class="task-footer" style="margin-top: 12px;">
                    <div class="task-date">
                        Dihapus: {{ $task->deleted_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
            @endforeach
            
            @if($trashedTasks->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3>Recycle Bin kosong</h3>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
