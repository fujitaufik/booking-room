<?php
require 'config.php'; require 'functions.php';
$kode = $_GET['kode'] ?? '';
$stmt = $pdo->prepare("SELECT b.*, k.nama AS nama_kamar, k.tipe FROM booking b JOIN kamar k ON k.id = b.kamar_id WHERE b.kode_booking = ?");
$stmt->execute([$kode]);
$b = $stmt->fetch();
if (!$b) { set_flash('error', 'Kode booking tidak ditemukan.'); header('Location: cek-booking.php'); exit; }
$judul_halaman = 'Booking Berhasil - ' . SITE_NAME;
require 'includes/header.php';
?>
<div class="success-box">
  <h1>✅ Booking Berhasil!</h1>
  <p>Terima kasih, <strong><?= e($b['nama_tamu']) ?></strong>. Booking kamu sudah kami terima dengan status <strong>Menunggu Konfirmasi</strong>.</p>
  <p class="kode">Kode Booking: <strong><?= e($b['kode_booking']) ?></strong></p>
  <p class="muted">Simpan kode ini. Kamu bisa cek status kapan saja di menu Cek Booking.</p>
</div>

<table class="table">
  <tr><th>Kamar</th><td><?= e($b['nama_kamar']) ?> (<?= e($b['tipe']) ?>)</td></tr>
  <tr><th>Check-in</th><td><?= tgl_indo($b['check_in']) ?> — 14:00</td></tr>
  <tr><th>Check-out</th><td><?= tgl_indo($b['check_out']) ?> — 12:00</td></tr>
  <tr><th>Lama menginap</th><td><?= (int)$b['jumlah_malam'] ?> malam</td></tr>
  <tr><th>Tamu</th><td><?= (int)$b['jumlah_tamu'] ?> orang</td></tr>
  <tr><th>Total harga</th><td><strong><?= rupiah($b['total_harga']) ?></strong></td></tr>
  <tr><th>Status</th><td><?php [$label,$cls]=label_status($b['status']); ?><span class="badge <?= $cls ?>"><?= $label ?></span></td></tr>
</table>

<p><a class="btn btn-primary" href="cek-booking.php?kode=<?= e($b['kode_booking']) ?>">Cek Status Booking</a>
<a class="btn" href="index.php">Kembali ke Beranda</a></p>

<?php require 'includes/footer.php'; ?>
