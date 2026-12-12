<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Drug;
use App\Models\Pasien;

// ==== BERSAMA (dipakai semua modul) ====
// Halaman Home: ringkasan jumlah data dari tiap modul
class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'jumlahDokter' => Dokter::count(),
            'jumlahObat'   => Drug::count(),
            'jumlahPasien' => Pasien::count(),
        ]);
    }
}
