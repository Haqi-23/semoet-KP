<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PengaturanController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');

    Route::resource('kategoris', KategoriController::class)->except(['show']);
    Route::resource('menus', MenuController::class)->except(['show']);
    Route::resource('bahans', BahanController::class)->except(['show']);
    Route::post('bahans/{bahan}/masuk', [BahanController::class, 'storeMasuk'])->name('bahans.masuk');
    Route::post('bahans/{bahan}/keluar', [BahanController::class, 'storeKeluar'])->name('bahans.keluar');
    Route::get('pengguna', [PenggunaController::class, 'index'])->name('pengguna');

    Route::get('riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('profil', [ProfilController::class, 'index'])->name('profil');
    Route::post('profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
});
