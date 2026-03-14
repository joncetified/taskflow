<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    protected function authorizeTask(Task $task): void
    {
        if ($task->user_id !== Auth::id() && Auth::user()?->role !== 'superadmin') {
            abort(403, 'Anda tidak memiliki akses ke tugas ini.');
        }
    }

    /**
     * Show the main TaskFlow page.
     */
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())
            ->with(['comments' => function($query) {
                $query->orderBy('created_at', 'desc');
            }, 'comments.user'])
            ->orderBy('is_pinned', 'desc')
            ->orderBy('completed')
            ->orderByRaw("CASE priority WHEN 'tinggi' THEN 0 WHEN 'sedang' THEN 1 WHEN 'rendah' THEN 2 END")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('welcome', ['tasks' => $tasks]);
    }

    /**
     * Return dashboard statistics as JSON.
     */
    public function stats(): JsonResponse
    {
        $tasks = Task::where('user_id', Auth::id())->get();
        $total = $tasks->count();
        $done = $tasks->where('completed', true)->count();
        $pending = $total - $done;
        $overdue = $tasks->filter(function ($task) {
            return !$task->completed && $task->deadline && $task->deadline->lt(now()->startOfDay());
        })->count();

        $progress = $total > 0 ? round(($done / $total) * 100) : 0;

        return response()->json([
            'total' => $total,
            'done' => $done,
            'pending' => $pending,
            'overdue' => $overdue,
            'progress' => $progress,
        ]);
    }

    /**
     * Store a new task.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'priority' => 'required|in:tinggi,sedang,rendah',
            'category' => 'required|in:kerja,pribadi,belajar,lainnya',
            'deadline' => 'nullable|date',
        ]);

        $task = Task::create(array_merge($validated, ['user_id' => Auth::id()]));

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil ditambahkan!',
            'task' => $task,
        ], 201);
    }

    /**
     * Update an existing task.
     */
    public function update(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'priority' => 'required|in:tinggi,sedang,rendah',
            'category' => 'required|in:kerja,pribadi,belajar,lainnya',
            'deadline' => 'nullable|date',
        ]);

        $task->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil diperbarui!',
            'task' => $task->fresh(),
        ]);
    }

    /**
     * Toggle the completed status of a task.
     */
    public function toggleComplete(Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $task->update(['completed' => !$task->completed]);

        $message = $task->completed
            ? 'Tugas ditandai selesai!'
            : 'Tugas dibatalkan selesai.';

        return response()->json([
            'success' => true,
            'message' => $message,
            'task' => $task,
        ]);
    }

    /**
     * Delete a single task.
     */
    public function destroy(Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil dihapus!',
        ]);
    }

    /**
     * Toggle the pinned status of a specific task.
     */
    public function togglePin(Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $task->update(['is_pinned' => !$task->is_pinned]);

        return response()->json([
            'success' => true,
            'task' => $task
        ]);
    }

    /**
     * Delete all tasks.
     */
    public function destroyAll(): JsonResponse
    {
        $count = Task::where('user_id', Auth::id())->count();

        if ($count === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada tugas untuk dihapus.',
            ]);
        }

        Task::where('user_id', Auth::id())->delete();

        return response()->json([
            'success' => true,
            'message' => "Semua {$count} tugas berhasil dihapus!",
        ]);
    }
}
