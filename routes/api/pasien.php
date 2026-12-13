<?php

// ==== MODUL A: PASIEN (Livio) ====
// GET /api/pasien        -> semua pasien (JSON)
// GET /api/pasien/{id}   -> 1 pasien (JSON)

use App\Http\Controllers\Api\PasienApiController;
use Illuminate\Support\Facades\Route;

Route::get('/pasien', [PasienApiController::class, 'index']);
Route::get('/pasien/{pasien}', [PasienApiController::class, 'show']);
