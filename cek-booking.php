<?php
require 'config.php'; require 'functions.php';
$kode = trim($_GET['kode'] ?? $_POST['kode'] ?? '');
$b = null;
if ($kode !== '') {
    $stmt = $pdo->prepare("SELECT b.*, k.nama AS nama_kamar, k.tipe FROM booking b JOIN kamar k ON k.id = b.kamar_id WHERE b.kode_booking = ?");
    $stmt->execute([$kode]);
    $b = $stmt->fetch();
    if (!$b) set_flash('error', 'Kode booking tidak ditemukan. Cek lagi kodenya, contoh: N3-20261210-001');
}
$judul_halaman = 'Cek Booking - ' . SITE_NAME;
require 'includes/header.php';
?>
<h1>Cek Status Booking</h1>
<p>Masukkan kode booking yang kamu dapat setelah booking (misal: <code>N3-20261210-001</code>).</p>

<form method="get" action="cek-booking.php" class="form-card">
  <label>Kode Booking</label>
  <input type="text" name="kode" required placeholder="N3-..." value="<?= e($kode) ?>">
  <button class="btn btn-primary" type="submit">Cek Status</button>
</form>

<?php if ($b): ?>
  <h2>Detail Booking</h2>
  <table class="table">
    <tr><th>Kode</th><td><strong><?= e($b['kode_booking']) ?></strong></td></tr>
    <tr><th>Nama tamu</th><td><?= e($b['nama_tamu']) ?></td></tr>
    <tr><th>Kamar</th><td><?= e($b['nama_kamar']) ?> (<?= e($b['tipe']) ?>)</td></tr>
    <tr><th>Check-in</th><td><?= tgl_indo($b['check_in']) ?></td></tr>
    <tr><th>Check-out</th><td><?= tgl_indo($b['check_out']) ?></td></tr>
    <tr><th>Lama / Tamu</th><td><?= (int)$b['jumlah_malam'] ?> malam / <?= (int)$b['jumlah_tamu'] ?> orang</td></tr>
    <tr><th>Total</th><td><strong><?= rupiah($b['total_harga']) ?></strong></td></tr>
    <tr><th>Status</th><td><?php [$label,$cls]=label_status($b['status']); ?><span class="badge <?= $cls ?>"><?= $label ?></span></td></tr>
    <?php if ($b['catatan']): ?><tr><th>Catatan</th><td><?= e($b['catatan']) ?></td></tr><?php endif; ?>
  </table>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
