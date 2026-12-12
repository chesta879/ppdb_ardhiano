<?php
require_once dirname(__DIR__) . '/config.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf(); $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $select = db()->prepare('SELECT dokumen_kk, dokumen_rapor, dokumen_ijazah FROM pendaftaran WHERE id = ?');
    $select->bind_param('i', $id); $select->execute(); $row = $select->get_result()->fetch_assoc();
    $stmt = db()->prepare('DELETE FROM pendaftaran WHERE id = ?'); $stmt->bind_param('i', $id); $stmt->execute();
    if ($row) remove_registration_files($row);
}
header('Location: index.php'); exit;
