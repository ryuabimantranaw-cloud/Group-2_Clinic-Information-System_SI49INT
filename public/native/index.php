<?php
// ==== CRUD PDO PHP NATIVE - BAGIAN BERSAMA (Ryu) ====
// Halaman menu: jumlah data tiap modul, dihitung langsung pakai PDO
require __DIR__ . '/_inc/auth.php';
wajib_login();

$jumlah = [];
foreach (['pasiens', 'dokter_0004', 'drugs'] as $tabel) {
    $jumlah[$tabel] = (int) $pdo->query("SELECT COUNT(*) FROM $tabel")->fetchColumn();
}

$judul = 'Home';
require __DIR__ . '/_inc/atas.php';

$kartu = [
    ['Patients',  'pasien', 'pasiens',     'Module A · Livio', 'Patient registration and medical record data.'],
    ['Doctors',   'dokter', 'dokter_0004', 'Module B · Ryu',   'Doctors, licence (SIP), specialization and practice days.'],
    ['Medicines', 'obat',   'drugs',       'Module C · Rifky', 'Medicine catalogue with stock, price and expiry date.'],
];
?>
<div class="mb-4">
    <h1 class="h3 mb-1">CRUD with PDO PHP Native</h1>
    <p class="text-muted mb-0">Same database and tables as the Laravel (Eloquent) version, written with plain PHP + PDO prepared statements.</p>
</div>
<div class="row g-3">
    <?php foreach ($kartu as [$nama, $folder, $tabel, $modul, $desc]): ?>
    <div class="col-md-4">
        <div class="kotak p-4 h-100 d-flex flex-column">
            <span class="small text-muted"><?= h($modul) ?></span>
            <h2 class="h5 mt-1"><?= h($nama) ?></h2>
            <p class="text-muted small flex-grow-1"><?= h($desc) ?></p>
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><?= $jumlah[$tabel] ?> records</span>
                <a class="btn btn-sm btn-primary" href="<?= $NATIVE ?>/<?= $folder ?>/">Open</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/_inc/bawah.php'; ?>
