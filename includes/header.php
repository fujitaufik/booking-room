<?php require_once __DIR__ . '/../config.php'; require_once __DIR__ . '/../functions.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($judul_halaman ?? SITE_NAME . ' - ' . SITE_TAGLINE) ?></title>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <a class="logo" href="<?= e(BASE_URL) ?>/index.php">🏨 <?= e(SITE_NAME) ?></a>
    <nav>
      <a href="<?= e(BASE_URL) ?>/index.php">Beranda</a>
      <a href="<?= e(BASE_URL) ?>/index.php#kamar">Kamar</a>
      <a href="<?= e(BASE_URL) ?>/cek-booking.php">Cek Booking</a>
      <a href="<?= e(BASE_URL) ?>/admin/login.php">Admin</a>
    </nav>
  </div>
</header>
<main class="container">
<?php if ($msg = flash('sukses')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>
