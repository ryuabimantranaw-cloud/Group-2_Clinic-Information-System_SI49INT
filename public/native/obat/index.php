<?php
// ==== MODUL C: OBAT (Rifky) - PDO PHP NATIVE ====
// READ: daftar obat (+ pencarian). Semua user login boleh lihat.
require __DIR__ . '/../_inc/auth.php';
wajib_login();

$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $stmt = $pdo->prepare('SELECT * FROM drugs
        WHERE drug_name LIKE ? OR drug_code LIKE ? OR category LIKE ? OR manufacturer LIKE ?
        ORDER BY id DESC');
    $kata = "%$cari%";
    $stmt->execute([$kata, $kata, $kata, $kata]);
} else {
    $stmt = $pdo->query('SELECT * FROM drugs ORDER BY id DESC');
}
$daftar = $stmt->fetchAll();

$judul = 'Medicines';
require __DIR__ . '/../_inc/atas.php';
?>
<div class="kotak p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-0">Medicines</h1>
            <span class="text-muted small">Module C · <?= count($daftar) ?> records</span>
        </div>
        <div class="d-flex gap-2">
            <form class="d-flex gap-2" method="get">
                <input type="text" name="cari" class="form-control form-control-sm" placeholder="Search name / code / category" value="<?= h($cari) ?>">
                <button class="btn btn-sm btn-outline-primary">Search</button>
            </form>
            <?php if (punya_role('admin')): ?>
                <a href="form.php" class="btn btn-sm btn-primary">+ Add Medicine</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>Code</th><th>Name</th><th>Category</th><th>Form</th><th>Manufacturer</th>
                <th class="text-end">Stock</th><th class="text-end">Price</th><th>Expiry</th>
                <?php if (punya_role('admin')): ?><th class="text-end">Action</th><?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($daftar as $o): ?>
                <?php $kadaluarsa = $o['expiry_date'] < date('Y-m-d'); ?>
                <tr>
                    <td class="kode"><?= h($o['drug_code']) ?></td>
                    <td><?= h($o['drug_name']) ?><br><span class="small text-muted"><?= h($o['dosage']) ?></span></td>
                    <td><?= h($o['category']) ?></td>
                    <td><?= h($o['preparation_form']) ?></td>
                    <td><?= h($o['manufacturer']) ?><?= $o['bpom_number'] ? '<br><span class="small text-muted">BPOM ' . h($o['bpom_number']) . '</span>' : '' ?></td>
                    <td class="text-end"><?= (int) $o['stock'] ?> <?= h($o['unit']) ?></td>
                    <td class="text-end text-nowrap">Rp <?= number_format((float) $o['price'], 0, ',', '.') ?></td>
                    <td class="text-nowrap <?= $kadaluarsa ? 'text-danger fw-semibold' : '' ?>"><?= h(date('d M Y', strtotime($o['expiry_date']))) ?><?= $kadaluarsa ? ' (expired)' : '' ?></td>
                    <?php if (punya_role('admin')): ?>
                    <td class="text-end text-nowrap">
                        <a href="form.php?id=<?= (int) $o['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="post" action="hapus.php" class="d-inline" onsubmit="return confirm('Delete this medicine?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$daftar): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">No medicine data yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../_inc/bawah.php'; ?>
