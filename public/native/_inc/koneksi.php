<?php
// ==== CRUD PDO PHP NATIVE - BAGIAN BERSAMA (Ryu) ====
// Koneksi PDO ke database yang SAMA dengan Laravel (klinik_sehat).
// Setting DB dibaca dari file .env Laravel, jadi tidak perlu diatur dua kali
// (di laptop maupun di hosting nanti).

if (basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    http_response_code(404);
    exit;
}

function baca_env($file)
{
    $hasil = [];
    if (!is_file($file)) {
        return $hasil;
    }
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $baris) {
        $baris = trim($baris);
        if ($baris === '' || $baris[0] === '#' || strpos($baris, '=') === false) {
            continue;
        }
        [$kunci, $nilai] = explode('=', $baris, 2);
        $hasil[trim($kunci)] = trim(trim($nilai), "\"'");
    }
    return $hasil;
}

$env  = baca_env(__DIR__ . '/../../../.env');   // public/native/_inc -> root project
$host = $env['DB_HOST']     ?? '127.0.0.1';
$port = $env['DB_PORT']     ?? '3306';
$db   = $env['DB_DATABASE'] ?? 'klinik_sehat';
$user = $env['DB_USERNAME'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    die('Database connection failed. Check DB_* in .env and make sure MySQL is running.');
}

// Amankan teks sebelum ditampilkan (anti XSS)
function h($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
