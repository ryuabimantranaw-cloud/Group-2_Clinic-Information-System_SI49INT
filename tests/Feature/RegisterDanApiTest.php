<?php

// ==== BERSAMA: tes Register & REST API ====
// Jalankan: php artisan test

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\Drug;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterDanApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_register_membuat_akun_pasien_lalu_login(): void
    {
        $this->get('/register')->assertOk()->assertSee('Create Account');

        $this->post('/register', [
            'name' => 'Pengguna Baru', 'email' => 'baru@klinik.test',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'role' => 'admin', // dicoba diselipkan, harus diabaikan
        ])->assertRedirect('/');

        $user = User::where('email', 'baru@klinik.test')->firstOrFail();
        $this->assertSame('patient', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_register_validasi(): void
    {
        $this->post('/register', [
            'name' => 'X', 'email' => 'admin@klinik.test',
            'password' => 'pendek', 'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_api_dokter(): void
    {
        $this->getJson('/api/dokter')->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('total', Dokter::count())
            ->assertJsonStructure(['data' => [['id', 'kode_dokter', 'nama_lengkap', 'spesialisasi']]]);

        $d = Dokter::first();
        $this->getJson("/api/dokter/{$d->id}")->assertOk()->assertJsonPath('data.kode_dokter', $d->kode_dokter);
        $this->getJson('/api/dokter/9999')->assertNotFound();
    }

    public function test_api_obat(): void
    {
        $this->getJson('/api/obat')->assertOk()->assertJsonPath('total', Drug::count());
        $this->getJson('/api/obat?search=Para')->assertOk()->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.drug_name', 'Paracetamol');

        $o = Drug::first();
        $this->getJson("/api/obat/{$o->id}")->assertOk()->assertJsonPath('data.drug_code', $o->drug_code);
    }

    public function test_api_pasien(): void
    {
        $this->getJson('/api/pasien')->assertOk()->assertJsonPath('total', Pasien::count());

        $p = Pasien::first();
        $this->getJson("/api/pasien/{$p->id}")->assertOk()->assertJsonPath('data.no_rm', $p->no_rm);
        $this->getJson('/api/pasien/9999')->assertNotFound()->assertHeader('content-type', 'application/json');
    }
}
