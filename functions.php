<?php
// ============================================
// Fungsi bantuan
// ============================================

function rupiah($angka) {
    return 'Rp ' . number_format((int)$angka, 0, ',', '.');
}

function tgl_indo($tanggal) {
    $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $t = strtotime($tanggal);
    return date('d', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function hitung_malam($check_in, $check_out) {
    $a = new DateTime($check_in);
    $b = new DateTime($check_out);
    return (int)$a->diff($b)->format('%a');
}

function buat_kode_booking() {
    return 'N3-' . date('Ymd') . '-' . str_pad(random_int(1, 999), 3, '0', STR_PAD_LEFT);
}

// Cek apakah kamar tersedia di rentang tanggal itu.
// Tersedia jika tidak ada booking aktif (pending/dikonfirmasi/check_in)
// yang tanggalnya bentrok. Logika bentrok: check_in_baru < check_out_lama
// DAN check_out_baru > check_in_lama.
function kamar_tersedia($pdo, $kamar_id, $check_in, $check_out) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM booking
        WHERE kamar_id = ?
          AND status IN ('pending','dikonfirmasi','check_in')
          AND check_in < ? AND check_out > ?
    ");
    $stmt->execute([$kamar_id, $check_out, $check_in]);
    $bentrok = (int)$stmt->fetchColumn();

    // Ambil jumlah unit kamar
    $stmt = $pdo->prepare("SELECT jumlah_unit FROM kamar WHERE id = ?");
    $stmt->execute([$kamar_id]);
    $unit = (int)$stmt->fetchColumn();

    return $bentrok < $unit;
}

function ambil_kamar($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM kamar WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function semua_kamar($pdo, $hanya_tersedia = true) {
    $sql = "SELECT * FROM kamar";
    if ($hanya_tersedia) $sql .= " WHERE status = 'tersedia'";
    $sql .= " ORDER BY harga_per_malam ASC";
    return $pdo->query($sql)->fetchAll();
}

function flash($key = null) {
    if ($key === null) return $_SESSION['flash'] ?? [];
    $v = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $v;
}

function set_flash($key, $pesan) {
    $_SESSION['flash'][$key] = $pesan;
}

function e($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

function label_status($status) {
    $map = [
        'pending' => ['Menunggu Konfirmasi', 'badge-warning'],
        'dikonfirmasi' => ['Dikonfirmasi', 'badge-success'],
        'check_in' => ['Check-In', 'badge-info'],
        'selesai' => ['Selesai', 'badge-secondary'],
        'dibatalkan' => ['Dibatalkan', 'badge-danger'],
    ];
    return $map[$status] ?? [ucfirst($status), 'badge-secondary'];
}
