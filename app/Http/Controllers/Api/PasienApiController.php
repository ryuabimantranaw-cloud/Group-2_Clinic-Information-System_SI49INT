<?php

// ==== MODUL A: PASIEN (Livio) ====

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\JsonResponse;

class PasienApiController extends Controller
{
    // GET /api/pasien
    public function index(): JsonResponse
    {
        $data = Pasien::orderBy('id')->get();

        return response()->json([
            'status' => 'success',
            'total'  => $data->count(),
            'data'   => $data,
        ]);
    }

    // GET /api/pasien/{id}
    public function show(Pasien $pasien): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data'   => $pasien,
        ]);
    }
}
