<?php

// ==== MODUL C: OBAT (Rifky) ====
// GET /api/obat               -> semua obat (JSON), bisa ?search=para
// GET /api/obat/{id}          -> 1 obat (JSON)

use App\Http\Controllers\Api\DrugApiController;
use Illuminate\Support\Facades\Route;

Route::get('/obat', [DrugApiController::class, 'index']);
Route::get('/obat/{drug}', [DrugApiController::class, 'show']);
