<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AgendaController;

// Redirect /admin ke /admin/dashboard
Route::middleware(['web', 'auth', 'admin', 'prevent_back_history'])->group(function () {

    Route::get('/admin', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Media Routes
        Route::prefix('media')->name('media.')->group(function () {
            Route::get('/', [MediaController::class, 'index'])->name('index');
            Route::get('/create', [MediaController::class, 'create'])->name('create');
            Route::post('/', [MediaController::class, 'store'])->name('store');
            Route::get('/{media}/edit', [MediaController::class, 'edit'])->name('edit');
            Route::put('/{media}', [MediaController::class, 'update'])->name('update');
            Route::delete('/{media}', [MediaController::class, 'destroy'])->name('destroy');
        });

        // Comment Management Routes
        Route::prefix('comments')->name('comments.')->group(function () {
            Route::get('/', [CommentController::class, 'index'])->name('index');
            Route::delete('/{comment}', [CommentController::class, 'destroy'])->name('destroy');
        });

        // Category Routes - Full CRUD
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('index');
            Route::get('/create', [CategoryController::class, 'create'])->name('create');
            Route::post('/', [CategoryController::class, 'store'])->name('store');
            Route::get('/search', [CategoryController::class, 'search'])->name('search');
            Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
            Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
            Route::patch('/{category}', [CategoryController::class, 'update'])->name('update.patch');
            Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
            Route::post('/{category}/restore', [CategoryController::class, 'restore'])->name('restore');
            Route::post('/bulk-delete', [CategoryController::class, 'bulkDelete'])->name('bulk-delete');
            Route::patch('/{category}/status', [CategoryController::class, 'changeStatus'])->name('change-status');
        });

        // User Routes - Monitoring & Management (DENGAN destroy untuk delete)
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create'); // TAMBAH INI
            Route::post('/', [UserController::class, 'store'])->name('store'); // TAMBAH INI
            Route::get('/export', [UserController::class, 'export'])->name('export');
            Route::get('/{user}', [UserController::class, 'show'])->name('show');
            Route::get('/{user}/activity', [UserController::class, 'getActivity'])->name('activity');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::post('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });
        // Agenda Routes - Full CRUD
        Route::resource('agendas', AgendaController::class);
    });
});
