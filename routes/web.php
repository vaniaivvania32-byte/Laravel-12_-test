<?php

use App\Http\Controllers\AduanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AduanController::class, 'index'])->name('home');
Route::post('/aduan', [AduanController::class, 'store'])->name('aduan.store');
Route::get('/lacak', [AduanController::class, 'lacak'])->name('aduan.lacak');

// Sisi Pengelola (Admin & OPD)
Route::get('/admin/dashboard', [AduanController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/aduan/{id}/selesai', [AduanController::class, 'selesaikan'])->name('admin.selesai');