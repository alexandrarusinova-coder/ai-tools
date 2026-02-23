<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminActivityLogController;
use App\Http\Controllers\AdminToolController;

Auth::routes();

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/two-factor', [TwoFactorController::class, 'index'])->name('two-factor.index');
    Route::post('/two-factor', [TwoFactorController::class, 'store'])->name('two-factor.store');

    Route::middleware('twofactor')->group(function () {
        Route::get('/home', [HomeController::class, 'index'])->name('home');
        Route::get('/profile', fn () => view('profile'))->name('profile');
        Route::get('/add-tool', fn () => view('add_tool'));
        Route::post('/add-tool', [ToolController::class, 'storeFromWeb']);
        Route::get('/add-tool/thanks', fn () => view('tool_submitted'))->name('tool.submitted');
        Route::get('/tools/{tool}/edit', [ToolController::class, 'edit'])->name('tools.edit');
        Route::put('/tools/{tool}', [ToolController::class, 'update'])->name('tools.update');
        Route::delete('/tools/{tool}', [ToolController::class, 'destroy'])->name('tools.destroy');

        Route::get('/admin/tools', [AdminToolController::class, 'index'])->name('admin.tools');
        Route::post('/admin/tools/{tool}/approve', [AdminToolController::class, 'approve'])->name('admin.tools.approve');
        Route::post('/admin/tools/{tool}/reject', [AdminToolController::class, 'reject'])->name('admin.tools.reject');

        Route::get('/admin/activity-logs', [AdminActivityLogController::class, 'index'])->name('admin.activity_logs');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
    });
});