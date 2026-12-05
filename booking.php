<?php
require 'config.php'; require 'functions.php';

$kamar_id = (int)($_GET['kamar_id'] ?? $_POST['kamar_id'] ?? 0);
$kamar = ambil_kamar($pdo, $kamar_id);
if (!$kamar) { set_flash('error', 'Pilih kamar dulu.'); header('Location: index.php'); exit; }

// Proses submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama_tamu'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telepon  = trim($_POST['telepon'] ?? '');
    $check_in = $_POST['check_in'] ?? '';
    $check_out= $_POST['check_out'] ?? '';
    $tamu     = (int)($_POST['jumlah_tamu'] ?? 1);
    $catatan  = trim($_POST['catatan'] ?? '');

    $error = '';
    if (strlen($nama) < 3) $error = 'Nama minimal 3 huruf.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Email tidak valid.';
    elseif (strlen($telepon) < 9) $error = 'Nomor HP tidak valid.';
    elseif (!$check_in || !$check_out || $check_out <= $check_in) $error = 'Tanggal check-out harus setelah check-in.';
    elseif (strtotime($check_in) < strtotime(date('Y-m-d'))) $error = 'Check-in tidak boleh tanggal yang sudah lewat.';
    elseif ($tamu < 1 || $tamu > $kamar['kapasitas']) $error = 'Jumlah tamu maksimal ' . $kamar['kapasitas'] . ' orang untuk kamar ini.';
    elseif (!kamar_tersedia($pdo, $kamar_id, $check_in, $check_out)) $error = 'Maaf, kamar ini sudah penuh di tanggal itu. Pilih tanggal lain.';

    if ($error) {
        set_flash('error', $error);
    } else {
        $malam = hitung_malam($check_in, $check_out);
        $total = $malam * $kamar['harga_per_malam'];
        $kode  = buat_kode_booking();

        $stmt = $pdo->prepare("
            INSERT INTO booking (kode_booking, kamar_id, nama_tamu, email, telepon, check_in, check_out, jumlah_tamu, jumlah_malam, total_harga, catatan, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([$kode, $kamar_id, $nama, $email, $telepon, $check_in, $check_out, $tamu, $malam, $total, $catatan]);
        header('Location: booking-sukses.php?kode=' . urlencode($kode));
        exit;
    }
    // Jika error, pakai input POST sebagai nilai form
    $check_in = $_POST['check_in']; $check_out = $_POST['check_out'];
} else {
    $check_in  = $_GET['check_in'] ?? date('Y-m-d');
    $check_out = $_GET['check_out'] ?? date('Y-m-d', strtotime('+1 day'));
}

$malam = max(1, hitung_malam($check_in, $check_out));
$total = $malam * $kamar['harga_per_malam'];
$judul_halaman = 'Booking ' . $kamar['nama'] . ' - ' . SITE_NAME;
require 'includes/header.php';
?>

<h1>Booking: <?= e($kamar['nama']) ?></h1>
<p class="muted"><?= rupiah($kamar['harga_per_malam']) ?> / malam &bull; Kapasitas <?= (int)$kamar['kapasitas'] ?> orang</p>

<div class="booking-layout">
<form method="post" action="booking.php" class="form-card">
  <input type="hidden" name="kamar_id" value="<?= (int)$kamar['id'] ?>">

  <label>Nama Lengkap *</label>
  <input type="text" name="nama_tamu" required minlength="3" placeholder="Nama sesuai KTP" value="<?= e($_POST['nama_tamu'] ?? '') ?>">

  <label>Email *</label>
  <input type="email" name="email" required placeholder="nama@email.com" value="<?= e($_POST['email'] ?? '') ?>">

  <label>No. HP / WhatsApp *</label>
  <input type="tel" name="telepon" required placeholder="08xxxxxxxxxx" value="<?= e($_POST['telepon'] ?? '') ?>">

  <div class="row2">
    <div>
      <label>Check-in *</label>
      <input type="date" name="check_in" id="check_in" value="<?= e($check_in) ?>" min="<?= date('Y-m-d') ?>" required>
    </div>
    <div>
      <label>Check-out *</label>
      <input type="date" name="check_out" id="check_out" value="<?= e($check_out) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
    </div>
  </div>

  <label>Jumlah Tamu *</label>
  <select name="jumlah_tamu">
    <?php for ($i = 1; $i <= $kamar['kapasitas']; $i++): ?>
      <option value="<?= $i ?>"><?= $i ?> orang</option>
    <?php endfor; ?>
  </select>

  <label>Catatan (opsional)</label>
  <textarea name="catatan" rows="3" placeholder="Misal: minta kamar lantai atas, bawa anak kecil..."><?= e($_POST['catatan'] ?? '') ?></textarea>

  <button type="submit" class="btn btn-primary btn-lg">Konfirmasi Booking — <span id="total-label"><?= rupiah($total) ?></span></button>
  <p class="muted">Status awal: <strong>Menunggu Konfirmasi</strong>. Admin akan menghubungi kamu via WhatsApp/email.</p>
</form>

<aside class="summary">
  <h3>Ringkasan</h3>
  <p><strong><?= e($kamar['nama']) ?></strong><br><?= e($kamar['tipe']) ?> &bull; <?= e($kamar['ukuran']) ?></p>
  <p>Check-in: <strong><?= tgl_indo($check_in) ?></strong><br>Check-out: <strong><?= tgl_indo($check_out) ?></strong><br>Lama menginap: <strong><span id="malam-label"><?= $malam ?></span> malam</strong></p>
  <p>Harga / malam: <?= rupiah($kamar['harga_per_malam']) ?><br><strong>Total: <span id="total-summary"><?= rupiah($total) ?></span></strong></p>
  <p class="muted">Check-in 14:00 &bull; Check-out 12:00</p>
</aside>
</div>

<script>
const harga = <?= (int)$kamar['harga_per_malam'] ?>;
function updateTotal(){
  const ci = new Date(document.getElementById('check_in').value);
  const co = new Date(document.getElementById('check_out').value);
  const malam = Math.max(1, Math.round((co - ci) / 86400000) || 1);
  const total = malam * harga;
  const fmt = 'Rp ' + total.toLocaleString('id-ID');
  document.getElementById('total-label').textContent = fmt;
  document.getElementById('total-summary').textContent = fmt;
  document.getElementById('malam-label').textContent = malam;
}
document.getElementById('check_in').addEventListener('change', updateTotal);
document.getElementById('check_out').addEventListener('change', updateTotal);
</script>

<?php require 'includes/footer.php'; ?>
