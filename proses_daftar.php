<?php
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: daftar.php'); exit; }
verify_csrf();

$fields = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'];
$data = [];
foreach ($fields as $field) {
    $value = $_POST[$field] ?? '';
    $data[$field] = is_string($value) ? trim($value) : '';
}
$errors = [];
foreach (['nama_lengkap'=>'Nama lengkap','nisn'=>'NISN','tempat_lahir'=>'Tempat lahir','tanggal_lahir'=>'Tanggal lahir','jenis_kelamin'=>'Jenis kelamin','alamat'=>'Alamat','asal_sekolah'=>'Asal sekolah','no_hp'=>'Nomor HP','jurusan'=>'Pilihan jurusan'] as $field=>$label) {
    if ($data[$field] === '') $errors[] = "$label wajib diisi.";
}
if ($data['nama_lengkap'] !== '' && mb_strlen($data['nama_lengkap']) > 100) $errors[] = 'Nama lengkap maksimal 100 karakter.';
if ($data['nisn'] !== '' && !preg_match('/^\d{10}$/', $data['nisn'])) $errors[] = 'NISN harus terdiri dari tepat 10 digit angka.';
if ($data['tanggal_lahir'] !== '') { $date = DateTime::createFromFormat('!Y-m-d', $data['tanggal_lahir']); if (!$date || $date->format('Y-m-d') !== $data['tanggal_lahir'] || $date > new DateTime('today')) $errors[] = 'Tanggal lahir tidak valid.'; }
if ($data['jenis_kelamin'] !== '' && !in_array($data['jenis_kelamin'], ['Laki-laki','Perempuan'], true)) $errors[] = 'Jenis kelamin tidak valid.';
if ($data['no_hp'] !== '' && !preg_match('/^\d{8,15}$/', $data['no_hp'])) $errors[] = 'Nomor HP harus berupa 8 sampai 15 digit angka.';
if ($data['jurusan'] !== '' && !array_key_exists($data['jurusan'], majors())) $errors[] = 'Pilihan jurusan tidak valid.';
if ($data['tempat_lahir'] !== '' && mb_strlen($data['tempat_lahir']) > 50) $errors[] = 'Tempat lahir maksimal 50 karakter.';
if ($data['asal_sekolah'] !== '' && mb_strlen($data['asal_sekolah']) > 100) $errors[] = 'Asal sekolah maksimal 100 karakter.';
if ($data['alamat'] !== '' && mb_strlen($data['alamat']) > 1000) $errors[] = 'Alamat maksimal 1000 karakter.';

$specs = [
    'dokumen_kk' => ['label'=>'Kartu Keluarga', 'column'=>'dokumen_kk'],
    'dokumen_rapor' => ['label'=>'Rapor', 'column'=>'dokumen_rapor'],
    'dokumen_ijazah' => ['label'=>'Ijazah / SKL', 'column'=>'dokumen_ijazah'],
];
$mimeTypes = ['application/pdf'=>'pdf', 'image/jpeg'=>'jpg', 'image/png'=>'png'];
$uploadCandidates = [];
$documents = ['dokumen_kk'=>null, 'dokumen_rapor'=>null, 'dokumen_ijazah'=>null];
$maxFileSize = 2 * 1024 * 1024;
foreach ($specs as $input => $spec) {
    $file = $_FILES[$input] ?? null;
    if (!$file || !is_array($file)) continue;
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) continue;
    if ($error !== UPLOAD_ERR_OK || !isset($file['tmp_name'], $file['size']) || !is_string($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        $errors[] = "Berkas {$spec['label']} gagal diunggah.";
        continue;
    }
    if ((int)$file['size'] <= 0 || (int)$file['size'] > $maxFileSize) {
        $errors[] = "Berkas {$spec['label']} harus berukuran maksimal 2 MB.";
        continue;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($mimeTypes[$mime])) {
        $errors[] = "Berkas {$spec['label']} harus berupa PDF, JPG, atau PNG.";
        continue;
    }
    $uploadCandidates[$input] = ['tmp'=>$file['tmp_name'], 'ext'=>$mimeTypes[$mime], 'column'=>$spec['column']];
}

if ($errors) { $_SESSION['form_errors'] = $errors; $_SESSION['form_values'] = $data; header('Location: daftar.php'); exit; }

$uploadDir = __DIR__ . '/storage/uploads/';
if ($uploadCandidates && !is_dir($uploadDir) && !mkdir($uploadDir, 0750, true) && !is_dir($uploadDir)) {
    $_SESSION['form_errors'] = ['Folder penyimpanan dokumen belum dapat disiapkan.'];
    $_SESSION['form_values'] = $data;
    header('Location: daftar.php'); exit;
}
$storedFiles = [];
try {
    foreach ($uploadCandidates as $input => $candidate) {
        $filename = bin2hex(random_bytes(20)) . '.' . $candidate['ext'];
        if (!move_uploaded_file($candidate['tmp'], $uploadDir . $filename)) throw new RuntimeException('Berkas gagal dipindahkan ke penyimpanan.');
        $documents[$input] = $filename;
        $storedFiles[] = $filename;
    }

    $connection = db();
    $connection->begin_transaction();
    $stmt = $connection->prepare('INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, nomor_pendaftaran, dokumen_kk, dokumen_rapor, dokumen_ijazah) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $temporaryNumber = 'TMP-' . bin2hex(random_bytes(6));
    $stmt->bind_param('sssssssssssss', $data['nama_lengkap'], $data['nisn'], $data['tempat_lahir'], $data['tanggal_lahir'], $data['jenis_kelamin'], $data['alamat'], $data['asal_sekolah'], $data['no_hp'], $data['jurusan'], $temporaryNumber, $documents['dokumen_kk'], $documents['dokumen_rapor'], $documents['dokumen_ijazah']);
    $stmt->execute();
    $id = $stmt->insert_id;
    $number = 'PPDB-' . str_pad((string)$id, 8, '0', STR_PAD_LEFT);
    $updateNumber = $connection->prepare('UPDATE pendaftaran SET nomor_pendaftaran = ? WHERE id = ?');
    $updateNumber->bind_param('si', $number, $id);
    $updateNumber->execute();
    $connection->commit();
    $_SESSION['registration_success'] = ['id'=>$id, 'nomor_pendaftaran'=>$number, 'nama_lengkap'=>$data['nama_lengkap'], 'nisn'=>$data['nisn'], 'jurusan'=>$data['jurusan'], 'status_pendaftaran'=>'Baru'];
    header('Location: hasil.php'); exit;
} catch (mysqli_sql_exception|RuntimeException $exception) {
    if (isset($connection) && $connection instanceof mysqli) $connection->rollback();
    foreach ($storedFiles as $filename) if (is_file($uploadDir . $filename)) @unlink($uploadDir . $filename);
    if ($exception instanceof mysqli_sql_exception && $exception->getCode() === 1062) $errors[] = 'NISN ini sudah terdaftar. Pastikan kembali nomor NISN Anda.';
    else { error_log($exception->getMessage()); $errors[] = 'Pendaftaran belum dapat disimpan. Periksa koneksi database dan unggahan dokumen, lalu coba kembali.'; }
    $_SESSION['form_errors'] = $errors; $_SESSION['form_values'] = $data;
    header('Location: daftar.php'); exit;
}
