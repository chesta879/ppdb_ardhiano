<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();
$majors = majors();
$statuses = registration_statuses();
$query = trim((string)($_GET['q'] ?? ''));
$major = (string)($_GET['jurusan'] ?? '');
$status = (string)($_GET['status'] ?? '');
$where = [];
$types = '';
$params = [];
if ($query !== '') { $where[] = '(nama_lengkap LIKE ? OR nisn LIKE ? OR asal_sekolah LIKE ? OR nomor_pendaftaran LIKE ?)'; $like = "%$query%"; array_push($params, $like, $like, $like, $like); $types .= 'ssss'; }
if (isset($majors[$major])) { $where[] = 'jurusan = ?'; $params[] = $major; $types .= 's'; }
if (isset($statuses[$status])) { $where[] = 'status_pendaftaran = ?'; $params[] = $status; $types .= 's'; }
$sql = 'SELECT nomor_pendaftaran, nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, status_pendaftaran, catatan_admin, tanggal_daftar FROM pendaftaran' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY tanggal_daftar DESC';
$stmt = db()->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$rows = $stmt->get_result();
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="pendaftar-ppdb-' . date('Ymd-His') . '.csv"');
$out = fopen('php://output', 'wb');
fwrite($out, chr(239) . chr(187) . chr(191));
fputcsv($out, ['Nomor Pendaftaran','Nama Lengkap','NISN','Tempat Lahir','Tanggal Lahir','Jenis Kelamin','Alamat','Asal Sekolah','Nomor HP','Jurusan','Status','Catatan Admin','Tanggal Daftar'], ';');
while ($row = $rows->fetch_assoc()) {
    foreach ($row as &$value) if (is_string($value) && preg_match('/^[=+@\-\t\r]/', $value)) $value = "'" . $value;
    unset($value);
    fputcsv($out, array_values($row), ';');
}
fclose($out);
exit;
