<?php
// ==== MODUL B: DOKTER (Ryu) - PDO PHP NATIVE ====
// DELETE: hapus satu dokter. Khusus admin, hanya lewat POST.
require __DIR__ . '/../_inc/auth.php';
wajib_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $stmt = $pdo->prepare('DELETE FROM dokter_0004 WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    pesan($stmt->rowCount() ? 'sukses' : 'error', $stmt->rowCount() ? 'Doctor data deleted successfully!' : 'Doctor not found.');
}
ke('index.php');
