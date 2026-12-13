<?php

// ==== MODUL C: OBAT (Rifky) ====

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DrugApiController extends Controller
{
    // GET /api/obat  (opsional ?search=nama_atau_kode)
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));

        $data = Drug::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where('drug_name', 'like', "%{$search}%")
                  ->orWhere('drug_code', 'like', "%{$search}%");
            })
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => 'success',
            'total'  => $data->count(),
            'data'   => $data,
        ]);
    }

    // GET /api/obat/{id}
    public function show(Drug $drug): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data'   => $drug,
        ]);
    }
}
