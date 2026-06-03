-- ================================================================
--  SeaBiz — Database Lengkap
--  Versi: 2.0 (PHP Native + Laravel Keranjang + POS)
--
--  Cara import:
--    phpMyAdmin  → Import → pilih file ini → Go
--    CLI         → mysql -u root -p < seabiz_db.sql
--
--  Semua tabel:
--    users, kategori, produk, pesanan, detail_pesanan,
--    ulasan, notifikasi,
--    keranjang, keranjang_item,         (Laravel - Cart)
--    pos_transaksi, pos_transaksi_items, (Laravel - POS)
--    migrations
-- ================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

-- ── Buat & pakai database ─────────────────────────────────────
CREATE DATABASE IF NOT EXISTS `seabiz_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `seabiz_db`;

-- ================================================================
-- 1. TABEL USERS
-- ================================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(100)    NOT NULL,
  `username`   VARCHAR(50)     NOT NULL UNIQUE,
  `email`      VARCHAR(150)    NOT NULL UNIQUE,
  `password`   VARCHAR(255)    NOT NULL,
  `role`       ENUM('pengguna','penjual','admin') NOT NULL DEFAULT 'pengguna',
  `foto`       VARCHAR(500)    NULL,
  `telepon`    VARCHAR(20)     NULL,
  `alamat`     TEXT            NULL,
  `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password semua akun: "password123"
-- Hash bcrypt dari "password123"
INSERT INTO `users` (`nama`, `username`, `email`, `password`, `role`, `telepon`, `alamat`) VALUES
('Budi Santoso',       '_budiputra',    'budi@seabiz.id',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengguna', '081234567890', 'Jl. Merdeka No. 1, Sidoarjo'),
('Admin SeaBiz',       'admin',         'admin@seabiz.id',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin',    '081200000000', 'Kantor SeaBiz, Sidoarjo'),
('Toko Bahari',        'tokobahari',    'bahari@seabiz.id',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penjual',  '081222333444', 'Jl. Nelayan No. 12, Surabaya'),
('Sari Seafood',       'sariseafood',   'sari@seabiz.id',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penjual',  '081255666777', 'Jl. Tambak Rejo 5, Sidoarjo'),
('Dapur Nelayan',      'dapurnelayan',  'dapur@seabiz.id',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penjual',  '081277888999', 'Jl. Perikanan No. 3, Sidoarjo'),
('Andi Pratama',       'andipratama',   'andi@seabiz.id',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengguna', '081299000111', 'Jl. Mawar No. 7, Surabaya'),
('Frozen Sea',         'frozensea',     'frozen@seabiz.id',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penjual',  '081211222333', 'Jl. Dingin No. 2, Surabaya'),
('Pacific Fish',       'pacificfish',   'pacific@seabiz.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penjual',  '081244555666', 'Jl. Pasifik No. 8, Jakarta');

-- ================================================================
-- 2. TABEL KATEGORI
-- ================================================================
DROP TABLE IF EXISTS `kategori`;
CREATE TABLE `kategori` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(100) NOT NULL,
  `icon`       VARCHAR(10)  NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `kategori` (`nama`, `icon`) VALUES
('Ikan Segar',  '🐡'),
('Ikan Beku',   '🧊'),
('Hasil Laut',  '🦐'),
('Olahan',      '🍱'),
('Peralatan',   '🎣');

-- ================================================================
-- 3. TABEL PRODUK
-- ================================================================
DROP TABLE IF EXISTS `produk`;
CREATE TABLE `produk` (
  `id`          INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `nama`        VARCHAR(255)   NOT NULL,
  `deskripsi`   TEXT           NULL,
  `harga`       DECIMAL(15,2)  NOT NULL,
  `stok`        INT            NOT NULL DEFAULT 0,
  `satuan`      VARCHAR(20)    NOT NULL DEFAULT 'kg',
  `kategori_id` INT UNSIGNED   NOT NULL DEFAULT 1,
  `penjual_id`  INT UNSIGNED   NOT NULL DEFAULT 1,
  `gambar_url`  VARCHAR(500)   NULL,
  `status`      ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `rating`      DECIMAL(3,1)   NOT NULL DEFAULT 4.5,
  `terjual`     INT            NOT NULL DEFAULT 0,
  `badge`       VARCHAR(50)    NULL,
  `created_at`  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_produk_kategori` (`kategori_id`),
  INDEX `idx_produk_penjual`  (`penjual_id`),
  INDEX `idx_produk_status`   (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `produk` (`nama`, `deskripsi`, `harga`, `stok`, `satuan`, `kategori_id`, `penjual_id`, `gambar_url`, `rating`, `terjual`, `badge`) VALUES
('Ikan Tuna Segar',       'Tuna segar langsung dari nelayan. Cocok untuk sashimi, steak, dan masakan laut lainnya.',          85000,  150, 'kg',   1, 3, 'https://images.unsplash.com/photo-1510130387422-82bed34b37e9?w=500&q=80', 4.8, 2341, 'Segar'),
('Udang Vaname Premium',  'Udang vaname segar dari tambak pilihan. Ukuran besar, daging kenyal dan manis.',                   65000,  80,  'kg',   3, 4, 'https://images.unsplash.com/photo-1565680018434-b1f2c97b5d4b?w=500&q=80', 4.9, 1876, 'Best Seller'),
('Cumi-cumi Segar',       'Cumi-cumi segar hasil tangkapan hari ini. Cocok untuk berbagai olahan masakan.',                   45000,  200, 'kg',   3, 3, 'https://images.unsplash.com/photo-1559737558-2f5a35f4523b?w=500&q=80', 4.6, 987,  'Segar'),
('Ikan Bandeng Presto',   'Bandeng presto olahan dengan tulang lunak. Langsung bisa dimakan tanpa khawatir duri.',            35000,  120, 'ekor', 4, 5, 'https://images.unsplash.com/photo-1574484284002-952d92456975?w=500&q=80', 4.7, 3210, 'Populer'),
('Lobster Mutiara',       'Lobster segar premium pilihan. Cocok untuk hidangan mewah keluarga dan restoran.',                350000, 20,  'ekor', 3, 3, 'https://images.unsplash.com/photo-1533777857889-4be7c70b33f7?w=500&q=80', 5.0, 421,  'Premium'),
('Ikan Salmon Fillet',    'Salmon fillet impor segar. Kaya omega-3, cocok untuk diet dan gaya hidup sehat.',                 120000, 60,  'kg',   1, 8, 'https://images.unsplash.com/photo-1612208695882-02f2322b7fee?w=500&q=80', 4.8, 1543, 'Import'),
('Kepiting Rajungan',     'Rajungan segar dengan daging yang tebal dan manis. Langsung dari tambak nelayan lokal.',           75000,  90,  'kg',   3, 3, 'https://images.unsplash.com/photo-1452195100486-9cc805987862?w=500&q=80', 4.7, 654,  'Segar'),
('Abon Ikan Tuna',        'Abon ikan tuna buatan sendiri. Gurih, cocok untuk lauk atau bekal anak sekolah.',                  28000,  300, 'pcs',  4, 5, 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=500&q=80', 4.9, 4532, 'Terlaris'),
('Ikan Kembung Beku',     'Ikan kembung beku segar. Dibekukan langsung setelah tangkapan untuk menjaga kualitas.',            32000,  500, 'kg',   2, 7, 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?w=500&q=80', 4.5, 876,  'Beku'),
('Kerupuk Ikan Tengiri',  'Kerupuk ikan tengiri renyah. Camilan laut favorit keluarga, tanpa MSG.',                           15000,  800, 'pcs',  4, 5, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500&q=80', 4.6, 5670, 'Olahan'),
('Ikan Kakap Merah',      'Kakap merah segar pilihan nelayan Madura. Daging tebal, ideal untuk bakar atau goreng.',           55000,  75,  'kg',   1, 3, 'https://images.unsplash.com/photo-1606731219412-3b1e9a7c9c57?w=500&q=80', 4.8, 1203, 'Segar'),
('Udang Windu Jumbo',     'Udang windu jumbo ukuran besar dari tambak pilihan. Cocok untuk barbeque dan menu premium.',       95000,  40,  'kg',   3, 4, 'https://images.unsplash.com/photo-1624992617228-a27e7a06b4ac?w=500&q=80', 4.9, 789,  'Jumbo'),
('Ikan Gurame Segar',     'Gurame segar dari kolam air tawar lokal. Daging tebal dan lezat untuk berbagai masakan.',          45000,  100, 'kg',   1, 3, 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=500&q=80', 4.6, 432,  'Segar'),
('Terasi Udang Premium',  'Terasi udang asli Sidoarjo. Aroma kuat, cocok untuk sambal terasi dan masakan Jawa.',              12000,  400, 'pcs',  4, 5, 'https://images.unsplash.com/photo-1574484284002-952d92456975?w=500&q=80', 4.7, 2100, 'Lokal'),
('Udang Rebon Kering',    'Udang rebon kering untuk pelengkap masakan. Gurih alami tanpa pengawet.',                           8000,  600, 'pcs',  4, 4, 'https://images.unsplash.com/photo-1565680018434-b1f2c97b5d4b?w=500&q=80', 4.5, 1890, 'Kering');

-- ================================================================
-- 4. TABEL PESANAN
-- ================================================================
DROP TABLE IF EXISTS `pesanan`;
CREATE TABLE `pesanan` (
  `id`                INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `nomor_pesanan`     VARCHAR(30)    NOT NULL UNIQUE,
  `pembeli_id`        INT UNSIGNED   NOT NULL,
  `total`             DECIMAL(15,2)  NOT NULL,
  `alamat_pengiriman` TEXT           NOT NULL,
  `catatan`           TEXT           NULL,
  `status`            ENUM('menunggu','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  `created_at`        TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_pesanan_pembeli` (`pembeli_id`),
  INDEX `idx_pesanan_status`  (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pesanan` (`nomor_pesanan`, `pembeli_id`, `total`, `alamat_pengiriman`, `catatan`, `status`) VALUES
('ORD-20260505-A1B2C3', 1, 255000, 'Jl. Merdeka No. 1, Sidoarjo, Jawa Timur',   'Tolong dikemas rapi',     'selesai'),
('ORD-20260506-D4E5F6', 1, 120000, 'Jl. Merdeka No. 1, Sidoarjo, Jawa Timur',   NULL,                      'dikirim'),
('ORD-20260507-G7H8I9', 1, 350000, 'Jl. Merdeka No. 1, Sidoarjo, Jawa Timur',   'Jangan terlalu malam',    'diproses'),
('ORD-20260507-J1K2L3', 6, 175000, 'Jl. Mawar No. 7, Surabaya, Jawa Timur',     NULL,                      'menunggu'),
('ORD-20260504-M4N5O6', 1, 95000,  'Jl. Merdeka No. 1, Sidoarjo, Jawa Timur',   'Tanpa es batu',           'selesai');

-- ================================================================
-- 5. TABEL DETAIL PESANAN
-- ================================================================
DROP TABLE IF EXISTS `detail_pesanan`;
CREATE TABLE `detail_pesanan` (
  `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `pesanan_id`   INT UNSIGNED  NOT NULL,
  `produk_id`    INT UNSIGNED  NOT NULL,
  `jumlah`       INT           NOT NULL DEFAULT 1,
  `harga_satuan` DECIMAL(15,2) NOT NULL,
  `subtotal`     DECIMAL(15,2) NOT NULL,
  `created_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_detail_pesanan` (`pesanan_id`),
  INDEX `idx_detail_produk`  (`produk_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `detail_pesanan` (`pesanan_id`, `produk_id`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(1, 1,  2, 85000,  170000),
(1, 10, 3, 15000,   45000),
(2, 6,  1, 120000, 120000),
(3, 5,  1, 350000, 350000),
(4, 2,  1, 65000,   65000),
(4, 3,  1, 45000,   45000),
(4, 10, 1, 15000,   15000),
(4, 8,  1, 28000,   28000),
(5, 11, 1, 55000,   55000),
(5, 4,  1, 40000,   40000);

-- ================================================================
-- 6. TABEL ULASAN
-- ================================================================
DROP TABLE IF EXISTS `ulasan`;
CREATE TABLE `ulasan` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `produk_id`  INT UNSIGNED NOT NULL,
  `user_id`    INT UNSIGNED NOT NULL,
  `rating`     TINYINT      NOT NULL DEFAULT 5 CHECK (`rating` BETWEEN 1 AND 5),
  `komentar`   TEXT         NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_ulasan_produk` (`produk_id`),
  INDEX `idx_ulasan_user`   (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `ulasan` (`produk_id`, `user_id`, `rating`, `komentar`) VALUES
(1, 1, 5, 'Tuna-nya segar banget! Langsung bisa buat sashimi. Recommended!'),
(1, 6, 5, 'Kualitas premium, pengiriman cepat dan dikemas dengan es yang cukup.'),
(2, 1, 5, 'Udang jumbo dan segar. Sudah beli 3x dan tidak pernah kecewa.'),
(4, 1, 4, 'Bandeng prestonya enak, tulang benar-benar lunak. Anakku suka!'),
(8, 6, 5, 'Abon tuna terenak yang pernah saya coba. Gurih dan tidak amis.'),
(10, 1, 4, 'Kerupuknya renyah dan enak. Cepat habis di rumah hehe.'),
(11, 6, 5, 'Kakap merah segar sekali, daging tebal. Pas untuk dibakar!'),
(5, 1, 5, 'Lobster premium kualitas restoran bintang 5! Worth the price!');

-- ================================================================
-- 7. TABEL NOTIFIKASI
-- ================================================================
DROP TABLE IF EXISTS `notifikasi`;
CREATE TABLE `notifikasi` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    INT UNSIGNED NOT NULL,
  `judul`      VARCHAR(200) NOT NULL,
  `pesan`      TEXT         NOT NULL,
  `icon`       VARCHAR(10)  NOT NULL DEFAULT '🔔',
  `tipe`       ENUM('info','sukses','peringatan','error') NOT NULL DEFAULT 'info',
  `dibaca`     TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_notif_user`  (`user_id`),
  INDEX `idx_notif_dibaca`(`dibaca`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `notifikasi` (`user_id`, `judul`, `pesan`, `icon`, `tipe`, `dibaca`) VALUES
(1, 'Pesanan Berhasil Dibuat',    'Pesanan ORD-20260507-G7H8I9 senilai Rp 350.000 sedang diproses.',         '📦', 'sukses',    0),
(1, 'Pesanan Sedang Dikirim',     'Pesanan ORD-20260506-D4E5F6 sudah dalam perjalanan ke alamat Anda.',       '🚚', 'info',      0),
(1, 'Pesanan Telah Selesai',      'Pesanan ORD-20260505-A1B2C3 telah diterima. Terima kasih berbelanja!',     '✅', 'sukses',    1),
(1, 'Flash Sale Hari Ini!',       'Diskon hingga 30% untuk produk pilihan. Berlaku sampai tengah malam.',     '🎉', 'peringatan',0),
(1, 'Produk Favorit Hampir Habis','Udang Windu Jumbo di wishlist Anda tersisa 5 kg lagi. Segera pesan!',      '⚠️', 'peringatan',1),
(6, 'Selamat Bergabung!',         'Akun SeaBiz Anda berhasil dibuat. Selamat berbelanja produk laut terbaik!','🎊', 'sukses',    1);

-- ================================================================
-- 8. TABEL KERANJANG (Laravel - Cart)
-- ================================================================
DROP TABLE IF EXISTS `keranjang_item`;
DROP TABLE IF EXISTS `keranjang`;

CREATE TABLE `keranjang` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`      BIGINT UNSIGNED NOT NULL UNIQUE,
  `total_item`   INT             NOT NULL DEFAULT 0,
  `total_harga`  DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
  `created_at`   TIMESTAMP       NULL,
  `updated_at`   TIMESTAMP       NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_keranjang_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `keranjang_item` (
  `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `keranjang_id`  BIGINT UNSIGNED NOT NULL,
  `produk_id`     BIGINT UNSIGNED NOT NULL,
  `nama_produk`   VARCHAR(255)    NOT NULL,
  `harga`         DECIMAL(15,2)   NOT NULL,
  `jumlah`        INT             NOT NULL DEFAULT 1,
  `subtotal`      DECIMAL(15,2)   NOT NULL,
  `gambar_url`    VARCHAR(500)    NULL,
  `satuan`        VARCHAR(20)     NOT NULL DEFAULT 'kg',
  `nama_penjual`  VARCHAR(100)    NULL,
  `kota_penjual`  VARCHAR(100)    NULL,
  `created_at`    TIMESTAMP       NULL,
  `updated_at`    TIMESTAMP       NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_item_keranjang` (`keranjang_id`, `produk_id`),
  CONSTRAINT `fk_item_keranjang`
    FOREIGN KEY (`keranjang_id`) REFERENCES `keranjang` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data demo keranjang untuk user 1
INSERT INTO `keranjang` (`user_id`, `total_item`, `total_harga`, `created_at`, `updated_at`) VALUES
(1, 3, 195000, NOW(), NOW());

INSERT INTO `keranjang_item` (`keranjang_id`, `produk_id`, `nama_produk`, `harga`, `jumlah`, `subtotal`, `gambar_url`, `satuan`, `nama_penjual`, `kota_penjual`, `created_at`, `updated_at`) VALUES
(1, 1, 'Ikan Tuna Segar',      85000, 1, 85000,  'https://images.unsplash.com/photo-1510130387422-82bed34b37e9?w=500&q=80', 'kg',   'Toko Bahari',  'Surabaya', NOW(), NOW()),
(1, 2, 'Udang Vaname Premium', 65000, 1, 65000,  'https://images.unsplash.com/photo-1565680018434-b1f2c97b5d4b?w=500&q=80', 'kg',   'Sari Seafood', 'Sidoarjo', NOW(), NOW()),
(1, 10,'Kerupuk Ikan Tengiri', 15000, 3, 45000,  'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500&q=80', 'pcs',  'Dapur Nelayan','Sidoarjo', NOW(), NOW());

-- ================================================================
-- 9. TABEL POS TRANSAKSI (Laravel - Point of Sale)
-- ================================================================
DROP TABLE IF EXISTS `pos_transaksi_items`;
DROP TABLE IF EXISTS `pos_transaksi`;

CREATE TABLE `pos_transaksi` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_transaksi`  VARCHAR(30)     NOT NULL UNIQUE,
  `kasir_id`         INT             NOT NULL DEFAULT 1,
  `nama_kasir`       VARCHAR(100)    NOT NULL,
  `total`            DECIMAL(15,2)   NOT NULL DEFAULT 0,
  `bayar`            DECIMAL(15,2)   NOT NULL DEFAULT 0,
  `kembalian`        DECIMAL(15,2)   NOT NULL DEFAULT 0,
  `metode_bayar`     ENUM('tunai','transfer','qris') NOT NULL DEFAULT 'tunai',
  `status`           ENUM('selesai','dibatalkan','refund') NOT NULL DEFAULT 'selesai',
  `catatan`          TEXT            NULL,
  `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_pos_status`  (`status`),
  INDEX `idx_pos_kasir`   (`kasir_id`),
  INDEX `idx_pos_tanggal` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pos_transaksi_items` (
  `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaksi_id`  BIGINT UNSIGNED NOT NULL,
  `produk_id`     INT             NOT NULL,
  `nama_produk`   VARCHAR(255)    NOT NULL,
  `harga`         DECIMAL(15,2)   NOT NULL,
  `jumlah`        INT             NOT NULL DEFAULT 1,
  `satuan`        VARCHAR(20)     NOT NULL DEFAULT 'pcs',
  `subtotal`      DECIMAL(15,2)   NOT NULL,
  `gambar_url`    TEXT            NULL,
  `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_pos_transaksi`
    FOREIGN KEY (`transaksi_id`) REFERENCES `pos_transaksi` (`id`)
    ON DELETE CASCADE,
  INDEX `idx_pos_item_trans`  (`transaksi_id`),
  INDEX `idx_pos_item_produk` (`produk_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data demo POS (hari ini)
INSERT INTO `pos_transaksi` (`nomor_transaksi`, `kasir_id`, `nama_kasir`, `total`, `bayar`, `kembalian`, `metode_bayar`, `status`) VALUES
('POS-20260507-AA1111', 2, 'Admin SeaBiz', 250000, 300000, 50000, 'tunai',    'selesai'),
('POS-20260507-BB2222', 2, 'Admin SeaBiz', 175000, 175000,     0, 'qris',     'selesai'),
('POS-20260507-CC3333', 2, 'Admin SeaBiz',  95000, 100000,  5000, 'tunai',    'selesai'),
('POS-20260507-DD4444', 2, 'Admin SeaBiz', 215000, 215000,     0, 'transfer', 'selesai'),
('POS-20260506-EE5555', 2, 'Admin SeaBiz', 120000, 150000, 30000, 'tunai',    'selesai');

INSERT INTO `pos_transaksi_items` (`transaksi_id`, `produk_id`, `nama_produk`, `harga`, `jumlah`, `satuan`, `subtotal`) VALUES
-- Transaksi 1
(1, 1,  'Ikan Tuna Segar',       85000, 2, 'kg',   170000),
(1, 8,  'Abon Ikan Tuna',        28000, 2, 'pcs',   56000),
(1, 10, 'Kerupuk Ikan Tengiri',  15000, 1, 'pcs',   15000),
-- Transaksi 2
(2, 2,  'Udang Vaname Premium',  65000, 1, 'kg',    65000),
(2, 3,  'Cumi-cumi Segar',       45000, 1, 'kg',    45000),
(2, 8,  'Abon Ikan Tuna',        28000, 1, 'pcs',   28000),
(2, 10, 'Kerupuk Ikan Tengiri',  15000, 1, 'pcs',   15000),
(2, 15, 'Udang Rebon Kering',     8000, 1, 'pcs',    8000),
-- Transaksi 3
(3, 11, 'Ikan Kakap Merah',      55000, 1, 'kg',    55000),
(3, 4,  'Ikan Bandeng Presto',   35000, 1, 'ekor',  35000),
-- Transaksi 4
(4, 7,  'Kepiting Rajungan',     75000, 2, 'kg',   150000),
(4, 14, 'Terasi Udang Premium',  12000, 1, 'pcs',   12000),
(4, 10, 'Kerupuk Ikan Tengiri',  15000, 2, 'pcs',   30000),
(4, 8,  'Abon Ikan Tuna',        28000, 1, 'pcs',   28000),
-- Transaksi 5 (kemarin)
(5, 6,  'Ikan Salmon Fillet',   120000, 1, 'kg',   120000);

-- ================================================================
-- 10. TABEL MIGRATIONS (Laravel tracking)
-- ================================================================
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch`     INT          NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('2024_01_01_000001_create_keranjang_tables', 1),
('2024_01_02_000001_create_pos_tables',       1);

-- ================================================================
-- SELESAI
-- ================================================================
SET FOREIGN_KEY_CHECKS = 1;

SELECT '✅ Database seabiz_db berhasil diimport!' AS status;
SELECT
  (SELECT COUNT(*) FROM users)           AS total_users,
  (SELECT COUNT(*) FROM produk)          AS total_produk,
  (SELECT COUNT(*) FROM pesanan)         AS total_pesanan,
  (SELECT COUNT(*) FROM keranjang_item)  AS total_keranjang_item,
  (SELECT COUNT(*) FROM pos_transaksi)   AS total_pos_transaksi;
