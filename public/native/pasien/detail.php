<?php
// ==== MODUL A: PASIEN (Livio) - PDO PHP NATIVE ====
// READ (detail satu pasien). Khusus admin, doctor, nurse.
require __DIR__ . '/../_inc/auth.php';
wajib_role('admin', 'doctor', 'nurse');

$stmt = $pdo->prepare('SELECT * FROM pasiens WHERE id = ?');
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$p = $stmt->fetch();
if (!$p) {
    pesan('error', 'Patient not found.');
    ke('index.php');
}

$umur  = (new DateTime($p['tgl_lahir']))->diff(new DateTime('today'))->y;
$judul = 'Patient Detail';
require __DIR__ . '/../_inc/atas.php';

$baris = [
    'Medical Record No.' => $p['no_rm'],
    'Full Name'          => $p['nama'],
    'NIK'                => $p['nik'] ?: '-',
    'Date of Birth'      => date('d M Y', strtotime($p['tgl_lahir'])) . " ($umur years)",
    'Gender'             => $p['jenis_kelamin'],
    'Blood Type'         => $p['gol_darah'],
    'Phone'              => $p['no_hp'],
    'Address'            => $p['alamat'] . ', ' . $p['kota'],
    'Emergency Contact'  => $p['darurat_nama'] . ($p['darurat_hubungan'] ? ' (' . $p['darurat_hubungan'] . ')' : '') . ' · ' . $p['darurat_hp'],
    'Registered'         => date('d M Y H:i', strtotime($p['created_at'])),
];
?>
<div class="kotak p-4" style="max-width: 720px">
    <h1 class="h4 mb-3">Patient Detail</h1>
    <table class="table mb-4">
        <?php foreach ($baris as $label => $nilai): ?>
            <tr><th class="text-muted fw-normal" style="width: 35%"><?= h($label) ?></th><td><?= h($nilai) ?></td></tr>
        <?php endforeach; ?>
    </table>
    <div class="d-flex gap-2">
        <a href="form.php?id=<?= (int) $p['id'] ?>" class="btn btn-primary">Edit</a>
        <a href="index.php" class="btn btn-outline-secondary">Back</a>
    </div>
</div>
<?php require __DIR__ . '/../_inc/bawah.php'; ?>
