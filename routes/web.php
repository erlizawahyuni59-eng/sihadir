<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsensiController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('kelas', KelasController::class);

    Route::resource('siswa', SiswaController::class);

    // Rekapitulasi kehadiran
    Route::get('/rekap-absensi', [AbsensiController::class, 'rekap'])
        ->name('absensi.rekap');

    // Cetak rekapitulasi PDF
    Route::get('/cetak-rekap-absensi', [AbsensiController::class, 'cetakRekap'])
        ->name('absensi.rekap.pdf');

    Route::resource('absensi', AbsensiController::class);

    // Laporan absensi PDF
    Route::get('/laporan-absensi', [AbsensiController::class, 'laporan'])
        ->name('absensi.laporan');
});

require __DIR__.'/auth.php';