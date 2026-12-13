<?php

// ==== MODUL A: PASIEN (Livio) ====

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['no_rm' => 'RM-000001', 'nama' => 'Budi Santoso', 'nik' => '3273010101900001', 'tgl_lahir' => '1990-01-01',
             'jenis_kelamin' => 'Male', 'gol_darah' => 'O', 'no_hp' => '081298765401',
             'alamat' => 'Jl. Merdeka No. 10', 'kota' => 'Bandung',
             'darurat_nama' => 'Ani Santoso', 'darurat_hubungan' => 'Spouse', 'darurat_hp' => '081298765402'],
            ['no_rm' => 'RM-000002', 'nama' => 'Dewi Lestari', 'nik' => null, 'tgl_lahir' => '2001-07-15',
             'jenis_kelamin' => 'Female', 'gol_darah' => 'A', 'no_hp' => '081298765403',
             'alamat' => 'Jl. Sukajadi No. 5', 'kota' => 'Bandung',
             'darurat_nama' => 'Rina Lestari', 'darurat_hubungan' => 'Parent', 'darurat_hp' => '081298765404'],
        ];

        foreach ($data as $row) {
            Pasien::updateOrCreate(['no_rm' => $row['no_rm']], $row);
        }
    }
}
