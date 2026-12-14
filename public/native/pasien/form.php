<?php
// ==== MODUL A: PASIEN (Livio) - PDO PHP NATIVE ====
// CREATE (semua user login) + UPDATE (admin, doctor, nurse)
require __DIR__ . '/../_inc/auth.php';
wajib_login();

$daftarGolDarah = ['-', 'A', 'B', 'AB', 'O'];
$daftarHubungan = ['Parent', 'Spouse', 'Sibling', 'Child', 'Other'];

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id) {
    wajib_role('admin', 'doctor', 'nurse');
}

$error = [];
$data  = [
    'no_rm' => '', 'nama' => '', 'nik' => '', 'tgl_lahir' => '', 'jenis_kelamin' => '', 'gol_darah' => '-',
    'no_hp' => '', 'alamat' => '', 'kota' => '', 'darurat_nama' => '', 'darurat_hubungan' => '', 'darurat_hp' => '',
];

if ($id && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM pasiens WHERE id = ?');
    $stmt->execute([$id]);
    $lama = $stmt->fetch();
    if (!$lama) {
        pesan('error', 'Patient not found.');
        ke('index.php');
    }
    $data = array_intersect_key($lama, $data);
} elseif (!$id && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Saran nomor rekam medis berikutnya, contoh RM-000003 (format sama dengan seeder)
    $terakhir = (int) $pdo->query('SELECT COALESCE(MAX(id), 0) FROM pasiens')->fetchColumn();
    $data['no_rm'] = sprintf('RM-%06d', $terakhir + 1);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    foreach ($data as $k => $v) {
        $data[$k] = ambil_post($k);
    }

    // Validasi (sama dengan versi Laravel)
    if ($data['no_rm'] === '' || strlen($data['no_rm']) > 20) $error['no_rm'] = 'Medical record number is required (max 20 characters).';
    if ($data['nama'] === '' || strlen($data['nama']) > 100) $error['nama'] = 'Name is required (max 100 characters).';
    if ($data['nik'] !== '' && !preg_match('/^\d{16}$/', $data['nik'])) $error['nik'] = 'NIK must be exactly 16 digits.';
    $tgl = DateTime::createFromFormat('Y-m-d', $data['tgl_lahir']);
    if (!$tgl || $tgl->format('Y-m-d') !== $data['tgl_lahir']) {
        $error['tgl_lahir'] = 'Date of birth is required.';
    } elseif ($data['tgl_lahir'] > date('Y-m-d')) {
        $error['tgl_lahir'] = 'Date of birth cannot be in the future.';
    }
    if (!in_array($data['jenis_kelamin'], ['Male', 'Female'], true)) $error['jenis_kelamin'] = 'Choose a gender.';
    if (!in_array($data['gol_darah'], $daftarGolDarah, true)) $error['gol_darah'] = 'Choose a blood type.';
    if ($data['no_hp'] === '' || strlen($data['no_hp']) > 20) $error['no_hp'] = 'Phone number is required (max 20 characters).';
    if ($data['alamat'] === '') $error['alamat'] = 'Address is required.';
    if ($data['kota'] === '' || strlen($data['kota']) > 50) $error['kota'] = 'City is required (max 50 characters).';
    if ($data['darurat_nama'] === '' || strlen($data['darurat_nama']) > 100) $error['darurat_nama'] = 'Emergency contact name is required.';
    if ($data['darurat_hubungan'] !== '' && !in_array($data['darurat_hubungan'], $daftarHubungan, true)) $error['darurat_hubungan'] = 'Choose a relationship.';
    if ($data['darurat_hp'] === '' || strlen($data['darurat_hp']) > 20) $error['darurat_hp'] = 'Emergency contact phone is required.';

    // Nomor rekam medis harus unik
    if (!isset($error['no_rm'])) {
        $cek = $pdo->prepare('SELECT COUNT(*) FROM pasiens WHERE no_rm = ? AND id <> ?');
        $cek->execute([$data['no_rm'], $id]);
        if ($cek->fetchColumn() > 0) $error['no_rm'] = 'This medical record number is already used.';
    }

    if (!$error) {
        $nilai = [
            $data['no_rm'], $data['nama'], $data['nik'] ?: null, $data['tgl_lahir'], $data['jenis_kelamin'],
            $data['gol_darah'], $data['no_hp'], $data['alamat'], $data['kota'], $data['darurat_nama'],
            $data['darurat_hubungan'] ?: null, $data['darurat_hp'],
        ];
        if ($id) {
            $stmt = $pdo->prepare('UPDATE pasiens SET no_rm=?, nama=?, nik=?, tgl_lahir=?, jenis_kelamin=?, gol_darah=?,
                no_hp=?, alamat=?, kota=?, darurat_nama=?, darurat_hubungan=?, darurat_hp=?, updated_at=NOW() WHERE id=?');
            $stmt->execute([...$nilai, $id]);
            pesan('sukses', 'Patient data updated successfully!');
        } else {
            $stmt = $pdo->prepare('INSERT INTO pasiens (no_rm, nama, nik, tgl_lahir, jenis_kelamin, gol_darah,
                no_hp, alamat, kota, darurat_nama, darurat_hubungan, darurat_hp, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
            $stmt->execute($nilai);
            pesan('sukses', 'Patient registered successfully!');
        }
        ke('index.php');
    }
}

$judul = $id ? 'Edit Patient' : 'Register Patient';
require __DIR__ . '/../_inc/atas.php';
?>
<div class="kotak p-4" style="max-width: 860px">
    <h1 class="h4 mb-3"><?= h($judul) ?></h1>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $id ?>">

        <h2 class="h6 text-muted text-uppercase mb-2">Patient Identity</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Medical Record No.</label>
                <input name="no_rm" class="form-control<?= salah($error, 'no_rm') ?>" value="<?= h($data['no_rm']) ?>">
                <?= pesan_salah($error, 'no_rm') ?>
            </div>
            <div class="col-md-8">
                <label class="form-label">Full Name</label>
                <input name="nama" class="form-control<?= salah($error, 'nama') ?>" value="<?= h($data['nama']) ?>">
                <?= pesan_salah($error, 'nama') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">NIK (optional)</label>
                <input name="nik" class="form-control<?= salah($error, 'nik') ?>" value="<?= h($data['nik']) ?>" maxlength="16" inputmode="numeric">
                <?= pesan_salah($error, 'nik') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="tgl_lahir" class="form-control<?= salah($error, 'tgl_lahir') ?>" value="<?= h($data['tgl_lahir']) ?>" max="<?= date('Y-m-d') ?>">
                <?= pesan_salah($error, 'tgl_lahir') ?>
            </div>
            <div class="col-md-2">
                <label class="form-label">Gender</label>
                <select name="jenis_kelamin" class="form-select<?= salah($error, 'jenis_kelamin') ?>">
                    <option value="">--</option>
                    <?php foreach (['Male', 'Female'] as $g): ?>
                        <option <?= $data['jenis_kelamin'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
                <?= pesan_salah($error, 'jenis_kelamin') ?>
            </div>
            <div class="col-md-2">
                <label class="form-label">Blood Type</label>
                <select name="gol_darah" class="form-select<?= salah($error, 'gol_darah') ?>">
                    <?php foreach ($daftarGolDarah as $gd): ?>
                        <option <?= $data['gol_darah'] === $gd ? 'selected' : '' ?>><?= $gd ?></option>
                    <?php endforeach; ?>
                </select>
                <?= pesan_salah($error, 'gol_darah') ?>
            </div>
        </div>

        <h2 class="h6 text-muted text-uppercase mb-2">Contact &amp; Address</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input name="no_hp" class="form-control<?= salah($error, 'no_hp') ?>" value="<?= h($data['no_hp']) ?>">
                <?= pesan_salah($error, 'no_hp') ?>
            </div>
            <div class="col-md-8">
                <label class="form-label">City</label>
                <input name="kota" class="form-control<?= salah($error, 'kota') ?>" value="<?= h($data['kota']) ?>">
                <?= pesan_salah($error, 'kota') ?>
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="alamat" rows="2" class="form-control<?= salah($error, 'alamat') ?>"><?= h($data['alamat']) ?></textarea>
                <?= pesan_salah($error, 'alamat') ?>
            </div>
        </div>

        <h2 class="h6 text-muted text-uppercase mb-2">Emergency Contact</h2>
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Name</label>
                <input name="darurat_nama" class="form-control<?= salah($error, 'darurat_nama') ?>" value="<?= h($data['darurat_nama']) ?>">
                <?= pesan_salah($error, 'darurat_nama') ?>
            </div>
            <div class="col-md-3">
                <label class="form-label">Relationship</label>
                <select name="darurat_hubungan" class="form-select<?= salah($error, 'darurat_hubungan') ?>">
                    <option value="">--</option>
                    <?php foreach ($daftarHubungan as $hb): ?>
                        <option <?= $data['darurat_hubungan'] === $hb ? 'selected' : '' ?>><?= $hb ?></option>
                    <?php endforeach; ?>
                </select>
                <?= pesan_salah($error, 'darurat_hubungan') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input name="darurat_hp" class="form-control<?= salah($error, 'darurat_hp') ?>" value="<?= h($data['darurat_hp']) ?>">
                <?= pesan_salah($error, 'darurat_hp') ?>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary"><?= $id ? 'Update' : 'Register' ?></button>
            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../_inc/bawah.php'; ?>
