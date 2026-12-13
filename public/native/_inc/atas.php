<?php
// ==== CRUD PDO PHP NATIVE - BAGIAN BERSAMA (Ryu) ====
// Bagian atas halaman: Bootstrap + navbar. Pakai: $judul = '...'; require atas.php
if (basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    http_response_code(404);
    exit;
}
$u     = user_login();
$aktif = basename(dirname($_SERVER['SCRIPT_NAME']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($judul ?? 'PDO Native') ?> · Healthy Outpatient Clinic</title>
    <link rel="stylesheet" href="<?= $BASE ?>/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $BASE ?>/css/tampilan.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container-xl">
        <a class="navbar-brand fw-bold" href="<?= $NATIVE ?>/index.php">Healthy Outpatient Clinic
            <span class="badge text-bg-warning align-middle ms-1">PDO Native</span></a>
        <?php if ($u): ?>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link <?= $aktif === 'pasien' ? 'active fw-semibold' : '' ?>" href="<?= $NATIVE ?>/pasien/">Patients</a></li>
            <li class="nav-item"><a class="nav-link <?= $aktif === 'dokter' ? 'active fw-semibold' : '' ?>" href="<?= $NATIVE ?>/dokter/">Doctors</a></li>
            <li class="nav-item"><a class="nav-link <?= $aktif === 'obat' ? 'active fw-semibold' : '' ?>" href="<?= $NATIVE ?>/obat/">Medicines</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2">
            <span class="small"><?= h($u['name']) ?> <span class="badge text-bg-secondary"><?= h(ucfirst($u['role'])) ?></span></span>
            <a class="btn btn-sm btn-outline-secondary" href="<?= $BASE ?>/">Laravel version</a>
            <form method="post" action="<?= $NATIVE ?>/logout.php" class="m-0">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger">Logout</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</nav>
<main class="container-xl py-4">
<?php if ($notif = ambil_pesan()): ?>
    <div class="alert alert-<?= $notif['jenis'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show">
        <?= h($notif['teks']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
