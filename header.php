<?php
$pageTitle = $pageTitle ?? 'PPDB | SMK PGRI 2 Ponorogo';
$activePage = $activePage ?? '';
$appBase = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') ? '../' : '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#183b32">
  <title><?= e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e($appBase) ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
  <nav class="navbar navbar-expand-lg container py-3" aria-label="Navigasi utama">
    <a class="brand" href="<?= e($appBase) ?>index.php"><img class="brand-logo" src="<?= e($appBase) ?>assets/images/logo-smk-pgri-2.jpg" alt="Logo SMK PGRI 2 Ponorogo"><span><strong>SMK PGRI 2</strong><small>PONOROGO · PPDB</small></span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse justify-content-end" id="navMenu">
      <div class="navbar-nav align-items-lg-center gap-lg-3">
        <a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="<?= e($appBase) ?>index.php#beranda">Beranda</a>
        <a class="nav-link" href="<?= e($appBase) ?>index.php#jurusan">Jurusan</a>
        <a class="nav-link" href="<?= e($appBase) ?>index.php#jalur">Biaya</a>
        <?php if ($activePage === 'home'): ?><button class="nav-link nav-brochure" type="button" data-bs-toggle="modal" data-bs-target="#brochureModal">Brosur</button><?php else: ?><a class="nav-link" href="<?= e($appBase) ?>index.php?brosur=1#brosur">Brosur</a><?php endif; ?>
        <a class="nav-link" href="<?= e($appBase) ?>index.php#kontak">Kontak</a>
        <a class="nav-link" href="<?= e($appBase) ?>cek-status.php">Cek status</a>
        <a class="nav-admin" href="<?= e($appBase) ?>admin/login.php">Login admin</a>
        <a class="btn btn-coral btn-sm px-4" href="<?= e($appBase) ?>daftar.php">Daftar sekarang <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </nav>
</header>
<main>
