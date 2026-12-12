<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$column = (string)($_GET['berkas'] ?? '');
$allowed = ['dokumen_kk'=>'Kartu-Keluarga', 'dokumen_rapor'=>'Rapor', 'dokumen_ijazah'=>'Ijazah-SKL'];
if (!$id || !isset($allowed[$column])) { http_response_code(404); exit('Berkas tidak ditemukan.'); }
$stmt = db()->prepare("SELECT {$column} AS filename FROM pendaftaran WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row || !$row['filename'] || !preg_match('/^[a-f0-9]{40}\.(pdf|jpg|png)$/', $row['filename'])) { http_response_code(404); exit('Berkas tidak ditemukan.'); }
$path = dirname(__DIR__) . '/storage/uploads/' . $row['filename'];
if (!is_file($path)) { http_response_code(404); exit('Berkas tidak ditemukan.'); }
$extension = pathinfo($path, PATHINFO_EXTENSION);
$mime = ['pdf'=>'application/pdf','jpg'=>'image/jpeg','png'=>'image/png'][$extension];
header('X-Content-Type-Options: nosniff');
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="' . $allowed[$column] . '-' . (int)$id . '.' . $extension . '"');
readfile($path);
exit;
