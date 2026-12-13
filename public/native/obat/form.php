<?php
// ==== MODUL C: OBAT (Rifky) - PDO PHP NATIVE ====
// CREATE + UPDATE: form tambah/edit obat. Khusus admin.
require __DIR__ . '/../_inc/auth.php';
wajib_role('admin');

$daftarBentuk = ['Tablet', 'Capsule', 'Syrup', 'Ointment', 'Injection'];

$id    = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$error = [];
$data  = [
    'drug_code' => '', 'drug_name' => '', 'dosage' => '', 'category' => '', 'preparation_form' => 'Tablet',
    'manufacturer' => '', 'bpom_number' => '', 'stock' => '0', 'unit' => '', 'price' => '0', 'expiry_date' => '',
];

// Mode edit: ambil data lama
if ($id && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM drugs WHERE id = ?');
    $stmt->execute([$id]);
    $lama = $stmt->fetch();
    if (!$lama) {
        pesan('error', 'Medicine not found.');
        ke('index.php');
    }
    $data = array_intersect_key($lama, $data);
    $data['price'] = rtrim(rtrim((string) $data['price'], '0'), '.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    foreach ($data as $k => $v) {
        $data[$k] = ambil_post($k);
    }

    // Validasi (sama dengan versi Laravel)
    if ($data['drug_code'] === '' || strlen($data['drug_code']) > 50) $error['drug_code'] = 'Drug code is required (max 50 characters).';
    if ($data['drug_name'] === '' || strlen($data['drug_name']) > 150) $error['drug_name'] = 'Drug name is required (max 150 characters).';
    if ($data['dosage'] === '' || strlen($data['dosage']) > 50) $error['dosage'] = 'Dosage is required (max 50 characters).';
    if ($data['category'] === '' || strlen($data['category']) > 100) $error['category'] = 'Category is required (max 100 characters).';
    if (!in_array($data['preparation_form'], $daftarBentuk, true)) $error['preparation_form'] = 'Choose a preparation form.';
    if ($data['manufacturer'] === '' || strlen($data['manufacturer']) > 150) $error['manufacturer'] = 'Manufacturer is required (max 150 characters).';
    if (strlen($data['bpom_number']) > 50) $error['bpom_number'] = 'BPOM number max 50 characters.';
    if (!ctype_digit($data['stock'])) $error['stock'] = 'Stock must be a whole number, 0 or more.';
    if ($data['unit'] === '' || strlen($data['unit']) > 30) $error['unit'] = 'Unit is required (max 30 characters).';
    if (!is_numeric($data['price']) || $data['price'] < 0) $error['price'] = 'Price must be a number, 0 or more.';
    $tgl = DateTime::createFromFormat('Y-m-d', $data['expiry_date']);
    if (!$tgl || $tgl->format('Y-m-d') !== $data['expiry_date']) $error['expiry_date'] = 'Expiry date is required.';

    // Kode obat harus unik
    if (!isset($error['drug_code'])) {
        $cek = $pdo->prepare('SELECT COUNT(*) FROM drugs WHERE drug_code = ? AND id <> ?');
        $cek->execute([$data['drug_code'], $id]);
        if ($cek->fetchColumn() > 0) $error['drug_code'] = 'This drug code is already used.';
    }

    if (!$error) {
        $nilai = [
            $data['drug_code'], $data['drug_name'], $data['dosage'], $data['category'], $data['preparation_form'],
            $data['manufacturer'], $data['bpom_number'] ?: null, (int) $data['stock'], $data['unit'],
            $data['price'], $data['expiry_date'],
        ];
        if ($id) {
            $stmt = $pdo->prepare('UPDATE drugs SET drug_code=?, drug_name=?, dosage=?, category=?, preparation_form=?,
                manufacturer=?, bpom_number=?, stock=?, unit=?, price=?, expiry_date=?, updated_at=NOW() WHERE id=?');
            $stmt->execute([...$nilai, $id]);
            pesan('sukses', 'Medicine updated successfully!');
        } else {
            $stmt = $pdo->prepare('INSERT INTO drugs (drug_code, drug_name, dosage, category, preparation_form,
                manufacturer, bpom_number, stock, unit, price, expiry_date, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
            $stmt->execute($nilai);
            pesan('sukses', 'Medicine added successfully!');
        }
        ke('index.php');
    }
}

$judul = $id ? 'Edit Medicine' : 'Add Medicine';
require __DIR__ . '/../_inc/atas.php';

// Satu input teks + pesan error-nya
function input_obat($data, $error, $nama, $label, $kolom = 'col-md-6', $tipe = 'text', $extra = '')
{
    echo '<div class="' . $kolom . '"><label class="form-label">' . h($label) . '</label>'
        . '<input type="' . $tipe . '" name="' . $nama . '" class="form-control' . salah($error, $nama) . '" value="' . h($data[$nama]) . '" ' . $extra . '>'
        . pesan_salah($error, $nama) . '</div>';
}
?>
<div class="kotak p-4" style="max-width: 820px">
    <h1 class="h4 mb-3"><?= h($judul) ?></h1>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="row g-3">
            <?php input_obat($data, $error, 'drug_code', 'Drug Code', 'col-md-4', 'text', 'placeholder="DRG-003"'); ?>
            <?php input_obat($data, $error, 'drug_name', 'Drug Name', 'col-md-8'); ?>
            <?php input_obat($data, $error, 'dosage', 'Dosage', 'col-md-4', 'text', 'placeholder="500 mg"'); ?>
            <?php input_obat($data, $error, 'category', 'Category', 'col-md-4', 'text', 'placeholder="Analgesic"'); ?>
            <div class="col-md-4">
                <label class="form-label">Preparation Form</label>
                <select name="preparation_form" class="form-select<?= salah($error, 'preparation_form') ?>">
                    <?php foreach ($daftarBentuk as $b): ?>
                        <option <?= $data['preparation_form'] === $b ? 'selected' : '' ?>><?= h($b) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= pesan_salah($error, 'preparation_form') ?>
            </div>
            <?php input_obat($data, $error, 'manufacturer', 'Manufacturer', 'col-md-8'); ?>
            <?php input_obat($data, $error, 'bpom_number', 'BPOM Number (optional)', 'col-md-4'); ?>
            <?php input_obat($data, $error, 'stock', 'Stock', 'col-md-3', 'number', 'min="0"'); ?>
            <?php input_obat($data, $error, 'unit', 'Unit', 'col-md-3', 'text', 'placeholder="Strip"'); ?>
            <?php input_obat($data, $error, 'price', 'Price (Rp)', 'col-md-3', 'number', 'min="0" step="0.01"'); ?>
            <?php input_obat($data, $error, 'expiry_date', 'Expiry Date', 'col-md-3', 'date'); ?>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary"><?= $id ? 'Update' : 'Save' ?></button>
            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../_inc/bawah.php'; ?>
