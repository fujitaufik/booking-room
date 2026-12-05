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
  <div class="hero-inner">
    <span class="eyebrow">Hotel Boutique &bull; Nyaman &bull; Harga Jelas</span>
    <h1>Menginap Nyaman, <em>Booking-nya Gampang.</em></h1>
    <p class="lead">Pilih kamar favoritmu, isi tanggal, dan langsung dapat kode booking. Tanpa ribet, tanpa antre, tanpa biaya tersembunyi.</p>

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
      <button type="submit" class="btn btn-primary btn-lg">Cari Kamar &rarr;</button>
    </form>

    <div class="hero-trust">
      <span><b>&#10003;</b> 6 tipe kamar</span>
      <span><b>&#10003;</b> WiFi gratis</span>
      <span><b>&#10003;</b> Check-in 14:00</span>
      <span><b>&#10003;</b> Bayar di tempat</span>
    </div>
  </div>
</section>

<section id="kamar" class="section">
  <div class="section-head left">
    <span class="eyebrow" style="color:var(--gold);background:var(--gold-soft);border-color:var(--line)">Pilihan Kamar</span>
    <h2>Kamar Pilihan untuk Setiap Perjalanan</h2>
    <p class="sub"><?= ($check_in && $check_out) ? 'Tersedia ' . tgl_indo($check_in) . ' s/d ' . tgl_indo($check_out) . ' — harga per malam sudah termasuk fasilitas di bawah.' : 'Dari kamar hemat untuk solo traveler sampai suite mewah untuk keluarga. Harga per malam sudah termasuk fasilitas di bawah.' ?></p>
  </div>

  <?php if (empty($kamar_list)): ?>
    <div class="alert alert-error">Maaf, tidak ada kamar yang cocok / tersedia di tanggal itu. Coba tanggal lain.</div>
  <?php endif; ?>

  <div class="grid">
    <?php foreach ($kamar_list as $k): ?>
      <?php $chips = array_slice(array_map('trim', explode(',', $k['fasilitas'])), 0, 4); ?>
      <article class="card">
        <div class="card-media">
          <?php if ($k['gambar']): ?>
            <img src="<?= e($k['gambar']) ?>" alt="<?= e($k['nama']) ?>" loading="lazy">
          <?php endif; ?>
          <div class="price-tag"><small>Mulai dari</small><?= rupiah($k['harga_per_malam']) ?> <span style="font-weight:400;font-size:12px">/ malam</span></div>
        </div>
        <div class="card-body">
          <span class="tipe"><?= e($k['tipe']) ?></span>
          <h3><?= e($k['nama']) ?></h3>
          <p class="muted"><?= e(mb_strimwidth($k['deskripsi'], 0, 110, '...')) ?></p>
          <div class="meta-row"><span>&#128101; <?= (int)$k['kapasitas'] ?> orang</span><span>&#128207; <?= e($k['ukuran']) ?></span><span>&#128716; <?= (int)$k['jumlah_unit'] ?> unit</span></div>
          <div class="chips">
            <?php foreach ($chips as $c): ?><span class="chip"><?= e($c) ?></span><?php endforeach; ?>
          </div>
          <div class="card-footer">
            <div><span class="harga"><?= rupiah($k['harga_per_malam']) ?></span><span class="muted"> / malam</span></div>
            <a class="btn btn-dark" href="kamar.php?id=<?= (int)$k['id'] ?><?= $check_in ? '&check_in=' . e($check_in) . '&check_out=' . e($check_out) : '' ?>">Lihat &amp; Booking</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section id="kenapa-kami" class="section">
  <div class="section-head">
    <span class="eyebrow" style="color:var(--gold);background:var(--gold-soft);border-color:var(--line)">Kenapa N3 Stay</span>
    <h2>Semua yang Kamu Butuhkan, Sudah Termasuk</h2>
    <p>Tidak ada biaya tersembunyi. Yang tertulis di halaman kamar, itu yang kamu dapat.</p>
  </div>
  <div class="features">
    <div class="feature"><div class="feature-icon">&#128246;</div><h3>WiFi Cepat &amp; Gratis</h3><p>Internet stabil di semua kamar, cocok untuk kerja maupun streaming.</p></div>
    <div class="feature"><div class="feature-icon">&#10003;</div><h3>Booking Instan</h3><p>Pilih tanggal, isi data, langsung dapat kode booking. Konfirmasi cepat oleh admin.</p></div>
    <div class="feature"><div class="feature-icon">&#128184;</div><h3>Harga Transparan</h3><p>Total dihitung jelas: jumlah malam &times; harga kamar. Bayar di tempat atau transfer.</p></div>
    <div class="feature"><div class="feature-icon">&#128715;</div><h3>Kamar Bersih &amp; Rapi</h3><p>Setiap kamar dibersihkan dan dicek sebelum tamu berikutnya check-in.</p></div>
  </div>
</section>

<section class="section">
  <div class="section-head">
    <span class="eyebrow" style="color:var(--gold);background:var(--gold-soft);border-color:var(--line)">Cara Booking</span>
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
  <h2>Siap Menginap Malam Ini?</h2>
  <p>Kamar tersedia bisa berubah cepat di akhir pekan — amankan tanggalmu sekarang.</p>
  <a class="btn btn-primary btn-lg" href="#kamar">Lihat Kamar Tersedia &rarr;</a>
</section>

<?php require 'includes/footer.php'; ?>
