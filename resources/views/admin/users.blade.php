@extends('layouts.app')

@section('content')

@include('partials.header')

<div class="container">
    <div class="list-panel">
        <div class="list-title" style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="logo-icon" style="width: 32px; height: 32px; font-size: 16px;">👥</span>
                Manajemen Pengguna
            </div>
            <a href="{{ route('tasks.index') }}" class="btn btn-ghost btn-sm">← Kembali ke Tugas</a>
        </div>
        
        <div class="task-list" style="margin-top: 16px;">
            @foreach($users as $user)
            <div class="task-card" style="border-left-color: {{ $user->role === 'superadmin' ? 'var(--danger)' : 'var(--brand)' }}">
                <div class="task-head">
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <h3 class="task-card-title">{{ $user->name }}</h3>
                        <span style="font-size: 13px; color: var(--ink-muted);">{{ $user->email }}</span>
                    </div>
                    <div class="badge-row">
                        @if($user->role === 'superadmin')
                            <span class="badge badge-priority-tinggi">Superadmin</span>
                        @else
                            <span class="badge badge-category">Pengguna Biasa</span>
                        @endif
                        <span class="badge badge-priority-rendah">{{ $user->tasks_count }} Tugas</span>
                    </div>
                </div>
                <div class="task-footer">
                    <div class="task-date">
                        Bergabung: {{ $user->created_at->format('d M Y') }}
                    </div>
                </div>
            </div>
            @endforeach
            
            @if($users->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3>Belum ada pengguna</h3>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
