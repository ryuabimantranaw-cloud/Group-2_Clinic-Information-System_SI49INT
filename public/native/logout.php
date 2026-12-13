<?php
// ==== CRUD PDO PHP NATIVE - BAGIAN BERSAMA (Ryu) ====
require __DIR__ . '/_inc/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $_SESSION = [];
    session_regenerate_id(true);
    pesan('sukses', 'You have logged out.');
}
ke("$NATIVE/login.php");
