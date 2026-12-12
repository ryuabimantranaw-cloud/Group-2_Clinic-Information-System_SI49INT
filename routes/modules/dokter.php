<?php

// ==== MODUL B: DOKTER (Ryu) ====
// File ini sudah berada di dalam grup middleware 'auth' (lihat routes/web.php)

use App\Http\Controllers\DokterController;
use Illuminate\Support\Facades\Route;

// Semua user login boleh LIHAT data dokter
Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');

// AUTHORIZATION "role:admin" = ruang VIP: khusus admin
Route::middleware('role:admin')->group(function () {
    Route::delete('/dokter/reset', [DokterController::class, 'reset'])->name('dokter.reset');
    Route::resource('dokter', DokterController::class)->except(['index', 'show']);
});
