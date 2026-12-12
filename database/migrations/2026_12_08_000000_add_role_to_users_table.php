<?php

// ==== BERSAMA (dipakai semua modul) ====
// Satu kolom role untuk semua modul: admin | staff | doctor | nurse | patient

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // default 'patient' = hak akses paling kecil
            $table->string('role', 20)->default('patient')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
