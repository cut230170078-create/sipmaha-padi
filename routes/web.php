<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\RekapController;

// ===================== MONITORING, PETA & REKAP =====================
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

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
});
