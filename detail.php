<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit('Data tidak ditemukan.'); }
$statuses = registration_statuses();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $status = (string)($_POST['status_pendaftaran'] ?? '');
    $note = trim((string)($_POST['catatan_admin'] ?? ''));
    if (!isset($statuses[$status])) $errors[] = 'Pilih status pendaftaran yang tersedia.';
    if (mb_strlen($note) > 3000) $errors[] = 'Catatan admin maksimal 3000 karakter.';
    if (!$errors) {
        $update = db()->prepare('UPDATE pendaftaran SET status_pendaftaran = ?, catatan_admin = ? WHERE id = ?');
        $update->bind_param('ssi', $status, $note, $id);
        $update->execute();
        flash('success', 'Status pendaftaran berhasil diperbarui.');
        header('Location: detail.php?id=' . $id); exit;
    }
}
$stmt = db()->prepare('SELECT * FROM pendaftaran WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) { http_response_code(404); exit('Data tidak ditemukan.'); }
$pageTitle = 'Detail Pendaftar — PPDB SMK PGRI 2';
require dirname(__DIR__) . '/partials/header.php';
$success = flash('success');
$labels = ['nomor_pendaftaran'=>'Nomor pendaftaran','nama_lengkap'=>'Nama lengkap','nisn'=>'NISN','tempat_lahir'=>'Tempat lahir','tanggal_lahir'=>'Tanggal lahir','jenis_kelamin'=>'Jenis kelamin','alamat'=>'Alamat','asal_sekolah'=>'Asal sekolah','no_hp'=>'Nomor HP','jurusan'=>'Pilihan jurusan','tanggal_daftar'=>'Tanggal pendaftaran'];
$documents = ['dokumen_kk'=>'Kartu Keluarga','dokumen_rapor'=>'Rapor','dokumen_ijazah'=>'Ijazah / SKL'];
?>
<section class="admin-page"><div class="container detail-container"><a class="text-link" href="index.php">← Kembali ke daftar pendaftar</a><div class="detail-header"><div><div class="section-label">DETAIL PENDAFTARAN · #<?= (int)$row['id'] ?></div><h1><?= e($row['nama_lengkap']) ?></h1></div><span class="major-pill large"><?= e($row['jurusan']) ?></span></div>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?><?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="detail-card"><div class="detail-grid"><?php foreach ($labels as $key=>$label): ?><div class="detail-item"><span><?= e($label) ?></span><strong><?= $key === 'tanggal_daftar' ? date('d F Y, H:i', strtotime($row[$key])) : e($row[$key]) ?></strong></div><?php endforeach; ?></div>
<div class="detail-documents"><h2>Dokumen pendukung</h2><?php foreach ($documents as $key=>$label): ?><div><span><?= e($label) ?></span><?php if ($row[$key]): ?><a class="btn btn-outline-forest btn-sm" href="dokumen.php?id=<?= (int)$row['id'] ?>&berkas=<?= e($key) ?>">Unduh berkas</a><?php else: ?><small>Belum diunggah</small><?php endif; ?></div><?php endforeach; ?></div>
<form class="status-edit-form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><h2>Verifikasi pendaftaran</h2><div class="row g-3"><div class="col-md-5"><label class="form-label" for="status_pendaftaran">Status</label><select class="form-select" id="status_pendaftaran" name="status_pendaftaran" required><?php foreach ($statuses as $status=>$description): ?><option value="<?= e($status) ?>" <?= ($row['status_pendaftaran'] === $status) ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?></select></div><div class="col-md-7"><label class="form-label" for="catatan_admin">Catatan untuk calon siswa</label><textarea class="form-control" id="catatan_admin" name="catatan_admin" rows="3" maxlength="3000" placeholder="Misalnya, dokumen rapor perlu diunggah ulang."><?= e($row['catatan_admin']) ?></textarea></div></div><div class="status-edit-actions"><small>Catatan ini akan terlihat saat calon siswa mengecek status.</small><button class="btn btn-forest" type="submit">Simpan status</button></div></form>
<div class="detail-actions"><form action="hapus.php" method="post" data-confirm="Hapus data pendaftar <?= e($row['nama_lengkap']) ?>? Tindakan ini tidak dapat dibatalkan."><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="btn btn-danger-soft" type="submit">Hapus pendaftaran</button></form><a class="btn btn-forest" href="index.php">Selesai <span>↗</span></a></div></div></div></section>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
