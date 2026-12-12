<?php
require_once dirname(__DIR__) . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf();
unset($_SESSION['admin_id'], $_SESSION['admin_name']); session_regenerate_id(true); header('Location: login.php'); exit;
