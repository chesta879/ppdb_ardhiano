<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();
$pageTitle = 'Kelola Jalur PPDB — Admin';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $kode = (string)($_POST['kode'] ?? '');
    $nama = trim((string)($_POST['nama'] ?? ''));
    $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
    $jadwal = trim((string)($_POST['jadwal'] ?? ''));
    $biaya = trim((string)($_POST['biaya'] ?? ''));
    $aktif = isset($_POST['aktif']) ? 1 : 0;
    if (!preg_match('/^[a-z0-9-]{2,24}$/', $kode) || $nama === '' || $deskripsi === '' || $jadwal === '' || $biaya === '') $errors[] = 'Semua keterangan wajib diisi dengan benar.';
    if (mb_strlen($nama) > 100 || mb_strlen($jadwal) > 160 || mb_strlen($biaya) > 160) $errors[] = 'Nama maksimal 100 karakter; jadwal dan biaya maksimal 160 karakter.';
    if (!$errors) {
        $stmt = db()->prepare('UPDATE jalur_ppdb SET nama = ?, deskripsi = ?, jadwal = ?, biaya = ?, aktif = ? WHERE kode = ?');
        $stmt->bind_param('ssssis', $nama, $deskripsi, $jadwal, $biaya, $aktif, $kode);
        $stmt->execute();
        flash('success', 'Informasi jalur PPDB berhasil diperbarui.');
        header('Location: jalur.php'); exit;
    }
}
$rows = db()->query('SELECT kode, nama, deskripsi, jadwal, biaya, aktif FROM jalur_ppdb ORDER BY urutan, nama')->fetch_all(MYSQLI_ASSOC);
$success = flash('success');
require dirname(__DIR__) . '/partials/header.php';
?>
<section class="admin-page"><div class="container admin-container"><div class="admin-top"><div><div class="section-label">KONTEN BERANDA</div><h1>Informasi jalur<br><em>pendaftaran.</em></h1></div><a class="btn btn-outline-forest" href="index.php">← Dashboard</a></div><p class="admin-intro">Ubah nama, keterangan, jadwal, dan biaya yang tampil di halaman utama. Gunakan “Hubungi panitia” jika angka atau tanggal belum ditetapkan.</p>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?><?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="jalur-admin-grid"><?php foreach ($rows as $row): ?><form class="jalur-admin-card" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="kode" value="<?= e($row['kode']) ?>"><div class="jalur-admin-title"><span class="major-pill"><?= e(strtoupper($row['kode'])) ?></span><label class="admin-toggle"><input type="checkbox" name="aktif" value="1" <?= $row['aktif'] ? 'checked' : '' ?>><span>Tampilkan di beranda</span></label></div><label class="form-label">Nama jalur</label><input class="form-control mb-3" name="nama" maxlength="100" required value="<?= e($row['nama']) ?>"><label class="form-label">Keterangan</label><textarea class="form-control mb-3" name="deskripsi" rows="3" required><?= e($row['deskripsi']) ?></textarea><div class="row g-3"><div class="col-md-6"><label class="form-label">Jadwal</label><input class="form-control" name="jadwal" maxlength="160" required value="<?= e($row['jadwal']) ?>"></div><div class="col-md-6"><label class="form-label">Biaya</label><input class="form-control" name="biaya" maxlength="160" required value="<?= e($row['biaya']) ?>"></div></div><div class="jalur-admin-actions"><small>Perubahan langsung tampil di halaman PPDB.</small><button class="btn btn-forest btn-sm" type="submit">Simpan perubahan</button></div></form><?php endforeach; ?></div></div></section>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
