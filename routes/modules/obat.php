<?php

// ==== MODUL C: OBAT (Rifky) ====
// File ini sudah berada di dalam grup middleware 'auth' (lihat routes/web.php)

use App\Http\Controllers\DrugController;
use Illuminate\Support\Facades\Route;

// semua user login boleh melihat daftar obat
Route::get('/drugs', [DrugController::class, 'index'])->name('drugs.index');

// hanya ADMIN yang boleh tambah / ubah / hapus
Route::middleware('role:admin')->group(function () {
    Route::resource('drugs', DrugController::class)->except(['index', 'show']);
});
