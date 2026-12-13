<?php

// ==== MODUL A: PASIEN (Livio) ====
// File ini sudah berada di dalam grup middleware 'auth' (lihat routes/web.php)

use App\Http\Controllers\PasienController;
use Illuminate\Support\Facades\Route;

// Semua role yang login pakai URL yang sama: /pasien
// Pasien melihat form tambah, role lain melihat daftar
Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');

// Admin, dokter, dan perawat boleh melihat detail dan mengubah data
Route::middleware('role:admin,doctor,nurse')->group(function () {
    Route::get('/pasien/{pasien}', [PasienController::class, 'show'])->name('pasien.show');
    Route::get('/pasien/{pasien}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
    Route::put('/pasien/{pasien}', [PasienController::class, 'update'])->name('pasien.update');
    Route::patch('/pasien/{pasien}', [PasienController::class, 'update']);
});

// Hanya admin yang boleh menghapus pasien
Route::middleware('role:admin')->group(function () {
    Route::delete('/pasien/{pasien}', [PasienController::class, 'destroy'])->name('pasien.destroy');
});
