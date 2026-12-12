<?php

// ==== MODUL B: DOKTER (Ryu) ====

namespace Database\Seeders;

use App\Models\Dokter;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_dokter' => 'Dr.001', 'nama_lengkap' => 'Andi Pratama', 'gelar' => 'Sp.PD', 'jenis_kelamin' => 'Male',
             'sip' => 'SIP-0001/2026', 'spesialisasi' => 'Internal Medicine', 'hari_praktik' => 'Monday,Wednesday,Friday',
             'email' => 'andi@klinik.test', 'telepon' => '081234567801'],
            ['kode_dokter' => 'Dr.002', 'nama_lengkap' => 'Siti Rahmawati', 'gelar' => 'Sp.A', 'jenis_kelamin' => 'Female',
             'sip' => 'SIP-0002/2026', 'spesialisasi' => 'Pediatrics', 'hari_praktik' => 'Tuesday,Thursday',
             'email' => 'siti@klinik.test', 'telepon' => '081234567802'],
        ];

        foreach ($data as $row) {
            Dokter::updateOrCreate(['kode_dokter' => $row['kode_dokter']], $row);
        }
    }
}
