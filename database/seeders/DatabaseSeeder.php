<?php

// ==== BERSAMA (dipakai semua modul) ====

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /** Password semua akun: "password" */
    public function run(): void
    {
        foreach ([
            ['Admin Klinik',   'admin@klinik.test',   'admin'],
            ['Staf Klinik',    'staf@klinik.test',    'staff'],
            ['Dokter Klinik',  'dokter@klinik.test',  'doctor'],
            ['Perawat Klinik', 'perawat@klinik.test', 'nurse'],
            ['Pasien Klinik',  'pasien@klinik.test',  'patient'],
        ] as [$name, $email, $role]) {
            // forceFill: 'role' sengaja tidak masuk Fillable (aman dari mass assignment)
            User::firstOrNew(['email' => $email])->forceFill([
                'name'     => $name,
                'role'     => $role,
                'password' => Hash::make('password'),
            ])->save();
        }

        // Data contoh dari tiap modul
        $this->call([
            DokterSeeder::class,  // Modul B - Ryu
            DrugSeeder::class,    // Modul C - Rifky
            PasienSeeder::class,  // Modul A - Livio
        ]);
    }
}
