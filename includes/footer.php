</main>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4>N3 Stay</h4>
        <p>Hotel boutique dengan kamar bersih, nyaman, dan harga transparan. Booking online dalam hitungan menit, tanpa antre.</p>
      </div>
      <div>
        <h4>Menu</h4>
        <a href="<?= e(BASE_URL) ?>/index.php">Beranda</a>
        <a href="<?= e(BASE_URL) ?>/index.php#kamar">Daftar Kamar</a>
        <a href="<?= e(BASE_URL) ?>/cek-booking.php">Cek Booking</a>
        <a href="<?= e(BASE_URL) ?>/admin/login.php">Admin</a>
      </div>
      <div>
        <h4>Info Menginap</h4>
        <p>Check-in 14:00<br>Check-out 12:00<br>Pembayaran di tempat / transfer setelah konfirmasi admin.</p>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <strong><?= e(SITE_NAME) ?></strong> — <?= e(SITE_TAGLINE) ?>.</span>
      <span>Dibangun dengan PHP + MySQL</span>
    </div>
  </div>
</footer>
<script src="<?= e(BASE_URL) ?>/assets/js/script.js"></script>
</body>
</html>
