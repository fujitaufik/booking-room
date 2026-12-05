<?php
require 'auth.php';

// Tambah kamar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $stmt = $pdo->prepare("INSERT INTO kamar (nama, tipe, deskripsi, harga_per_malam, kapasitas, ukuran, fasilitas, gambar, jumlah_unit) VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
        trim($_POST['nama']), trim($_POST['tipe']), trim($_POST['deskripsi']),
        (int)$_POST['harga_per_malam'], (int)$_POST['kapasitas'], trim($_POST['ukuran']),
        trim($_POST['fasilitas']), trim($_POST['gambar']), (int)$_POST['jumlah_unit']
    ]);
    set_flash('sukses', 'Kamar baru ditambahkan.');
    header('Location: kamar.php'); exit;
}
// Hapus kamar
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM kamar WHERE id = ?");
    $stmt->execute([(int)$_GET['hapus']]);
    set_flash('sukses', 'Kamar dihapus (booking terkait ikut terhapus).');
    header('Location: kamar.php'); exit;
}
// Ubah status tersedia / tidak
if (isset($_GET['toggle'], $_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE kamar SET status = IF(status='tersedia','tidak_tersedia','tersedia') WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    header('Location: kamar.php'); exit;
}

$kamar_list = $pdo->query("SELECT * FROM kamar ORDER BY harga_per_malam ASC")->fetchAll();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Kamar - Admin <?= e(SITE_NAME) ?></title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<header class="topbar"><div class="container topbar-inner">
  <a class="logo" href="index.php">🏨 Admin <?= e(SITE_NAME) ?></a>
  <nav><a href="index.php">Booking</a><a href="kamar.php">Kamar</a><a href="../index.php">Lihat Website</a><a href="logout.php">Logout</a></nav>
</div></header>
<main class="container">
<?php if ($m = flash('sukses')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
<h1>Kelola Kamar</h1>

<table class="table">
<tr><th>Kamar</th><th>Tipe</th><th>Harga</th><th>Kapasitas</th><th>Unit</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($kamar_list as $k): ?>
<tr>
  <td><strong><?= e($k['nama']) ?></strong><br><span class="muted"><?= e($k['ukuran']) ?></span></td>
  <td><?= e($k['tipe']) ?></td>
  <td><?= rupiah($k['harga_per_malam']) ?></td>
  <td><?= (int)$k['kapasitas'] ?> orang</td>
  <td><?= (int)$k['jumlah_unit'] ?></td>
  <td><?= $k['status']==='tersedia' ? '<span class="badge badge-success">Tersedia</span>' : '<span class="badge badge-danger">Tidak Tersedia</span>' ?></td>
  <td><a href="kamar.php?toggle=1&id=<?= (int)$k['id'] ?>">Ubah Status</a><br>
  <a href="kamar.php?hapus=<?= (int)$k['id'] ?>" onclick="return confirm('Hapus kamar ini? Booking terkait ikut terhapus.')">Hapus</a></td>
</tr>
<?php endforeach; ?>
</table>

<h2>Tambah Kamar Baru</h2>
<form method="post" class="form-card">
  <label>Nama Kamar *</label><input type="text" name="nama" required placeholder="Kamar Deluxe">
  <div class="row2">
    <div><label>Tipe *</label><input type="text" name="tipe" required placeholder="Deluxe"></div>
    <div><label>Ukuran</label><input type="text" name="ukuran" placeholder="32 m²"></div>
  </div>
  <label>Deskripsi</label><textarea name="deskripsi" rows="3"></textarea>
  <div class="row2">
    <div><label>Harga / malam (Rp) *</label><input type="number" name="harga_per_malam" required min="0" placeholder="550000"></div>
    <div><label>Kapasitas (orang) *</label><input type="number" name="kapasitas" required min="1" value="2"></div>
  </div>
  <div class="row2">
    <div><label>Jumlah Unit *</label><input type="number" name="jumlah_unit" required min="1" value="1"></div>
    <div><label>URL Gambar</label><input type="url" name="gambar" placeholder="https://..."></div>
  </div>
  <label>Fasilitas</label><input type="text" name="fasilitas" placeholder="WiFi, AC, TV, Kamar Mandi Dalam">
  <button class="btn btn-primary" type="submit" name="tambah" value="1">Tambah Kamar</button>
</form>
</main></body></html>
