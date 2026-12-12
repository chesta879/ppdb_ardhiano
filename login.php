<?php
require_once dirname(__DIR__) . '/config.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$pageTitle = 'Masuk Admin — PPDB SMK PGRI 2';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT id, nama, password_hash FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username); $stmt->execute(); $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password_hash'])) { session_regenerate_id(true); $_SESSION['admin_id'] = (int)$user['id']; $_SESSION['admin_name'] = $user['nama']; header('Location: index.php'); exit; }
    $error = 'Username atau kata sandi tidak sesuai.';
}
require dirname(__DIR__) . '/partials/header.php';
?>
<section class="auth-page"><div class="auth-card"><div class="admin-emblem">P<span>02</span></div><div class="section-label">AREA ADMINISTRATOR</div><h1>Selamat datang<br><em>kembali.</em></h1><p class="auth-copy">Masuk untuk mengelola data pendaftaran calon siswa.</p><?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label class="form-label" for="username">Username</label><input class="form-control mb-3" id="username" name="username" required autocomplete="username"><label class="form-label" for="password">Kata sandi</label><input class="form-control mb-4" id="password" name="password" type="password" required autocomplete="current-password"><button class="btn btn-forest w-100" type="submit">Masuk ke dashboard <span>↗</span></button></form><a class="back-home" href="../index.php">← Kembali ke situs PPDB</a></div></section>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
