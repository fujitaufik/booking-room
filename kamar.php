<?php
require 'config.php'; require 'functions.php';
$id = (int)($_GET['id'] ?? 0);
$kamar = ambil_kamar($pdo, $id);
if (!$kamar) { set_flash('error', 'Kamar tidak ditemukan.'); header('Location: index.php'); exit; }

$check_in  = $_GET['check_in'] ?? date('Y-m-d');
$check_out = $_GET['check_out'] ?? date('Y-m-d', strtotime('+1 day'));
$malam = max(1, hitung_malam($check_in, $check_out));
$tersedia = kamar_tersedia($pdo, $id, $check_in, $check_out);

$judul_halaman = $kamar['nama'] . ' - ' . SITE_NAME;
require 'includes/header.php';
?>

<a href="index.php">&larr; Kembali ke daftar kamar</a>

<article class="detail">
  <?php if ($kamar['gambar']): ?><img class="detail-img" src="<?= e($kamar['gambar']) ?>" alt="<?= e($kamar['nama']) ?>"><?php endif; ?>
  <div>
    <span class="tipe"><?= e($kamar['tipe']) ?></span>
    <h1><?= e($kamar['nama']) ?></h1>
    <p><?= e($kamar['deskripsi']) ?></p>
    <p>👥 Kapasitas: <strong><?= (int)$kamar['kapasitas'] ?> orang</strong> &nbsp;•&nbsp; 📐 Ukuran: <strong><?= e($kamar['ukuran']) ?></strong><br>
    ✨ Fasilitas: <?= e($kamar['fasilitas']) ?><br>
    🛏️ Unit tersedia: <strong><?= (int)$kamar['jumlah_unit'] ?></strong></p>
    <p class="harga-besar"><?= rupiah($kamar['harga_per_malam']) ?> <span class="muted">/ malam</span></p>
    <p>
      <?php if ($tersedia): ?><span class="badge badge-success">Tersedia <?= tgl_indo($check_in) ?> – <?= tgl_indo($check_out) ?> (<?= $malam ?> malam)</span>
      <?php else: ?><span class="badge badge-danger">Tidak tersedia di tanggal itu — coba tanggal lain</span><?php endif; ?>
    </p>
    <p>Total estimasi <?= $malam ?> malam: <strong><?= rupiah($kamar['harga_per_malam'] * $malam) ?></strong></p>
    <a class="btn btn-primary btn-lg" href="booking.php?kamar_id=<?= (int)$kamar['id'] ?>&check_in=<?= e($check_in) ?>&check_out=<?= e($check_out) ?>">Booking Kamar Ini</a>
  </div>
</article>

<?php require 'includes/footer.php'; ?>
