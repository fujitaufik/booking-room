-- ============================================
-- N3 Stay - Website Booking Kamar
-- PHP + MySQL (PDO)
-- Cara pakai: import file ini di phpMyAdmin
-- atau: mysql -u root -p < database.sql
-- ============================================

CREATE DATABASE IF NOT EXISTS booking_kamar
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE booking_kamar;

-- ---------- Tabel kamar ----------
CREATE TABLE IF NOT EXISTS kamar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  tipe VARCHAR(50) NOT NULL,
  deskripsi TEXT,
  harga_per_malam INT NOT NULL,
  kapasitas INT NOT NULL DEFAULT 2,
  ukuran VARCHAR(20) DEFAULT '24 m²',
  fasilitas VARCHAR(255) DEFAULT 'WiFi, AC, TV, Kamar Mandi Dalam',
  gambar VARCHAR(255) DEFAULT '',
  jumlah_unit INT NOT NULL DEFAULT 1,
  status ENUM('tersedia','tidak_tersedia') NOT NULL DEFAULT 'tersedia',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Tabel booking ----------
CREATE TABLE IF NOT EXISTS booking (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_booking VARCHAR(20) NOT NULL UNIQUE,
  kamar_id INT NOT NULL,
  nama_tamu VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  jumlah_tamu INT NOT NULL DEFAULT 1,
  jumlah_malam INT NOT NULL,
  total_harga INT NOT NULL,
  catatan TEXT,
  status ENUM('pending','dikonfirmasi','check_in','selesai','dibatalkan') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kamar_id) REFERENCES kamar(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Tabel admin ----------
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL DEFAULT 'Administrator',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password admin: admin123
-- Hash dibuat dengan PHP: password_hash('admin123', PASSWORD_DEFAULT)
-- (sudah diverifikasi: password_verify('admin123', hash ini) = true)
INSERT INTO admin (username, password, nama) VALUES
('admin', '$2y$10$OyVNGxYQc3IrajiwlJVZTO6ha8BwqGi9PGxyvf1iME1QR3MBlOoVS', 'Administrator')
ON DUPLICATE KEY UPDATE username = username;

-- ---------- Data contoh kamar ----------
INSERT INTO kamar (nama, tipe, deskripsi, harga_per_malam, kapasitas, ukuran, fasilitas, gambar, jumlah_unit) VALUES
('Kamar Standard', 'Standard', 'Kamar nyaman untuk 1-2 orang, cocok untuk perjalanan bisnis atau liburan singkat. Dilengkapi tempat tidur queen, meja kerja, dan kamar mandi dalam.', 350000, 2, '24 m²', 'WiFi, AC, TV 32", Kamar Mandi Dalam, Air Panas', 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80', 5),
('Kamar Deluxe', 'Deluxe', 'Lebih luas dengan pemandangan kota, tempat tidur king, sofa santai, dan balkon kecil. Cocok untuk pasangan.', 550000, 2, '32 m²', 'WiFi, AC, TV 43", Balkon, Mini Bar, Air Panas, Brankas', 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80', 4),
('Kamar Superior Twin', 'Superior', 'Dua tempat tidur single, ideal untuk teman atau keluarga kecil. Area duduk luas dan pencahayaan alami yang bagus.', 650000, 3, '36 m²', 'WiFi, AC, TV 43", 2 Single Bed, Meja Kerja, Air Panas', 'https://images.unsplash.com/photo-1591088398332-8a7791972843?w=800&q=80', 3),
('Kamar Family', 'Family', 'Kamar keluarga dengan 1 queen bed + 1 single bed, ruang keluarga mini, dan dapur kecil. Pas untuk liburan bareng anak.', 850000, 4, '45 m²', 'WiFi, AC, TV 50", Dapur Mini, Sofa, Air Panas, Brankas', 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80', 3),
('Suite Executive', 'Suite', 'Suite mewah dengan ruang tamu terpisah, bathtub, dan pemandangan terbaik. Layanan sarapan sudah termasuk.', 1200000, 3, '60 m²', 'WiFi, AC, TV 55", Bathtub, Ruang Tamu, Sarapan, Mini Bar, Brankas', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80', 2),
('Kamar Budget Single', 'Budget', 'Kamar hemat untuk solo traveler. Bersih, nyaman, dan semua kebutuhan dasar tersedia.', 250000, 1, '18 m²', 'WiFi, AC, TV 32", Kamar Mandi Dalam, Air Panas', 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80', 6);

-- ---------- Data contoh booking ----------
INSERT INTO booking (kode_booking, kamar_id, nama_tamu, email, telepon, check_in, check_out, jumlah_tamu, jumlah_malam, total_harga, catatan, status) VALUES
('N3-20261210-001', 1, 'Budi Santoso', 'budi@email.com', '081234567890', '2026-12-10', '2026-12-12', 2, 2, 700000, 'Minta kamar lantai atas', 'dikonfirmasi'),
('N3-20261215-002', 2, 'Siti Rahma', 'siti@email.com', '089876543210', '2026-12-15', '2026-12-17', 2, 2, 1100000, '', 'pending');
