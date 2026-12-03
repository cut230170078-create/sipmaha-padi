<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

// ===================== LAPORAN SERANGAN & PENGENDALIAN =====================
Route::middleware('auth')->group(function () {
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
});
