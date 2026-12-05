<?php
require 'auth.php';

// Ubah status booking
if (isset($_GET['ubah_status'], $_GET['id'])) {
    $status_baru = $_GET['ubah_status'];
    $allowed = ['pending','dikonfirmasi','check_in','selesai','dibatalkan'];
    if (in_array($status_baru, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE booking SET status = ? WHERE id = ?");
        $stmt->execute([$status_baru, (int)$_GET['id']]);
        set_flash('sukses', 'Status booking diubah jadi ' . $status_baru . '.');
    }
    header('Location: index.php'); exit;
}

// Statistik
$total_booking = $pdo->query("SELECT COUNT(*) FROM booking")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM booking WHERE status='pending'")->fetchColumn();
$hari_ini = $pdo->query("SELECT COUNT(*) FROM booking WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$pendapatan = $pdo->query("SELECT COALESCE(SUM(total_harga),0) FROM booking WHERE status IN ('dikonfirmasi','check_in','selesai')")->fetchColumn();

$filter = $_GET['status'] ?? '';
$sql = "SELECT b.*, k.nama AS nama_kamar FROM booking b JOIN kamar k ON k.id=b.kamar_id";
$params = [];
if ($filter !== '') { $sql .= " WHERE b.status = ?"; $params[] = $filter; }
$sql .= " ORDER BY b.created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - <?= e(SITE_NAME) ?></title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<header class="topbar"><div class="container topbar-inner">
  <a class="logo" href="index.php">🏨 Admin <?= e(SITE_NAME) ?></a>
  <nav><a href="index.php">Booking</a><a href="kamar.php">Kamar</a><a href="../index.php">Lihat Website</a><a href="logout.php">Logout (<?= e($_SESSION['admin_nama'] ?? '') ?>)</a></nav>
</div></header>
<main class="container">
<?php if ($m = flash('sukses')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>

<h1>Dashboard</h1>
<div class="stats">
  <div class="stat"><strong><?= (int)$total_booking ?></strong><span>Total Booking</span></div>
  <div class="stat"><strong><?= (int)$pending ?></strong><span>Menunggu Konfirmasi</span></div>
  <div class="stat"><strong><?= (int)$hari_ini ?></strong><span>Booking Hari Ini</span></div>
  <div class="stat"><strong><?= rupiah($pendapatan) ?></strong><span>Pendapatan (terkonfirmasi)</span></div>
</div>

<h2>Daftar Booking</h2>
<p>
  <a class="btn <?= $filter===''?'btn-primary':'' ?>" href="index.php">Semua</a>
  <?php foreach (['pending','dikonfirmasi','check_in','selesai','dibatalkan'] as $s): ?>
    <a class="btn <?= $filter===$s?'btn-primary':'' ?>" href="index.php?status=<?= $s ?>"><?= ucfirst($s) ?></a>
  <?php endforeach; ?>
</p>

<?php if (empty($bookings)): ?><p class="muted">Belum ada booking.</p><?php else: ?>
<table class="table">
<tr><th>Kode</th><th>Tamu</th><th>Kamar</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($bookings as $b): ?>
<tr>
  <td><strong><?= e($b['kode_booking']) ?></strong><br><span class="muted"><?= e($b['created_at']) ?></span></td>
  <td><?= e($b['nama_tamu']) ?><br><span class="muted"><?= e($b['email']) ?> &bull; <?= e($b['telepon']) ?></span></td>
  <td><?= e($b['nama_kamar']) ?><br><span class="muted"><?= (int)$b['jumlah_tamu'] ?> orang</span></td>
  <td><?= tgl_indo($b['check_in']) ?> &rarr; <?= tgl_indo($b['check_out']) ?><br><span class="muted"><?= (int)$b['jumlah_malam'] ?> malam</span></td>
  <td><strong><?= rupiah($b['total_harga']) ?></strong></td>
  <td><?php [$label,$cls]=label_status($b['status']); ?><span class="badge <?= $cls ?>"><?= $label ?></span></td>
  <td>
    <?php if ($b['status']==='pending'): ?><a href="index.php?ubah_status=dikonfirmasi&id=<?= (int)$b['id'] ?>">✅ Konfirmasi</a><br><?php endif; ?>
    <?php if ($b['status']==='dikonfirmasi'): ?><a href="index.php?ubah_status=check_in&id=<?= (int)$b['id'] ?>">🚪 Check-In</a><br><?php endif; ?>
    <?php if ($b['status']==='check_in'): ?><a href="index.php?ubah_status=selesai&id=<?= (int)$b['id'] ?>">✔️ Selesai</a><br><?php endif; ?>
    <?php if (!in_array($b['status'], ['selesai','dibatalkan'])): ?><a href="index.php?ubah_status=dibatalkan&id=<?= (int)$b['id'] ?>" onclick="return confirm('Batalkan booking ini?')">❌ Batalkan</a><?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</main></body></html>
