<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// ==== BERSAMA (dipakai semua modul) ====
// 'role' sengaja TIDAK masuk Fillable (aman dari mass assignment),
// role diisi lewat seeder dengan forceFill().
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Daftar role yang dipakai di aplikasi => label tampilan */
    public const ROLES = [
        'admin'   => 'Admin',
        'staff'   => 'Staff',
        'doctor'  => 'Doctor',
        'nurse'   => 'Nurse',
        'patient' => 'Patient',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Contoh: $user->hasRole('admin', 'doctor') */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }
}
