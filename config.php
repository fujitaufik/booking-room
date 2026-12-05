<?php
// ============================================
// N3 Stay - Konfigurasi Database & Umum
// Edit bagian ini sesuai setting MySQL kamu
// ============================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'booking_kamar');
define('DB_USER', 'root');
define('DB_PASS', ''); // XAMPP default: kosong. Laragon / lainnya sesuaikan.

define('SITE_NAME', 'N3 Stay');
define('SITE_TAGLINE', 'Booking Kamar Hotel Online');
define('BASE_URL', ''); // kosongkan, otomatis. Isi misal: http://localhost/booking-kamar

// Koneksi PDO (aman dari SQL Injection karena pakai prepared statement)
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal. Cek config.php dan pastikan database <b>booking_kamar</b> sudah di-import dari database.sql<br>Error: " . htmlspecialchars($e->getMessage()));
}

// Mulai session (dipakai admin + flash message)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Zona waktu Indonesia
date_default_timezone_set('Asia/Jakarta');
