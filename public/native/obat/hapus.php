<?php
// ==== MODUL C: OBAT (Rifky) - PDO PHP NATIVE ====
// DELETE: hapus satu obat. Khusus admin, hanya lewat POST.
require __DIR__ . '/../_inc/auth.php';
wajib_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $stmt = $pdo->prepare('DELETE FROM drugs WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    pesan($stmt->rowCount() ? 'sukses' : 'error', $stmt->rowCount() ? 'Medicine deleted successfully!' : 'Medicine not found.');
}
ke('index.php');
