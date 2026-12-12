<?php
declare(strict_types=1);

// Sesuaikan kredensial ini jika konfigurasi MySQL XAMPP Anda berbeda.
const DB_HOST = 'localhost';
const DB_NAME = 'db_ppdb';
const DB_USER = 'root';
const DB_PASS = '';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function db(): mysqli
{
    static $connection = null;
    if ($connection instanceof mysqli) return $connection;
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $connection->set_charset('utf8mb4');
    return $connection;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function majors(): array
{
    return [
        'DKV' => 'Desain Komunikasi Visual',
        'RPL' => 'Rekayasa Perangkat Lunak',
        'TAB' => 'Teknik Alat Berat',
        'TBKR' => 'Teknik Bodi Kendaraan Ringan',
        'TKR' => 'Teknik Kendaraan Ringan',
        'TKJ' => 'Teknik Komputer dan Jaringan',
        'TPM' => 'Teknik Pemesinan (TP / TPM)',
        'TPL' => 'Teknik Pengelasan',
        'TSM' => 'Teknik Sepeda Motor',
    ];
}

function registration_statuses(): array
{
    return [
        'Baru' => 'Pendaftaran baru diterima',
        'Sedang Diverifikasi' => 'Data dan dokumen sedang diperiksa',
        'Diterima' => 'Pendaftaran diterima',
        'Perlu Perbaikan' => 'Ada data atau dokumen yang perlu diperbaiki',
    ];
}

function remove_registration_files(array $row): void
{
    $uploadDir = __DIR__ . '/storage/uploads/';
    foreach (['dokumen_kk', 'dokumen_rapor', 'dokumen_ijazah'] as $column) {
        $filename = $row[$column] ?? '';
        if (is_string($filename) && preg_match('/^[a-f0-9]{40}\.(pdf|jpg|png)$/', $filename)) {
            $path = $uploadDir . $filename;
            if (is_file($path)) @unlink($path);
        }
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        exit('Permintaan tidak dapat diverifikasi. Silakan kembali dan coba lagi.');
    }
}

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) { $_SESSION['flash'][$key] = $message; return null; }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}
