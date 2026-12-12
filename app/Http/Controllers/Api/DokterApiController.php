<?php

// ==== MODUL B: DOKTER (Ryu) ====

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use Illuminate\Http\JsonResponse;

class DokterApiController extends Controller
{
    // GET /api/dokter
    public function index(): JsonResponse
    {
        $data = Dokter::orderBy('id')->get();

        return response()->json([
            'status' => 'success',
            'total'  => $data->count(),
            'data'   => $data,
        ]);
    }

    // GET /api/dokter/{id}  -> id tidak ada = 404 otomatis (Route Model Binding)
    public function show(Dokter $dokter): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data'   => $dokter,
        ]);
    }
}
