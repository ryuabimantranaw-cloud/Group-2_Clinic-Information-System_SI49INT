<?php
// ==== MODUL B: DOKTER (Ryu) - PDO PHP NATIVE ====
// CREATE + UPDATE: form tambah/edit dokter. Khusus admin.
require __DIR__ . '/../_inc/auth.php';
wajib_role('admin');

$daftarSpesialisasi = ['Internal Medicine', 'Neurosurgery', 'Pediatrics', 'Dermatology'];
$daftarHari         = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

$id    = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$error = [];
$data  = [
    'kode_dokter' => '', 'nama_lengkap' => '', 'gelar' => '', 'jenis_kelamin' => '',
    'sip' => '', 'spesialisasi' => '', 'hari_praktik' => '', 'email' => '', 'telepon' => '',
];

// Mode edit: ambil data lama
if ($id && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM dokter_0004 WHERE id = ?');
    $stmt->execute([$id]);
    $lama = $stmt->fetch();
    if (!$lama) {
        pesan('error', 'Doctor not found.');
        ke('index.php');
    }
    $data = array_intersect_key($lama, $data);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    foreach ($data as $k => $v) {
        if ($k !== 'hari_praktik') {
            $data[$k] = ambil_post($k);
        }
    }
    $hari = array_values(array_intersect($daftarHari, (array) ($_POST['hari_praktik'] ?? [])));
    $data['hari_praktik'] = implode(',', $hari);

    // Validasi (sama dengan versi Laravel)
    if ($data['kode_dokter'] === '' || strlen($data['kode_dokter']) > 20) $error['kode_dokter'] = 'Doctor code is required (max 20 characters).';
    if ($data['nama_lengkap'] === '' || strlen($data['nama_lengkap']) > 100) $error['nama_lengkap'] = 'Full name is required (max 100 characters).';
    if (strlen($data['gelar']) > 50) $error['gelar'] = 'Title max 50 characters.';
    if (!in_array($data['jenis_kelamin'], ['Male', 'Female'], true)) $error['jenis_kelamin'] = 'Choose a gender.';
    if ($data['sip'] === '' || strlen($data['sip']) > 50) $error['sip'] = 'SIP number is required (max 50 characters).';
    if (!in_array($data['spesialisasi'], $daftarSpesialisasi, true)) $error['spesialisasi'] = 'Choose a specialization.';
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $error['email'] = 'Email format is not valid.';
    if ($data['telepon'] === '' || strlen($data['telepon']) > 20) $error['telepon'] = 'Phone number is required (max 20 characters).';

    // Kode dokter harus unik
    if (!isset($error['kode_dokter'])) {
        $cek = $pdo->prepare('SELECT COUNT(*) FROM dokter_0004 WHERE kode_dokter = ? AND id <> ?');
        $cek->execute([$data['kode_dokter'], $id]);
        if ($cek->fetchColumn() > 0) $error['kode_dokter'] = 'This doctor code is already used.';
    }

    if (!$error) {
        $nilai = [
            $data['kode_dokter'], $data['nama_lengkap'], $data['gelar'] ?: null, $data['jenis_kelamin'],
            $data['sip'], $data['spesialisasi'], $data['hari_praktik'] ?: null, $data['email'] ?: null, $data['telepon'],
        ];
        if ($id) {
            $stmt = $pdo->prepare('UPDATE dokter_0004 SET kode_dokter=?, nama_lengkap=?, gelar=?, jenis_kelamin=?,
                sip=?, spesialisasi=?, hari_praktik=?, email=?, telepon=?, updated_at=NOW() WHERE id=?');
            $stmt->execute([...$nilai, $id]);
            pesan('sukses', 'Doctor data updated successfully!');
        } else {
            $stmt = $pdo->prepare('INSERT INTO dokter_0004 (kode_dokter, nama_lengkap, gelar, jenis_kelamin,
                sip, spesialisasi, hari_praktik, email, telepon, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
            $stmt->execute($nilai);
            pesan('sukses', 'Doctor data saved successfully!');
        }
        ke('index.php');
    }
}

$hariDipilih = array_filter(explode(',', (string) $data['hari_praktik']));
$judul = $id ? 'Edit Doctor' : 'Add Doctor';
require __DIR__ . '/../_inc/atas.php';

?>
<div class="kotak p-4" style="max-width: 820px">
    <h1 class="h4 mb-3"><?= h($judul) ?></h1>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Doctor Code</label>
                <input name="kode_dokter" class="form-control<?= salah($error, 'kode_dokter') ?>" value="<?= h($data['kode_dokter']) ?>" placeholder="Dr.003">
                <?= pesan_salah($error, 'kode_dokter') ?>
            </div>
            <div class="col-md-5">
                <label class="form-label">Full Name</label>
                <input name="nama_lengkap" class="form-control<?= salah($error, 'nama_lengkap') ?>" value="<?= h($data['nama_lengkap']) ?>">
                <?= pesan_salah($error, 'nama_lengkap') ?>
            </div>
            <div class="col-md-3">
                <label class="form-label">Title</label>
                <input name="gelar" class="form-control<?= salah($error, 'gelar') ?>" value="<?= h($data['gelar']) ?>" placeholder="Sp.PD">
                <?= pesan_salah($error, 'gelar') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label d-block">Gender</label>
                <?php foreach (['Male', 'Female'] as $g): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input<?= salah($error, 'jenis_kelamin') ?>" type="radio" name="jenis_kelamin" id="jk<?= $g ?>" value="<?= $g ?>" <?= $data['jenis_kelamin'] === $g ? 'checked' : '' ?>>
                    <label class="form-check-label" for="jk<?= $g ?>"><?= $g ?></label>
                </div>
                <?php endforeach; ?>
                <?= isset($error['jenis_kelamin']) ? '<div class="text-danger small">' . h($error['jenis_kelamin']) . '</div>' : '' ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">SIP Number</label>
                <input name="sip" class="form-control<?= salah($error, 'sip') ?>" value="<?= h($data['sip']) ?>">
                <?= pesan_salah($error, 'sip') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Specialization</label>
                <select name="spesialisasi" class="form-select<?= salah($error, 'spesialisasi') ?>">
                    <option value="">-- choose --</option>
                    <?php foreach ($daftarSpesialisasi as $s): ?>
                        <option <?= $data['spesialisasi'] === $s ? 'selected' : '' ?>><?= h($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= pesan_salah($error, 'spesialisasi') ?>
            </div>
            <div class="col-12">
                <label class="form-label d-block">Practice Days</label>
                <?php foreach ($daftarHari as $hr): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="hari_praktik[]" id="h<?= $hr ?>" value="<?= $hr ?>" <?= in_array($hr, $hariDipilih, true) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="h<?= $hr ?>"><?= $hr ?></label>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control<?= salah($error, 'email') ?>" value="<?= h($data['email']) ?>">
                <?= pesan_salah($error, 'email') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input name="telepon" class="form-control<?= salah($error, 'telepon') ?>" value="<?= h($data['telepon']) ?>">
                <?= pesan_salah($error, 'telepon') ?>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary"><?= $id ? 'Update' : 'Save' ?></button>
            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../_inc/bawah.php'; ?>
