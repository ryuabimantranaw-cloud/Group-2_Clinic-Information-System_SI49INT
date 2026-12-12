<?php

// ==== MODUL B: DOKTER (Ryu) ====
// GET /api/dokter        -> semua dokter (JSON)
// GET /api/dokter/{id}   -> 1 dokter (JSON)

use App\Http\Controllers\Api\DokterApiController;
use Illuminate\Support\Facades\Route;

Route::get('/dokter', [DokterApiController::class, 'index']);
Route::get('/dokter/{dokter}', [DokterApiController::class, 'show']);
