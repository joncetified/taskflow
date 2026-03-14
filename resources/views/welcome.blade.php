@extends('layouts.app')

@section('content')

@include('partials.header')

<div class="container">
    {{-- Dashboard Stats & Progress --}}
    @include('partials.stats')

    {{-- Main Content Grid --}}
    <section class="content-grid">
        {{-- Add/Edit Form --}}
        @include('partials.form')

        {{-- Task List Panel --}}
        <div class="list-panel">
            <div class="list-title">Daftar Tugas</div>
            @include('partials.filters')
            @include('partials.task-list')
        </div>
    </section>
</div>

{{-- Toast & Modal --}}
@include('partials.modals')

{{-- Inject tasks data from Laravel to JavaScript --}}
<script>
    window.__TASKFLOW_TASKS = {!! json_encode($tasks->map(function($task) {
        return [
            'id' => $task->id,
            'title' => $task->title,
            'description' => $task->description ?? '',
            'priority' => $task->priority,
            'category' => $task->category,
            'deadline' => $task->deadline?->format('Y-m-d'),
            'completed' => $task->completed,
            'is_pinned' => $task->is_pinned,
            'created_at' => $task->created_at->format('Y-m-d'),
            'comments' => $task->comments->map(function($c) {
                return [
                    'id' => $c->id,
                    'content' => $c->content,
                    'user_name' => $c->user?->name ?? 'Pengguna',
                    'created_at' => $c->created_at->diffForHumans(),
                ];
            })
        ];
    })) !!};
</script>

@endsection
