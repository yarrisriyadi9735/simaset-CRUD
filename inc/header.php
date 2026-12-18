<?php
// Bagian atas halaman: CSS Bootstrap dan menu navigasi
$title = $title ?? 'SIMASET'; $active = $active ?? ''; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> - SIMASET</title>
<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php /* Menu navigasi */ ?>
<nav class="navbar navbar-expand-md navbar-dark bg-primary border-bottom border-warning border-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">SIMASET</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="menu">
      <div class="navbar-nav ms-auto">
        <?php foreach (['index' => 'Beranda', 'pengguna' => 'Daftar Pengguna', 'produk' => 'Daftar Produk'] as $page => $label): ?>
          <a class="nav-link <?= $active === $page ? 'active' : '' ?>" href="<?= $page ?>.php"><?= $label ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</nav>
<?php /* Isi halaman dan judul */ ?>
<main class="container py-4">
<h1 class="h3 fw-bold mb-4"><?= e($title) ?></h1>
