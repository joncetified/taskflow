<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->middleware('guest')->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->middleware('guest')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('guest')->name('password.update');

// Email Verification Routes
Route::get('/email/verify', [AuthController::class, 'showVerifyNotice'])
    ->middleware('auth')
    ->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware(['auth', 'signed'])
    ->name('verification.verify');
Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');

// TaskFlow Protected Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Task Routes
    Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/stats', [TaskController::class, 'stats'])->name('tasks.stats');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggleComplete'])->name('tasks.toggle');
    Route::patch('/tasks/{task}/pin', [TaskController::class, 'togglePin'])->name('tasks.pin');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::delete('/tasks', [TaskController::class, 'destroyAll'])->name('tasks.destroyAll');
    
    // Comment Routes
    Route::post('/tasks/{task}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    
    // Admin and Management Routes
    Route::middleware('role')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        
        // Trash Management
        Route::get('/admin/trash', [AdminController::class, 'trash'])->name('admin.trash');
        Route::patch('/admin/trash/{id}/restore', [AdminController::class, 'restore'])->name('admin.trash.restore');
        Route::delete('/admin/trash/{id}/force', [AdminController::class, 'forceDelete'])->name('admin.trash.forceDelete');

        // Settings
        Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings');
        Route::post('/admin/settings', [SettingController::class, 'update'])->name('admin.settings.update');

        // Roles & Permissions
        Route::get('/admin/roles', [RoleController::class, 'index'])->name('admin.roles');
        Route::post('/admin/roles', [RoleController::class, 'update'])->name('admin.roles.update');

        // User Management
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
        Route::post('/admin/users/import', [UserController::class, 'import'])->name('admin.users.import');
        Route::get('/admin/users/export', [UserController::class, 'export'])->name('admin.users.export');

        // Database Management
        Route::get('/admin/database', [DatabaseController::class, 'index'])->name('admin.database');
        Route::post('/admin/database/backup', [DatabaseController::class, 'backup'])->name('admin.database.backup');
        Route::post('/admin/database/reset', [DatabaseController::class, 'reset'])->name('admin.database.reset');

        // Financial/Transactions Management
        Route::get('/admin/transactions', [TransactionController::class, 'index'])->name('admin.transactions');
        Route::post('/admin/transactions', [TransactionController::class, 'store'])->name('admin.transactions.store');
        Route::delete('/admin/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('admin.transactions.destroy');
    });
});

