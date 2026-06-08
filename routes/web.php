<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route Auth (Hanya bisa diakses jika belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'processLogin']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'processRegister']);
});

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\MekanikController;
use App\Http\Controllers\PaddockController;
use App\Http\Controllers\JasaController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LaporanKomisiController;
use App\Http\Controllers\LaporanPendapatanController;

// Route Dashboard (Dilindungi, harus login dulu)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data Routes
    Route::resource('mekanik', MekanikController::class)->except(['create', 'show', 'edit']);
    Route::resource('paddock', PaddockController::class)->except(['create', 'show', 'edit']);
    Route::resource('jasa', JasaController::class)->except(['create', 'show', 'edit']);
    Route::resource('sparepart', SparepartController::class)->except(['create', 'show', 'edit']);
    Route::resource('pelanggan', PelangganController::class)->except(['create', 'edit']);

    // Transaksi Routes
    Route::resource('transaksi', TransaksiController::class);

    // Laporan Routes
    Route::get('laporan/komisi', [LaporanKomisiController::class, 'index'])->name('laporan.komisi');
    Route::get('laporan/pendapatan', [LaporanPendapatanController::class, 'index'])->name('laporan.pendapatan');
});
