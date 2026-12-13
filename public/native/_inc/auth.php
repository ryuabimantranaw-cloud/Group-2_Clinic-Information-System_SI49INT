<?php
// ==== CRUD PDO PHP NATIVE - BAGIAN BERSAMA (Ryu) ====
// Session, login, cek role, notifikasi, dan token CSRF.

if (basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name('native_session');
    session_start();
}

// Alamat dasar, contoh: "" (lokal) atau "/subfolder" kalau web ada di subfolder
$script    = $_SERVER['SCRIPT_NAME'];
$BASE      = substr($script, 0, (int) strpos($script, '/native/'));
$NATIVE    = $BASE . '/native';

function user_login()
{
    return $_SESSION['user'] ?? null;
}

function wajib_login()
{
    global $NATIVE;
    if (!user_login()) {
        pesan('error', 'Please log in first.');
        header("Location: $NATIVE/login.php");
        exit;
    }
}

// Contoh: wajib_role('admin') atau wajib_role('admin', 'doctor', 'nurse')
function wajib_role(...$roles)
{
    global $NATIVE;
    wajib_login();
    if (!in_array(user_login()['role'], $roles, true)) {
        pesan('error', 'Access denied! This feature is only for: ' . implode(', ', $roles) . '.');
        header("Location: $NATIVE/index.php");
        exit;
    }
}

function punya_role(...$roles)
{
    $u = user_login();
    return $u && in_array($u['role'], $roles, true);
}

// Notifikasi sekali tampil (hijau = sukses, merah = error)
function pesan($jenis, $teks)
{
    $_SESSION['pesan'] = ['jenis' => $jenis, 'teks' => $teks];
}

function ambil_pesan()
{
    $p = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);
    return $p;
}

// Token CSRF supaya form tidak bisa dikirim dari web lain
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function cek_csrf()
{
    if (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) {
        http_response_code(419);
        die('Session expired. Go back and reload the page.');
    }
}

function ke($url)
{
    header("Location: $url");
    exit;
}

// Bantuan form: tandai input yang salah + tampilkan pesannya
function salah($error, $k)
{
    return isset($error[$k]) ? ' is-invalid' : '';
}

function pesan_salah($error, $k)
{
    return isset($error[$k]) ? '<div class="invalid-feedback">' . h($error[$k]) . '</div>' : '';
}

// Ambil isi input teks dari form (aman kalau isinya kosong/bukan teks)
function ambil_post($nama)
{
    $nilai = $_POST[$nama] ?? '';
    return is_string($nilai) ? trim($nilai) : '';
}
