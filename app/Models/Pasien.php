<?php

// ==== MODUL A: PASIEN (Livio) ====

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasiens';

    protected $fillable = [
        'no_rm',
        'nama',
        'nik',
        'tgl_lahir',
        'jenis_kelamin',
        'gol_darah',
        'no_hp',
        'alamat',
        'kota',
        'darurat_nama',
        'darurat_hubungan',
        'darurat_hp',
    ];
}