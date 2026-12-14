<?php
// ==== MODUL A: PASIEN (Livio) - PDO PHP NATIVE ====
// READ: daftar pasien (+ pencarian). Role patient hanya bisa mendaftar (tidak melihat data orang lain).
require __DIR__ . '/../_inc/auth.php';
wajib_login();

$bolehLihat = punya_role('admin', 'staff', 'doctor', 'nurse');
$bolehUbah  = punya_role('admin', 'doctor', 'nurse');
$daftar     = [];
$cari       = trim($_GET['cari'] ?? '');

if ($bolehLihat) {
    if ($cari !== '') {
        $stmt = $pdo->prepare('SELECT * FROM pasiens WHERE nama LIKE ? OR no_rm LIKE ? OR kota LIKE ? ORDER BY id DESC');
        $kata = "%$cari%";
        $stmt->execute([$kata, $kata, $kata]);
    } else {
        $stmt = $pdo->query('SELECT * FROM pasiens ORDER BY id DESC');
    }
    $daftar = $stmt->fetchAll();
}

function umur($tgl)
{
    return (new DateTime($tgl))->diff(new DateTime('today'))->y;
}

$judul = 'Patients';
require __DIR__ . '/../_inc/atas.php';
?>
<?php if (!$bolehLihat): ?>
<div class="kotak p-4 text-center" style="max-width: 560px; margin: 0 auto">
    <h1 class="h4">Patient Registration</h1>
    <p class="text-muted">Register yourself or a family member as a new patient.</p>
    <a href="form.php" class="btn btn-primary">Register Patient</a>
</div>
<?php else: ?>
<div class="kotak p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-0">Patients</h1>
            <span class="text-muted small">Module A · <?= count($daftar) ?> records</span>
        </div>
        <div class="d-flex gap-2">
            <form class="d-flex gap-2" method="get">
                <input type="text" name="cari" class="form-control form-control-sm" placeholder="Search name / MR no. / city" value="<?= h($cari) ?>">
                <button class="btn btn-sm btn-outline-primary">Search</button>
            </form>
            <a href="form.php" class="btn btn-sm btn-primary">+ Register Patient</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>MR No.</th><th>Name</th><th>Gender</th><th>Age</th><th>Blood</th><th>Phone</th><th>City</th>
                <?php if ($bolehUbah): ?><th class="text-end">Action</th><?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($daftar as $p): ?>
                <tr>
                    <td class="kode"><?= h($p['no_rm']) ?></td>
                    <td><?= h($p['nama']) ?></td>
                    <td><?= h($p['jenis_kelamin']) ?></td>
                    <td><?= umur($p['tgl_lahir']) ?></td>
                    <td><?= h($p['gol_darah']) ?></td>
                    <td><?= h($p['no_hp']) ?></td>
                    <td><?= h($p['kota']) ?></td>
                    <?php if ($bolehUbah): ?>
                    <td class="text-end text-nowrap">
                        <a href="detail.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                        <a href="form.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <?php if (punya_role('admin')): ?>
                        <form method="post" action="hapus.php" class="d-inline" onsubmit="return confirm('Delete this patient?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$daftar): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No patient data yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../_inc/bawah.php'; ?>
