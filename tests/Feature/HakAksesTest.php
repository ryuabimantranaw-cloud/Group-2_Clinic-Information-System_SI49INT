<?php

// ==== BERSAMA: tes hak akses semua modul ====
// Jalankan: php artisan test

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\Drug;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HakAksesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function login(string $email): User
    {
        $user = User::where('email', $email)->firstOrFail();
        $this->actingAs($user);
        return $user;
    }

    public function test_login_dan_logout(): void
    {
        $this->get('/login')->assertOk()->assertSee('Login');

        $this->post('/login', ['email' => 'admin@klinik.test', 'password' => 'password'])
            ->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Patients')->assertSee('Doctors')->assertSee('Medicines');

        $this->post('/logout')->assertRedirect('/login');
        $this->get('/')->assertRedirect('/login');
    }

    public function test_login_salah(): void
    {
        $this->post('/login', ['email' => 'admin@klinik.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
    }

    public function test_tamu_tidak_bisa_buka_modul(): void
    {
        foreach (['/dokter', '/drugs', '/pasien', '/dokter/create', '/drugs/create'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_admin_bisa_semua_halaman(): void
    {
        $this->login('admin@klinik.test');
        $dokter = Dokter::first();
        $obat = Drug::first();
        $pasien = Pasien::first();

        foreach ([
            '/', '/dokter', '/dokter/create', "/dokter/{$dokter->id}/edit",
            '/drugs', '/drugs/create', "/drugs/{$obat->id}/edit", '/drugs?search=para',
            '/pasien', '/pasien?tambah=1', "/pasien/{$pasien->id}", "/pasien/{$pasien->id}/edit",
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_crud_dokter_ryu(): void
    {
        $this->login('admin@klinik.test');

        $this->post('/dokter', [
            'kode_dokter' => 'Dr.099', 'nama_lengkap' => 'Uji Coba', 'jenis_kelamin' => 'Male',
            'sip' => 'SIP-99', 'spesialisasi' => 'Dermatology', 'hari_praktik' => ['Monday', 'Wednesday'],
            'telepon' => '0811',
        ])->assertRedirect('/dokter')->assertSessionHas('pesan');
        $baru = Dokter::where('kode_dokter', 'Dr.099')->firstOrFail();
        $this->assertSame('Monday,Wednesday', $baru->hari_praktik);

        $this->put("/dokter/{$baru->id}", [
            'kode_dokter' => 'Dr.099', 'nama_lengkap' => 'Uji Diubah', 'jenis_kelamin' => 'Male',
            'sip' => 'SIP-99', 'spesialisasi' => 'Dermatology', 'telepon' => '0811',
        ])->assertRedirect('/dokter');
        $this->assertSame('Uji Diubah', $baru->fresh()->nama_lengkap);

        $this->delete("/dokter/{$baru->id}")->assertRedirect('/dokter');
        $this->assertNull(Dokter::find($baru->id));

        $this->delete('/dokter/reset')->assertRedirect('/dokter');
        $this->assertSame(0, Dokter::count());
    }

    public function test_crud_obat_rifky(): void
    {
        $this->login('admin@klinik.test');

        $this->post('/drugs', [
            'drug_code' => 'DRG-099', 'drug_name' => 'Ibuprofen', 'dosage' => '400mg', 'category' => 'Analgesik',
            'preparation_form' => 'Tablet', 'manufacturer' => 'PT. Uji', 'stock' => 10, 'unit' => 'Tablet',
            'price' => 2000, 'expiry_date' => '2029-01-01',
        ])->assertRedirect('/drugs')->assertSessionHas('success');
        $obat = Drug::where('drug_code', 'DRG-099')->firstOrFail();

        $this->get('/drugs?search=Ibu')->assertOk()->assertSee('Ibuprofen')->assertDontSee('Amoxicillin');

        $this->delete("/drugs/{$obat->id}")->assertRedirect('/drugs');
        $this->assertNull(Drug::find($obat->id));
    }

    public function test_crud_pasien_livio(): void
    {
        $this->login('admin@klinik.test');

        $data = [
            'no_rm' => 'RM-000099', 'nama' => 'Pasien Uji', 'tgl_lahir' => '2000-02-02',
            'jenis_kelamin' => 'Female', 'gol_darah' => 'B', 'no_hp' => '0812', 'alamat' => 'Jl. Uji',
            'kota' => 'Bandung', 'darurat_nama' => 'Keluarga', 'darurat_hubungan' => 'Sibling', 'darurat_hp' => '0813',
        ];
        $this->post('/pasien', $data)->assertRedirect('/pasien')->assertSessionHas('success');
        $pasien = Pasien::where('no_rm', 'RM-000099')->firstOrFail();

        $this->put("/pasien/{$pasien->id}", array_merge($data, ['nama' => 'Pasien Diubah']))->assertRedirect('/pasien');
        $this->assertSame('Pasien Diubah', $pasien->fresh()->nama);

        $this->delete("/pasien/{$pasien->id}")->assertRedirect('/pasien');
        $this->assertNull(Pasien::find($pasien->id));
    }

    public function test_staf_hanya_lihat_dokter_dan_obat(): void
    {
        $this->login('staf@klinik.test');

        $this->get('/dokter')->assertOk()->assertSee('View only')->assertDontSee('+ Add Doctor');
        $this->get('/drugs')->assertOk()->assertDontSee('+ Add Medicine');

        $this->get('/dokter/create')->assertRedirect('/')->assertSessionHas('error');
        $this->get('/drugs/create')->assertRedirect('/')->assertSessionHas('error');
        $this->delete('/dokter/reset')->assertRedirect('/');
        $this->assertSame(2, Dokter::count());

        // pesan merah muncul di halaman tujuan
        $this->get('/drugs/create');
        $this->get('/')->assertSee('Access denied!');
    }

    public function test_dokter_perawat_boleh_ubah_pasien_tapi_tidak_hapus(): void
    {
        $pasien = Pasien::first();

        foreach (['dokter@klinik.test', 'perawat@klinik.test'] as $email) {
            $this->login($email);
            $this->get('/pasien')->assertOk()->assertSee('+ Add Patient')->assertDontSee('>Delete<', false);
            $this->get("/pasien/{$pasien->id}/edit")->assertOk();
            $this->delete("/pasien/{$pasien->id}")->assertRedirect('/')->assertSessionHas('error');
        }
        $this->assertNotNull($pasien->fresh());
    }

    public function test_pasien_hanya_dapat_form_pendaftaran(): void
    {
        $this->login('pasien@klinik.test');
        $pasien = Pasien::first();

        $this->get('/pasien')->assertOk()->assertSee('Patient Registration Form');
        $this->get("/pasien/{$pasien->id}")->assertRedirect('/');
        $this->get("/pasien/{$pasien->id}/edit")->assertRedirect('/');
        $this->get('/dokter/create')->assertRedirect('/');
    }
}
