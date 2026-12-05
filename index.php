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

// Kamar unggulan: harga tertinggi
$unggulan = null;
foreach ($kamar_list as $k) {
    if ($unggulan === null || $k['harga_per_malam'] > $unggulan['harga_per_malam']) $unggulan = $k;
}
?>

<section class="hero">
  <div class="hero-inner">
    <span class="eyebrow">Booking Kamar &bull; Cepat &bull; Fleksibel</span>
    <h1>Butuh Kamar Cepat?<br><em>Booking Sekarang,</em> Istirahat Tanpa Ribet.</h1>
    <p class="lead">Pilih tanggal, pilih kamar, langsung dapat kode booking. Harga jelas per malam, tanpa biaya tersembunyi.</p>
    <div class="duration-pills">
      <span>Full Day</span>
      <span>Check-in 14:00</span>
      <span>Bayar di Tempat</span>
    </div>
  </div>
</section>

<div class="search-wrap">
  <form class="search-box" method="get" action="index.php#kamar">
    <div class="field">
      <label>Check-in</label>
      <input type="date" name="check_in" value="<?= e($check_in) ?>" min="<?= date('Y-m-d') ?>" required>
    </div>
    <div class="field">
      <label>Check-out</label>
      <input type="date" name="check_out" value="<?= e($check_out) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
    </div>
    <div class="field">
      <label>Tamu</label>
      <select name="tamu">
        <option value="0">Semua</option>
        <?php for ($i = 1; $i <= 6; $i++): ?>
          <option value="<?= $i ?>" <?= $tamu === $i ? 'selected' : '' ?>><?= $i ?> orang</option>
        <?php endfor; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary btn-search">&#128269; Cari</button>
  </form>
  <div class="hero-trust">
    <span>&#10003; 6 tipe kamar</span>
    <span>&#10003; WiFi gratis</span>
    <span>&#10003; Harga transparan</span>
    <span>&#10003; Konfirmasi cepat</span>
  </div>
</div>

<section class="section">
  <div class="section-head-row">
    <div>
      <span class="eyebrow" style="color:var(--red);background:#fff0f1;border-color:#fecdd3">Jelajahi Berdasarkan Tipe</span>
      <h2>Cari Kamar Sesuai Kebutuhanmu</h2>
    </div>
  </div>
  <div class="explore">
    <?php foreach ($kamar_list as $k): ?>
      <a class="explore-card" href="kamar.php?id=<?= (int)$k['id'] ?>">
        <?php if ($k['gambar']): ?><img src="<?= e($k['gambar']) ?>" alt="<?= e($k['tipe']) ?>" loading="lazy"><?php endif; ?>
        <span><?= e($k['tipe']) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php if ($unggulan): ?>
<section class="section">
  <div class="featured">
    <div class="featured-media">
      <span class="badge-new">KAMAR UNGGULAN</span>
      <?php if ($unggulan['gambar']): ?><img src="<?= e($unggulan['gambar']) ?>" alt="<?= e($unggulan['nama']) ?>"><?php endif; ?>
    </div>
    <div class="featured-body">
      <span class="label-mini">Kamar Unggulan &bull; N3 Stay</span>
      <h3><?= e($unggulan['nama']) ?></h3>
      <p class="muted">&#128205; <?= e($unggulan['ukuran']) ?> &bull; &#128101; <?= (int)$unggulan['kapasitas'] ?> orang &bull; <?= (int)$unggulan['jumlah_unit'] ?> unit tersedia</p>
      <p><?= e($unggulan['deskripsi']) ?></p>
      <div><span class="label-mini">Mulai dari</span><div class="price-big"><?= rupiah($unggulan['harga_per_malam']) ?> <span style="font-size:15px;font-weight:600;color:var(--muted)">/ malam</span></div></div>
      <div><a class="btn btn-primary" href="kamar.php?id=<?= (int)$unggulan['id'] ?>">Lihat Kamar &rarr;</a></div>
    </div>
  </div>
</section>
<?php endif; ?>

<section id="kamar" class="section">
  <div class="section-head-row">
    <div>
      <span class="eyebrow" style="color:var(--red);background:#fff0f1;border-color:#fecdd3">Kamar Pilihan</span>
      <h2>Pilihan Kamar Terbaik Untukmu</h2>
    </div>
    <a class="link-more" href="#kamar">Lihat Semua Kamar &rarr;</a>
  </div>

  <?php if (empty($kamar_list)): ?>
    <div class="alert alert-error">Maaf, tidak ada kamar yang cocok / tersedia di tanggal itu. Coba tanggal lain.</div>
  <?php endif; ?>

  <div class="grid">
    <?php foreach ($kamar_list as $k): ?>
      <article class="card">
        <div class="card-media">
          <?php if ($k['gambar']): ?>
            <img src="<?= e($k['gambar']) ?>" alt="<?= e($k['nama']) ?>" loading="lazy">
          <?php endif; ?>
        </div>
        <div class="card-body">
          <span class="tipe">N3 Stay</span>
          <h3><?= e($k['nama']) ?></h3>
          <p class="muted"><?= e($k['ukuran']) ?> &bull; <?= (int)$k['kapasitas'] ?> orang</p>
          <p class="fasilitas"><?= e(mb_strimwidth($k['fasilitas'], 0, 80, '...')) ?></p>
          <div class="card-footer">
            <div><span class="label-mini">Mulai dari</span><br><span class="harga"><?= rupiah($k['harga_per_malam']) ?></span><span class="muted"> / malam</span></div>
            <a class="btn btn-primary" href="kamar.php?id=<?= (int)$k['id'] ?><?= $check_in ? '&check_in=' . e($check_in) . '&check_out=' . e($check_out) : '' ?>">Booking</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section id="kenapa-kami" class="section advantage">
  <div class="section-head">
    <span class="eyebrow">Mengapa Pilih N3 Stay?</span>
    <h2>Booking Fleksibel, Makin Praktis</h2>
    <p>Semua yang kamu butuhkan untuk menginap tenang — tanpa ribet.</p>
  </div>
  <div class="advantage-grid">
    <div class="adv-card"><span class="adv-num">01</span><h3>Booking Fleksibel</h3><p>Pilih tanggal check-in dan check-out sesukamu, langsung dapat kode booking.</p></div>
    <div class="adv-card"><span class="adv-num">02</span><h3>Aman &amp; Terpercaya</h3><p>Data booking tersimpan rapi, status bisa dicek kapan saja dengan kode booking.</p></div>
    <div class="adv-card"><span class="adv-num">03</span><h3>Harga Transparan</h3><p>Total dihitung jelas: jumlah malam &times; harga kamar. Tanpa biaya tersembunyi.</p></div>
    <div class="adv-card"><span class="adv-num">04</span><h3>WiFi Cepat</h3><p>Internet gratis di semua kamar, cocok untuk kerja maupun streaming.</p></div>
    <div class="adv-card"><span class="adv-num">05</span><h3>Kamar Bersih &amp; Nyaman</h3><p>Setiap kamar dibersihkan dan dicek sebelum tamu berikutnya check-in.</p></div>
    <div class="adv-card"><span class="adv-num">06</span><h3>Fasilitas Lengkap</h3><p>AC, TV, dan water heater — sesuai fasilitas di tiap tipe kamar.</p></div>
  </div>
</section>

<section class="section">
  <div class="section-head">
    <span class="eyebrow">Info &amp; Cara Booking</span>
    <h2>Empat Langkah, Selesai</h2>
  </div>
  <div class="steps">
    <div class="step"><div class="step-num">1</div><h3>Pilih Tanggal</h3><p>Isi check-in, check-out, dan jumlah tamu di atas, lalu cari kamar yang tersedia.</p></div>
    <div class="step"><div class="step-num">2</div><h3>Pilih Kamar</h3><p>Bandingkan tipe, harga, dan fasilitas, lalu buka detail kamar favoritmu.</p></div>
    <div class="step"><div class="step-num">3</div><h3>Isi Data</h3><p>Nama, email, dan nomor HP/WA. Total harga langsung terhitung otomatis.</p></div>
    <div class="step"><div class="step-num">4</div><h3>Simpan Kode Booking</h3><p>Kode booking muncul setelah booking. Cek statusnya kapan saja di menu Cek Booking.</p></div>
  </div>
</section>

<section class="cta-band">
  <div>
    <h2>Booking Lebih Cepat dengan N3 Stay</h2>
    <p>Kamar tersedia bisa berubah cepat di akhir pekan — amankan tanggalmu sekarang.</p>
  </div>
  <div class="cta-actions">
    <a class="btn btn-lg" href="#kamar">Explore Rooms</a>
    <a class="btn btn-lg btn-outline" href="cek-booking.php">Cek Booking</a>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
