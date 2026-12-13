<?php
// ==== MODUL B: DOKTER (Ryu) - PDO PHP NATIVE ====
// RESET: hapus semua data dokter. Khusus admin, hanya lewat POST.
require __DIR__ . '/../_inc/auth.php';
wajib_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $pdo->exec('DELETE FROM dokter_0004');
    pesan('sukses', 'All doctor data has been reset!');
}
ke('index.php');
