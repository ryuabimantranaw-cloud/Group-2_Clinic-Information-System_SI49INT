<?php

// ==== BERSAMA (dipakai semua modul) ====
// Route tiap anggota ada di folder routes/modules/, jadi bisa diedit masing-masing:
//   routes/modules/dokter.php  -> Modul Dokter (Ryu)
//   routes/modules/obat.php    -> Modul Obat (Rifky)
//   routes/modules/pasien.php  -> Modul Pasien (Livio)

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Halaman login & register (hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

// MIDDLEWARE "auth" = satpam pintu masuk: wajib login
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    require __DIR__.'/modules/dokter.php';
    require __DIR__.'/modules/obat.php';
    require __DIR__.'/modules/pasien.php';
});

Route::get('/api/obat', function () {
    return \App\Models\Drug::all();
});

Route::get('/api/dokter', function () {
    return \App\Models\Dokter::all();
});

Route::get('/api/pasien', function () {
    return \App\Models\Pasien::all();
});