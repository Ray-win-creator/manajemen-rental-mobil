<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\StokMobilController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AdminController;

// Halaman utama
Route::get('/', function () {
    if (session()->has('user_id')) {
        return redirect('/dashboard');
    }
    return redirect('/login');
});

// Routes untuk autentikasi - TANPA MIDDLEWARE
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/register', [AuthController::class, 'showRegisterForm']);
Route::post('/register', [AuthController::class, 'register']);

// Routes yang memerlukan autentikasi - TANPA MIDDLEWARE
// Pengecekan autentikasi dilakukan di dalam controller
Route::get('/dashboard', [DashboardController::class, 'index']);

// Menggunakan resource routes untuk lebih efisien
Route::resource('mobils', MobilController::class);
Route::resource('stokmobils', StokMobilController::class);
Route::resource('transaksis', TransaksiController::class);
Route::resource('admins', AdminController::class);

// Route khusus untuk update status transaksi
Route::put('/transaksis/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksis.status');