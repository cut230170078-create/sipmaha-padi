<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\ProfilController;

// ===================== AUTH =====================
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===================== AUTHENTICATED =====================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Laporan Serangan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/buat', [LaporanController::class, 'create'])->name('create');
        Route::post('/', [LaporanController::class, 'store'])->name('store');
        Route::get('/{laporan}', [LaporanController::class, 'show'])->name('show');
        Route::get('/{laporan}/edit', [LaporanController::class, 'edit'])->name('edit');
        Route::put('/{laporan}', [LaporanController::class, 'update'])->name('update');
        Route::delete('/{laporan}', [LaporanController::class, 'destroy'])->name('destroy');

        // Verifikasi (petugas/admin)
        Route::post('/{laporan}/verifikasi', [LaporanController::class, 'verifikasi'])->name('verifikasi');

        // Pengendalian
        Route::post('/{laporan}/pengendalian', [LaporanController::class, 'storePengendalian'])->name('pengendalian.store');
    });

    // Peta Sebaran
    Route::prefix('peta')->name('peta.')->group(function () {
        Route::get('/', [PetaController::class, 'index'])->name('index');
        Route::get('/data', [PetaController::class, 'data'])->name('data');
    });

    // Rekap & Ekspor
    Route::prefix('rekap')->name('rekap.')->group(function () {
        Route::get('/', [RekapController::class, 'index'])->name('index');
        Route::get('/pdf', [RekapController::class, 'exportPdf'])->name('pdf');
        Route::get('/excel', [RekapController::class, 'exportExcel'])->name('excel');
    });

    // ---- Admin/Petugas only ----
    Route::middleware('role:admin,petugas')->prefix('master')->name('master.')->group(function () {
        Route::get('/kecamatan', [MasterController::class, 'kecamatan'])->name('kecamatan');

        Route::get('/desa', [MasterController::class, 'desa'])->name('desa');
        Route::post('/desa', [MasterController::class, 'storeDesa'])->name('desa.store');
        Route::put('/desa/{desa}', [MasterController::class, 'updateDesa'])->name('desa.update');
        Route::delete('/desa/{desa}', [MasterController::class, 'destroyDesa'])->name('desa.destroy');

        Route::get('/hama', [MasterController::class, 'hama'])->name('hama');
        Route::post('/hama', [MasterController::class, 'storeHama'])->name('hama.store');
        Route::put('/hama/{jenisHama}', [MasterController::class, 'updateHama'])->name('hama.update');
        Route::delete('/hama/{jenisHama}', [MasterController::class, 'destroyHama'])->name('hama.destroy');

        Route::get('/musim-tanam', [MasterController::class, 'musimTanam'])->name('musim-tanam');
        Route::post('/musim-tanam', [MasterController::class, 'storeMusimTanam'])->name('musim-tanam.store');
        Route::put('/musim-tanam/{musimTanam}', [MasterController::class, 'updateMusimTanam'])->name('musim-tanam.update');
        Route::delete('/musim-tanam/{musimTanam}', [MasterController::class, 'destroyMusimTanam'])->name('musim-tanam.destroy');

        // API: desa by kecamatan
        Route::get('/api/desa/{kecamatan}', [MasterController::class, 'desaByKecamatan'])->name('api.desa');
    });

    // Versi tanpa prefix master untuk laporan (api untuk form)
    Route::get('/api/desa-by-kecamatan/{kecamatan}', [MasterController::class, 'desaByKecamatan'])->name('api.desa-by-kecamatan');

    // Profil
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    // ---- Admin only ----
    Route::middleware('role:admin')->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
});
