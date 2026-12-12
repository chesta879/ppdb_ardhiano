<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Cek Status Pendaftaran — SMK PGRI 2 Ponorogo';
$errors = [];
$record = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $number = trim((string)($_POST['nomor_pendaftaran'] ?? ''));
    $nisn = trim((string)($_POST['nisn'] ?? ''));
    if (!preg_match('/^PPDB-\d{8}$/', $number)) $errors[] = 'Masukkan nomor pendaftaran dengan format PPDB-00000001.';
    if (!preg_match('/^\d{10}$/', $nisn)) $errors[] = 'NISN harus terdiri dari 10 digit.';
    if (!$errors) {
        $stmt = db()->prepare('SELECT nomor_pendaftaran, nama_lengkap, nisn, jurusan, status_pendaftaran, catatan_admin, tanggal_daftar FROM pendaftaran WHERE nomor_pendaftaran = ? AND nisn = ? LIMIT 1');
        $stmt->bind_param('ss', $number, $nisn);
        $stmt->execute();
        $record = $stmt->get_result()->fetch_assoc();
        if (!$record) $errors[] = 'Data tidak ditemukan. Periksa kembali nomor pendaftaran dan NISN.';
    }
}
require __DIR__ . '/partials/header.php';
?>
<section class="auth-page status-page"><div class="auth-card status-card"><div class="section-label">PANTAU PENDAFTARAN</div><h1>Cek status<br><em>pendaftaranmu.</em></h1><p class="auth-copy">Masukkan nomor pendaftaran dan NISN yang digunakan saat mengisi formulir.</p>
<?php if ($errors): ?><div class="alert alert-danger" role="alert"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if ($record): ?><div class="status-result"><div class="status-result-top"><span class="section-label">STATUS TERKINI</span><span class="status-pill status-<?= e(strtolower(str_replace(' ', '-', $record['status_pendaftaran']))) ?>"><?= e($record['status_pendaftaran']) ?></span></div><h2><?= e($record['nama_lengkap']) ?></h2><dl><div><dt>Nomor pendaftaran</dt><dd><?= e($record['nomor_pendaftaran']) ?></dd></div><div><dt>Program keahlian</dt><dd><?= e($record['jurusan']) ?></dd></div><div><dt>Tanggal daftar</dt><dd><?= e(date('d M Y', strtotime($record['tanggal_daftar']))) ?></dd></div></dl><?php if ($record['catatan_admin']): ?><div class="status-note"><strong>Catatan dari panitia</strong><p><?= nl2br(e($record['catatan_admin'])) ?></p></div><?php endif; ?><a class="btn btn-outline-forest" href="cek-status.php">Cek nomor lain</a></div>
<?php else: ?><form method="post"><label class="form-label" for="nomor_pendaftaran">Nomor pendaftaran</label><input class="form-control mb-3" id="nomor_pendaftaran" name="nomor_pendaftaran" required pattern="PPDB-[0-9]{8}" placeholder="PPDB-00000001" value="<?= e($_POST['nomor_pendaftaran'] ?? '') ?>"><label class="form-label" for="nisn">NISN</label><input class="form-control mb-4" id="nisn" name="nisn" required inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="10 digit NISN" value="<?= e($_POST['nisn'] ?? '') ?>"><button class="btn btn-forest w-100" type="submit">Lihat status <span>↗</span></button></form><?php endif; ?>
<a class="back-home" href="index.php">← Kembali ke beranda</a></div></section>
<?php require __DIR__ . '/partials/footer.php'; ?>
