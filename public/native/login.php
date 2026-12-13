<?php
// ==== CRUD PDO PHP NATIVE - BAGIAN BERSAMA (Ryu) ====
// Login pakai tabel users yang sama dengan Laravel (password bcrypt -> password_verify)
require __DIR__ . '/_inc/auth.php';

if (user_login()) {
    ke("$NATIVE/index.php");
}

$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $row = $stmt->fetch();

    if ($row && password_verify($password, $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $row['id'], 'name' => $row['name'], 'role' => $row['role']];
        pesan('sukses', 'Welcome, ' . $row['name'] . '!');
        ke("$NATIVE/index.php");
    }
    pesan('error', 'Wrong email or password.');
}

$judul = 'Login';
require __DIR__ . '/_inc/atas.php';
?>
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="kotak p-4">
            <h1 class="h4 mb-1">Login</h1>
            <p class="text-muted small mb-4">PDO PHP Native version · uses the same accounts as the Laravel app.</p>
            <form method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= h($email) ?>" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/_inc/bawah.php'; ?>
