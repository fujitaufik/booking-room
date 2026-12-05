<?php
// Dipakai di semua halaman admin: wajib login
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
if (empty($_SESSION['admin_id'])) {
    set_flash('error', 'Silakan login dulu.');
    header('Location: login.php');
    exit;
}
