<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// Admin routes (no authentication required per system requirements)
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/faqs', [AdminController::class, 'faqs'])->name('admin.faqs');
    Route::get('/departments', [AdminController::class, 'departments'])->name('admin.departments');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
});
