<?php

// ==== BERSAMA (dipakai semua modul) ====
// Semua URL di file ini otomatis diawali /api  (contoh: /api/dokter)
// Endpoint tiap anggota ada di folder routes/api/:
//   routes/api/pasien.php  -> Modul A (Livio)
//   routes/api/dokter.php  -> Modul B (Ryu)
//   routes/api/obat.php    -> Modul C (Rifky)

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'app'       => 'Healthy Outpatient Clinic API',
    'endpoints' => ['/api/pasien', '/api/dokter', '/api/obat'],
]));

require __DIR__.'/api/pasien.php';
require __DIR__.'/api/dokter.php';
require __DIR__.'/api/obat.php';
