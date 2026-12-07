<?php

use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// Home → redirect ke laporan
Route::get('/', fn () => redirect('/laporan'));

// ── TUGAS P17: Modul Laporan Katalog Buku E-Perpustakaan ──────────────────────
Route::prefix('laporan')->group(function () {
    Route::get('/',       [LaporanController::class, 'index']);
    Route::get('/pdf',    [LaporanController::class, 'exportPdf']);
    Route::get('/excel',  [LaporanController::class, 'exportExcel']);
});
