<?php
// ==== MODUL B: DOKTER (Ryu) - PDO PHP NATIVE ====
// READ: tampilkan data dokter (+ pencarian). Semua user login boleh lihat.
require __DIR__ . '/../_inc/auth.php';
wajib_login();

$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $stmt = $pdo->prepare('SELECT * FROM dokter_0004
        WHERE nama_lengkap LIKE ? OR kode_dokter LIKE ? OR spesialisasi LIKE ?
        ORDER BY id DESC');
    $kata = "%$cari%";
    $stmt->execute([$kata, $kata, $kata]);
} else {
    $stmt = $pdo->query('SELECT * FROM dokter_0004 ORDER BY id DESC');
}
$daftar = $stmt->fetchAll();

$judul = 'Doctors';
require __DIR__ . '/../_inc/atas.php';
?>
<div class="kotak p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-0">Doctors</h1>
            <span class="text-muted small">Module B · <?= count($daftar) ?> records</span>
        </div>
        <div class="d-flex gap-2">
            <form class="d-flex gap-2" method="get">
                <input type="text" name="cari" class="form-control form-control-sm" placeholder="Search name / code / specialization" value="<?= h($cari) ?>">
                <button class="btn btn-sm btn-outline-primary">Search</button>
            </form>
            <?php if (punya_role('admin')): ?>
                <a href="form.php" class="btn btn-sm btn-primary">+ Add Doctor</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>Code</th><th>Name</th><th>Gender</th><th>SIP</th><th>Specialization</th>
                <th>Practice Days</th><th>Contact</th>
                <?php if (punya_role('admin')): ?><th class="text-end">Action</th><?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($daftar as $d): ?>
                <tr>
                    <td class="kode"><?= h($d['kode_dokter']) ?></td>
                    <td><?= h($d['nama_lengkap']) ?><?= $d['gelar'] ? ', ' . h($d['gelar']) : '' ?></td>
                    <td><?= h($d['jenis_kelamin']) ?></td>
                    <td><?= h($d['sip']) ?></td>
                    <td><?= h($d['spesialisasi']) ?></td>
                    <td><?= h(str_replace(',', ', ', (string) $d['hari_praktik'])) ?: '-' ?></td>
                    <td><?= h($d['telepon']) ?><br><span class="small text-muted"><?= h($d['email']) ?></span></td>
                    <?php if (punya_role('admin')): ?>
                    <td class="text-end text-nowrap">
                        <a href="form.php?id=<?= (int) $d['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="post" action="hapus.php" class="d-inline" onsubmit="return confirm('Delete this doctor?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$daftar): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No doctor data yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (punya_role('admin') && $daftar): ?>
    <form method="post" action="reset.php" class="mt-3 text-end" onsubmit="return confirm('Delete ALL doctor data?')">
        <?= csrf_field() ?>
        <button class="btn btn-sm btn-outline-danger">Reset Data</button>
    </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../_inc/bawah.php'; ?>
