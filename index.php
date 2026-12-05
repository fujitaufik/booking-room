<?php
$judul_halaman = 'N3 Stay - Booking Kamar Hotel Online';
require 'includes/header.php';

// Filter pencarian
$check_in  = $_GET['check_in'] ?? '';
$check_out = $_GET['check_out'] ?? '';
$tamu      = (int)($_GET['tamu'] ?? 0);

$kamar_list = semua_kamar($pdo);

// Jika ada tanggal, saring kamar yang tersedia di tanggal itu
if ($check_in && $check_out && $check_out > $check_in) {
    $kamar_list = array_values(array_filter($kamar_list, function($k) use ($pdo, $check_in, $check_out) {
        return kamar_tersedia($pdo, $k['id'], $check_in, $check_out);
    }));
}
if ($tamu > 0) {
    $kamar_list = array_values(array_filter($kamar_list, fn($k) => $k['kapasitas'] >= $tamu));
}
?>

<section class="hero">
  <h1>Booking Kamar, Gampang &amp; Cepat</h1>
  <p>Pilih kamar, isi tanggal, langsung dapat kode booking. Tanpa ribet, tanpa antre.</p>

  <form class="search-box" method="get" action="index.php#kamar">
    <div>
      <label>Check-in</label>
      <input type="date" name="check_in" value="<?= e($check_in) ?>" min="<?= date('Y-m-d') ?>" required>
    </div>
    <div>
      <label>Check-out</label>
      <input type="date" name="check_out" value="<?= e($check_out) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
    </div>
    <div>
      <label>Tamu</label>
      <select name="tamu">
        <option value="0">Semua</option>
        <?php for ($i = 1; $i <= 6; $i++): ?>
          <option value="<?= $i ?>" <?= $tamu === $i ? 'selected' : '' ?>><?= $i ?> orang</option>
        <?php endfor; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Cari Kamar</button>
  </form>
</section>

<section id="kamar">
  <h2>Daftar Kamar <?= ($check_in && $check_out) ? '— Tersedia ' . tgl_indo($check_in) . ' s/d ' . tgl_indo($check_out) : '' ?></h2>

  <?php if (empty($kamar_list)): ?>
    <div class="alert alert-error">Maaf, tidak ada kamar yang cocok / tersedia di tanggal itu. Coba tanggal lain.</div>
  <?php endif; ?>

  <div class="grid">
    <?php foreach ($kamar_list as $k): ?>
      <article class="card">
        <?php if ($k['gambar']): ?>
          <img src="<?= e($k['gambar']) ?>" alt="<?= e($k['nama']) ?>" loading="lazy">
        <?php endif; ?>
        <div class="card-body">
          <span class="tipe"><?= e($k['tipe']) ?></span>
          <h3><?= e($k['nama']) ?></h3>
          <p class="muted"><?= e(mb_strimwidth($k['deskripsi'], 0, 110, '...')) ?></p>
          <p class="fasilitas">👥 <?= (int)$k['kapasitas'] ?> orang &nbsp;•&nbsp; 📐 <?= e($k['ukuran']) ?><br>✨ <?= e($k['fasilitas']) ?></p>
          <div class="card-footer">
            <div><span class="harga"><?= rupiah($k['harga_per_malam']) ?></span><span class="muted"> / malam</span></div>
            <a class="btn btn-primary" href="kamar.php?id=<?= (int)$k['id'] ?><?= $check_in ? '&check_in=' . e($check_in) . '&check_out=' . e($check_out) : '' ?>">Lihat &amp; Booking</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="info">
  <h2>Cara Booking</h2>
  <ol>
    <li>Pilih tanggal check-in &amp; check-out, lalu pilih kamar.</li>
    <li>Isi nama, email, dan nomor HP di form booking.</li>
    <li>Simpan <strong>kode booking</strong> yang muncul — pakai kode itu untuk cek status di menu <strong>Cek Booking</strong>.</li>
    <li>Admin akan konfirmasi. Pembayaran bisa di tempat atau transfer.</li>
  </ol>
</section>

<?php require 'includes/footer.php'; ?>
