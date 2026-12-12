<?php
require_once dirname(__DIR__) . '/config.php';
$pageTitle = 'Buat akun admin — PPDB SMK PGRI 2';
$error = '';
$count = (int) db()->query('SELECT COUNT(*) AS total FROM admin_users')->fetch_assoc()['total'];
if ($count > 0) { header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['nama'] ?? ''));
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($name === '' || $username === '' || strlen($password) < 10) $error = 'Lengkapi nama dan username. Kata sandi minimal 10 karakter.';
    else {
        try { $hash = password_hash($password, PASSWORD_DEFAULT); $stmt = db()->prepare('INSERT INTO admin_users (nama, username, password_hash) VALUES (?, ?, ?)'); $stmt->bind_param('sss', $name, $username, $hash); $stmt->execute(); session_regenerate_id(true); $_SESSION['admin_id'] = $stmt->insert_id; $_SESSION['admin_name'] = $name; header('Location: index.php'); exit; }
        catch (mysqli_sql_exception $e) { $error = $e->getCode() === 1062 ? 'Username tersebut sudah digunakan.' : 'Akun belum dapat dibuat. Periksa database.'; }
    }
}
require dirname(__DIR__) . '/partials/header.php';
?>
<section class="auth-page"><div class="auth-card"><div class="section-label">PENGATURAN AWAL · ADMINISTRATOR</div><h1>Buat akun<br><em>administrator.</em></h1><p class="auth-copy">Akun pertama menjadi pengelola PPDB. Gunakan kata sandi yang kuat dan simpan dengan aman.</p><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label class="form-label" for="nama">Nama admin</label><input class="form-control mb-3" id="nama" name="nama" required maxlength="100"><label class="form-label" for="username">Username</label><input class="form-control mb-3" id="username" name="username" required maxlength="50" autocomplete="username"><label class="form-label" for="password">Kata sandi</label><input class="form-control mb-2" id="password" name="password" type="password" minlength="10" required autocomplete="new-password"><div class="form-hint mb-4">Minimal 10 karakter.</div><button class="btn btn-forest w-100" type="submit">Buat akun admin <span>↗</span></button></form></div></section>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
