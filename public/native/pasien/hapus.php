<?php
// ==== MODUL A: PASIEN (Livio) - PDO PHP NATIVE ====
// DELETE: hapus satu pasien. Khusus admin, hanya lewat POST.
require __DIR__ . '/../_inc/auth.php';
wajib_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $stmt = $pdo->prepare('DELETE FROM pasiens WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    pesan($stmt->rowCount() ? 'sukses' : 'error', $stmt->rowCount() ? 'Patient data deleted successfully!' : 'Patient not found.');
}
ke('index.php');
