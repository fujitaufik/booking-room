# N3 Stay — Website Booking Pemesanan Kamar (PHP + MySQL)

Website booking kamar hotel lengkap, berbahasa Indonesia, tanpa framework.
Cocok untuk belajar PHP/MySQL maupun dipakai langsung untuk hotel / homestay / kos harian.

## Fitur

**Untuk tamu (publik)**
- Beranda + pencarian kamar berdasarkan tanggal check-in / check-out dan jumlah tamu
- Daftar kamar: foto, tipe, harga/malam, kapasitas, ukuran, fasilitas
- Detail kamar + cek ketersediaan tanggal itu
- Form booking: nama, email, HP/WA, tanggal, jumlah tamu, catatan
- Hitung otomatis: jumlah malam × harga = total (di form dan di server)
- Cek bentrok tanggal — kamar yang sudah dibooking di tanggal itu tidak bisa dibooking lagi (dihitung per unit)
- Halaman sukses dengan **kode booking** (misal `N3-20261210-001`)
- Cek status booking pakai kode booking

**Untuk admin**
- Login admin (`admin` / `admin123` — ganti setelah install)
- Dashboard: total booking, pending, booking hari ini, pendapatan terkonfirmasi
- Daftar booking + filter status + ubah status: Pending → Dikonfirmasi → Check-In → Selesai / Dibatalkan
- Kelola kamar: tambah, hapus, ubah status tersedia / tidak tersedia

**Keamanan**
- PDO + prepared statement (aman dari SQL Injection)
- `password_hash` / `password_verify` untuk admin
- Validasi tanggal, email, dan jumlah tamu di server (bukan cuma di browser)
- Output di-escape dengan `htmlspecialchars`

## Struktur file

```
booking-room/
├── index.php            # Beranda + pencarian + daftar kamar
├── kamar.php            # Detail kamar
├── booking.php          # Form + proses booking
├── booking-sukses.php   # Halaman sukses + kode booking
├── cek-booking.php      # Cek status pakai kode booking
├── config.php           # Setting database (host, user, password)
├── functions.php        # rupiah(), tgl_indo(), kamar_tersedia(), dll
├── database.sql         # Struktur tabel + data contoh
├── includes/
│   ├── header.php
│   └── footer.php
├── admin/
│   ├── login.php
│   ├── index.php        # Dashboard + daftar booking
│   ├── kamar.php        # Kelola kamar
│   ├── auth.php         # Penjaga halaman admin
│   └── logout.php
└── assets/
    ├── css/style.css
    └── js/script.js
```

## Cara install (XAMPP — Windows)

1. Copy folder `booking-room` ke `C:\xampp\htdocs\booking-room`
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel
3. Buka `http://localhost/phpmyadmin` → tab **Import** → pilih `database.sql` → Go
   - Database `booking_kamar` beserta 6 kamar contoh dan 2 booking contoh akan dibuat
4. Kalau MySQL kamu pakai password, edit `config.php`:
   `DB_USER`, `DB_PASS`, dan `DB_NAME` bila perlu
5. Buka `http://localhost/booking-room`

## Cara install (Laragon / hosting cPanel)

- Laragon: sama seperti XAMPP, folder di `C:\laragon\www\booking-kamar`
- cPanel: upload folder ke `public_html`, buat database + user di **MySQL Databases**,
  import `database.sql` di phpMyAdmin, lalu sesuaikan `config.php`

## Login admin

- URL: `http://localhost/booking-room/admin/login.php`
- Username: `admin`
- Password: `admin123`

> Ganti password admin setelah install: buat hash baru dengan
> `php -r "echo password_hash('password-baru', PASSWORD_DEFAULT);"`
> lalu update kolom `password` di tabel `admin` via phpMyAdmin.

## Data contoh

Kamar contoh (harga/malam): Budget Single Rp250.000, Standard Rp350.000,
Deluxe Rp550.000, Superior Twin Rp650.000, Family Rp850.000, Suite Executive Rp1.200.000.
Gambar memakai Unsplash, jadi butuh internet untuk menampilkan foto.
Ganti kolom `gambar` di tabel `kamar` dengan URL fotomu sendiri bila perlu.

## Alur status booking

`pending` → `dikonfirmasi` → `check_in` → `selesai`
(dibatalkan bisa dari pending / dikonfirmasi / check_in)

Booking dengan status `dibatalkan` / `selesai` tidak lagi menghalangi
ketersediaan kamar di tanggal yang sama.

## Pengembangan selanjutnya (ide)

- Pembayaran: Midtrans / QRIS — tambah kolom `metode_pembayaran` di tabel booking
- Kirim WA otomatis ke admin saat ada booking baru (API WhatsApp)
- Upload foto kamar dari admin (bukan URL)
- Laporan pendapatan per bulan di dashboard admin
