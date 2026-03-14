<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Models\Transaction;

class AdminController extends Controller
{
    /**
     * Display the analytics dashboard for the superadmin.
     */
    public function dashboard()
    {
        $users = User::withCount('tasks', 'comments')->orderBy('created_at', 'desc')->get();
        $totalTasks = \App\Models\Task::count();
        $completedTasks = \App\Models\Task::where('completed', true)->count();
        $totalComments = \App\Models\Comment::count();
        
        $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        $incomes = Transaction::where('type', 'income')->orderBy('date')->get(['amount', 'date']);
        $expenses = Transaction::where('type', 'expense')->orderBy('date')->get(['amount', 'date']);
        
        return view('admin.dashboard', compact('users', 'totalTasks', 'completedTasks', 'totalComments', 'completionRate', 'incomes', 'expenses'));
    }

    /**
     * Display the trashed tasks for the superadmin.
     */
    public function trash()
    {
        $trashedTasks = Task::onlyTrashed()->with('user')->orderBy('deleted_at', 'desc')->get();
        return view('admin.trash', compact('trashedTasks'));
    }

    /**
     * Restore a trashed task.
     */
    public function restore($id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $task->restore();
        
        return back()->with('success', 'Data berhasil dipulihkan.');
    }

    /**
     * Force delete a trashed task permanently.
     */
    public function forceDelete($id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $task->forceDelete();
        
        return back()->with('success', 'Data berhasil dihapus permanen.');
    }
}
