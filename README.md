# Healthy Outpatient Clinic – Sistem Informasi Klinik Rawat Jalan (Tim B)

Gabungan tiga modul individu menjadi **satu web Laravel 13**, **satu database (`klinik_sehat`)**, dengan **satu login** dan **tampilan seragam** (gaya modul Dokter).

| Modul | Fitur | Pemilik |
|---|---|---|
| A – Pasien | Data profil pasien, No. RM, domisili, kontak darurat | Livio |
| B – Dokter | Data master dokter, No. SIP, spesialisasi, hari praktik | Ryu |
| C – Obat | Katalog obat, kategori, bentuk sediaan, produsen, stok, harga | Rifky |

---

## Pembagian file (siapa mengedit apa)

Setiap file diberi komentar di baris atas: `MODUL A`, `MODUL B`, `MODUL C`, atau `BERSAMA`.
**Edit hanya file modul sendiri.** File `BERSAMA` diubah setelah diskusi tim.

### Modul A – Pasien (Livio)
```
routes/modules/pasien.php
routes/api/pasien.php                       (REST API)
app/Http/Controllers/Api/PasienApiController.php
app/Http/Controllers/PasienController.php
app/Models/Pasien.php
database/migrations/2026_10_25_190220_create_pasiens_table.php
database/seeders/PasienSeeder.php
resources/views/pasien/   (index, create, edit, show, _form)
```

### Modul B – Dokter (Ryu)
```
routes/modules/dokter.php
routes/api/dokter.php                       (REST API)
app/Http/Controllers/Api/DokterApiController.php
app/Http/Controllers/DokterController.php
app/Models/Dokter.php
database/migrations/2026_11_13_114847_create_dokters_table.php
database/seeders/DokterSeeder.php
resources/views/dokter/   (index, form)
```

### Modul C – Obat (Rifky)
```
routes/modules/obat.php
routes/api/obat.php                         (REST API)
app/Http/Controllers/Api/DrugApiController.php
app/Http/Controllers/DrugController.php
app/Models/Drug.php
database/migrations/2026_10_12_000000_create_drugs_table.php
database/seeders/DrugSeeder.php
resources/views/drugs/    (index, form)
```

### BERSAMA (dipakai semua modul)
```
routes/web.php                         login, register, logout, dashboard + memanggil 3 file route modul
routes/api.php                         memanggil 3 file route API (URL diawali /api)
bootstrap/app.php                      pendaftaran alias middleware 'role' + route API
public/bootstrap/                      Bootstrap 5.3 (lokal, tidak perlu internet)
resources/views/auth/register.blade.php
app/Http/Middleware/CekRole.php        satu middleware role untuk semua modul
app/Http/Controllers/AuthController.php
app/Http/Controllers/DashboardController.php
app/Models/User.php                    daftar role + isAdmin() + hasRole()
database/migrations/2026_12_08_000000_add_role_to_users_table.php
database/seeders/DatabaseSeeder.php    akun 5 role + memanggil seeder tiap modul
resources/views/layout.blade.php       navbar + notifikasi
resources/views/dashboard.blade.php
resources/views/auth/login.blade.php
public/css/tampilan.css
tests/Feature/HakAksesTest.php
```

---

## Role & hak akses

Satu kolom `role` di tabel `users`. Middleware `role` (`CekRole.php`) menolak akses dengan
pesan merah **"Akses ditolak!"** dan mengarahkan ke Home.

| Aksi | Admin | Staf | Dokter | Perawat | Pasien |
|---|:-:|:-:|:-:|:-:|:-:|
| Lihat data dokter / obat | ✓ | ✓ | ✓ | ✓ | ✓ |
| Tambah / edit / hapus / reset dokter | ✓ | – | – | – | – |
| Tambah / edit / hapus obat | ✓ | – | – | – | – |
| Lihat daftar pasien | ✓ | ✓ | ✓ | ✓ | – (langsung dapat form daftar) |
| Tambah pasien | ✓ | – | ✓ | ✓ | ✓ (daftar diri) |
| Detail & edit pasien | ✓ | – | ✓ | ✓ | – |
| Hapus pasien | ✓ | – | – | – | – |

Akun contoh (password semua: `password`):
`admin@klinik.test`, `staf@klinik.test`, `dokter@klinik.test`, `perawat@klinik.test`, `pasien@klinik.test`

---

## Register

Halaman `/register` untuk membuat akun baru. Akun baru **selalu role Pasien**; role tidak bisa
dipilih dari form (supaya orang tidak bisa mendaftar sebagai admin).

## REST API (JSON)

Satu endpoint per anggota. Bisa dibuka di browser atau dites di **Postman** (method GET).

| Endpoint | Isi | Pemilik |
|---|---|---|
| `GET /api/pasien` · `GET /api/pasien/{id}` | data pasien | Livio |
| `GET /api/dokter` · `GET /api/dokter/{id}` | data dokter | Ryu |
| `GET /api/obat` · `GET /api/obat/{id}` · `GET /api/obat?search=para` | data obat | Rifky |

Contoh balasan `GET /api/dokter`:
```json
{ "status": "success", "total": 2, "data": [ { "id": 1, "kode_dokter": "Dr.001", "nama_lengkap": "Andi Pratama", ... } ] }
```
ID yang tidak ada dibalas **404** dalam format JSON.

## Cara menjalankan (Laragon)

**Syarat: PHP 8.3 atau lebih baru** (Laravel 13). Laragon bawaan PHP 8.1, jadi tambahkan dulu PHP 8.3:

1. Download **PHP 8.3 – VS16 x64 Thread Safe (zip)** dari https://windows.php.net/download
2. Ekstrak ke `C:\laragon\bin\php\` (contoh: `C:\laragon\bin\php\php-8.3.x-Win32-vs16-x64`).
3. Laragon → klik kanan → **PHP → Version** → pilih versi 8.3.
4. Laragon → klik kanan → **PHP → Extensions** → pastikan centang: `openssl`, `pdo_mysql`, `mbstring`, `fileinfo`, `curl`, `zip`.
5. Klik **Reload**.

Lalu:

1. Taruh folder project di `C:\laragon\www\klinik-sehat`.
2. Buat database **`klinik_sehat`** di phpMyAdmin / HeidiSQL.
3. Terminal (di folder project):
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   ```
4. Laragon → **Reload** → buka **http://klinik-sehat.test**

Tes otomatis: `php artisan test` (17 tes: login, register, CRUD 3 modul, hak akses tiap role, REST API).

---

## Alur kerja tim di GitHub

1. Satu repo untuk project ini. Tiap orang `git pull` dulu sebelum mulai kerja.
2. Buat branch sendiri: `modul-a-livio`, `modul-b-ryu`, `modul-c-rifky`.
3. Ubah **hanya file modul sendiri** (daftar di atas) → commit → push → Pull Request → merge ke `main`.
4. Perubahan file BERSAMA: bilang ke tim dulu, satu orang yang mengubah.
5. Tambah kolom/tabel baru = buat **migration baru** (`php artisan make:migration ...`), jangan ubah migration lama yang sudah dijalankan teman.

---

## Deployment (tiap anggota, ke hosting publik)

Tiap anggota men-deploy project ini ke hosting sendiri (domain publik). Langkah umum:

1. Siapkan hosting yang mendukung **PHP 8.3+ dan MySQL** (contoh: hosting kampus, Railway, Render, atau cPanel berbayar murah).
2. Upload kode lewat **Git** (`git clone` repo tim) atau upload zip.
3. Di server: `composer install --no-dev --optimize-autoloader`.
4. Buat `.env` dari `.env.example`, isi `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-kamu`, dan data database dari hosting.
5. `php artisan key:generate` lalu `php artisan migrate --seed --force`.
6. Arahkan **document root** domain ke folder `public/`.
7. Cek: halaman login, CRUD modul sendiri, dan `https://domain-kamu/api/<modul>` menampilkan JSON.

## Bahasa

Semua tampilan berbahasa Inggris. Nilai pilihan yang disimpan di database juga berbahasa Inggris:
`Male/Female`, `Monday…Saturday`, spesialisasi (`Internal Medicine`, `Neurosurgery`, `Pediatrics`, `Dermatology`),
hubungan kontak darurat (`Parent`, `Spouse`, `Sibling`, `Child`, `Other`).

## Catatan penggabungan

- Basis: Laravel 13 (versi yang dipakai Rifky & Livio). Kode Dokter (Ryu) dari Laravel 10 dipindahkan; pendaftaran middleware pindah dari `Kernel.php` ke `bootstrap/app.php`.
- Middleware role disatukan memakai `CekRole` (Ryu). Sebelumnya modul Obat & Pasien menampilkan error 403; sekarang semua modul memakai pesan "Akses ditolak!" yang sama.
- Logika controller, model, dan migration Obat & Pasien dipertahankan. Yang diubah hanya tampilan (view) supaya seragam.
- Modul Pasien memakai versi `MAJOR ASSIGNMENT_M3`. Breeze/Tailwind tidak dipakai lagi (login dan layout pakai versi bersama).
- Semua view memakai **Bootstrap 5.3** (sesuai spesifikasi), warna tetap gaya modul Dokter lewat `public/css/tampilan.css`.
- Nama tabel tetap: `dokter_0004`, `drugs`, `pasiens`.
