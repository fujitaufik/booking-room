<?php require_once __DIR__ . '/../config.php'; require_once __DIR__ . '/../functions.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= e(SITE_NAME) ?> — <?= e(SITE_TAGLINE) ?>. Pilih kamar, isi tanggal, langsung dapat kode booking.">
<title><?= e($judul_halaman ?? SITE_NAME . ' - ' . SITE_TAGLINE) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <a class="logo" href="<?= e(BASE_URL) ?>/index.php"><span class="logo-mark">N</span><span>N3 Stay</span></a>
    <button class="menu-btn" type="button" aria-label="Buka menu" aria-expanded="false">&#9776;</button>
    <nav id="main-nav">
      <a href="<?= e(BASE_URL) ?>/index.php">Home</a>
      <a href="<?= e(BASE_URL) ?>/index.php#kamar">Kamar</a>
      <a href="<?= e(BASE_URL) ?>/index.php#kenapa-kami">Kenapa Kami</a>
      <a href="<?= e(BASE_URL) ?>/cek-booking.php">Cek Booking</a>
      <a class="nav-cta" href="<?= e(BASE_URL) ?>/index.php#kamar">Booking</a>
    </nav>
  </div>
</header>
<main class="container">
<?php if ($msg = flash('sukses')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>
