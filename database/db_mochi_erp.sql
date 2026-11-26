-- =========================================================================
-- DATABASE: db_mochi_erp (Mo-Chi Time E-Commerce & ERP System)
-- =========================================================================

DROP DATABASE IF EXISTS `db_mochi_erp`;
CREATE DATABASE `db_mochi_erp` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_mochi_erp`;

CREATE TABLE `pengguna` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `kata_sandi` VARCHAR(255) NOT NULL,
  `no_telp` VARCHAR(20) DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `peran` ENUM('owner', 'staff', 'pelanggan', 'kasir') NOT NULL DEFAULT 'pelanggan',
  `status_aktif` TINYINT(1) NOT NULL DEFAULT 1,
  `dibuat_pada` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `kategori` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL UNIQUE,
  `deskripsi` TEXT DEFAULT NULL,
  `dibuat_pada` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `produk` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kategori_id` INT NOT NULL,
  `kode_produk` VARCHAR(30) NOT NULL UNIQUE,
  `nama_produk` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(160) NOT NULL UNIQUE,
  `deskripsi` TEXT DEFAULT NULL,
  `varian_isi` VARCHAR(150) NOT NULL DEFAULT 'Isi 6, Isi 12, Isi 24',
  `harga_beli` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `harga_jual` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `stok` INT NOT NULL DEFAULT 0,
  `stok_minimum` INT NOT NULL DEFAULT 5,
  `berat_gram` INT NOT NULL DEFAULT 250,
  `daya_tahan` VARCHAR(255) DEFAULT NULL,
  `saran_penyajian` TEXT DEFAULT NULL,
  `gambar` VARCHAR(255) DEFAULT 'default_mochi.jpg',
  `status` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
  `dibuat_pada` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `mutasi_stok` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `produk_id` INT NOT NULL,
  `jenis_mutasi` ENUM('masuk_restock', 'keluar_penjualan', 'penyesuaian_opname', 'retur_masuk') NOT NULL,
  `jumlah` INT NOT NULL,
  `stok_sebelum` INT NOT NULL,
  `stok_sesudah` INT NOT NULL,
  `nomor_referensi` VARCHAR(60) DEFAULT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `pengguna_id` INT DEFAULT NULL,
  `tanggal` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_mutasi_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_mutasi_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `pesanan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `no_pesanan` VARCHAR(40) NOT NULL UNIQUE,
  `pengguna_id` INT NOT NULL,
  `total_belanja` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `ongkir` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `total_bayar` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `status_pesanan` ENUM('menunggu_pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  `status_pembayaran` ENUM('belum_lunas', 'lunas', 'gagal') NOT NULL DEFAULT 'belum_lunas',
  `metode_pembayaran` ENUM('transfer_bank', 'cod') NOT NULL DEFAULT 'transfer_bank',
  `bukti_transfer` VARCHAR(255) DEFAULT NULL,
  `kurir` VARCHAR(50) DEFAULT 'JNE Regular',
  `nomor_resi` VARCHAR(60) DEFAULT NULL,
  `nama_penerima` VARCHAR(100) NOT NULL,
  `no_telp_penerima` VARCHAR(20) NOT NULL,
  `alamat_pengiriman` TEXT NOT NULL,
  `catatan` TEXT DEFAULT NULL,
  `is_read_admin` TINYINT(1) NOT NULL DEFAULT 0,
  `tanggal_pesanan` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_pesanan_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE `detail_pesanan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pesanan_id` INT NOT NULL,
  `produk_id` INT NOT NULL,
  `varian_dipilih` VARCHAR(50) NOT NULL DEFAULT 'Isi 6',
  `kuantitas` INT NOT NULL DEFAULT 1,
  `harga_satuan` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `hpp_satuan` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `subtotal` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE `akun_rekening` (
  `kode_akun` VARCHAR(15) PRIMARY KEY,
  `nama_akun` VARCHAR(100) NOT NULL,
  `kelompok_akun` ENUM('Aset', 'Kewajiban', 'Ekuitas', 'Pendapatan', 'Beban_Pokok', 'Beban_Operasional') NOT NULL,
  `posisi_normal` ENUM('Debit', 'Kredit') NOT NULL,
  `saldo_awal` DECIMAL(14, 2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB;

CREATE TABLE `jurnal_keuangan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `no_jurnal` VARCHAR(40) NOT NULL,
  `tanggal` DATE NOT NULL,
  `kode_akun` VARCHAR(15) NOT NULL,
  `debit` DECIMAL(14, 2) NOT NULL DEFAULT 0.00,
  `kredit` DECIMAL(14, 2) NOT NULL DEFAULT 0.00,
  `keterangan` VARCHAR(255) NOT NULL,
  `referensi_transaksi` VARCHAR(60) DEFAULT NULL,
  `pengguna_id` INT DEFAULT NULL,
  `dibuat_pada` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_jurnal_akun` FOREIGN KEY (`kode_akun`) REFERENCES `akun_rekening` (`kode_akun`) ON DELETE RESTRICT,
  CONSTRAINT `fk_jurnal_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `wishlist` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pengguna_id` INT NOT NULL,
  `produk_id` INT NOT NULL,
  `dibuat_pada` DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_user_produk` (`pengguna_id`, `produk_id`),
  CONSTRAINT `fk_wishlist_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `ulasan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pengguna_id` INT NOT NULL,
  `pesanan_id` INT DEFAULT NULL,
  `produk_id` INT DEFAULT NULL,
  `rating` TINYINT NOT NULL DEFAULT 5,
  `komentar` TEXT NOT NULL,
  `dibuat_pada` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_ulasan_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `promo` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_promo` VARCHAR(30) NOT NULL UNIQUE,
  `judul` VARCHAR(120) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `tipe_diskon` ENUM('persen','nominal') NOT NULL DEFAULT 'persen',
  `nilai_diskon` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `min_belanja` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `berlaku_hingga` DATE NOT NULL,
  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB;

INSERT INTO `pengguna` (`id`, `nama_lengkap`, `email`, `kata_sandi`, `no_telp`, `alamat`, `peran`, `status_aktif`) VALUES
(1, 'Owner Toko Mochi', 'owner@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 'Jl. Sakura Manis No. 88, Jakarta Selatan', 'owner', 1),
(2, 'Budi Santoso', 'budi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '085611223344', 'Jl. Melati Indah Blok B-12, Bandung', 'pelanggan', 1),
(3, 'Siti Aminah', 'siti@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '087899887766', 'Perum Griya Asri No. 45, Surabaya', 'pelanggan', 1),
(4, 'Andi Wijaya', 'andi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081344556677', 'Jl. Sudirman Kav. 21, Jakarta Pusat', 'pelanggan', 1),
(5, 'Staff Toko Mochi', 'staff@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081200000001', 'Gudang Operasional Mochi Store, Jakarta', 'staff', 1);

INSERT INTO `kategori` (`id`, `nama_kategori`, `slug`, `deskripsi`) VALUES
(1, 'Original', 'original', 'Varian mochi klasik dengan taburan wijen sangrai dan isian kacang tanah tradisional yang gurih manis.'),
(2, 'Coklat', 'coklat', 'Varian mochi dengan isian pasta coklat belgia lumer, dark chocolate, dan taburan bubuk kakao premium.'),
(3, 'Strawberry', 'strawberry', 'Varian mochi segar dengan isian buah strawberry utuh, krim susu lembut, dan selai stroberi alami.'),
(4, 'Matcha', 'matcha', 'Varian mochi khas Jepang menggunakan bubuk green tea Uji asli dengan perpaduan pasta kacang merah atau krim matcha.');

INSERT INTO `produk` (`id`, `kategori_id`, `kode_produk`, `nama_produk`, `slug`, `deskripsi`, `varian_isi`, `harga_beli`, `harga_jual`, `stok`, `stok_minimum`, `berat_gram`, `gambar`, `status`) VALUES
(1, 1, 'MCH-ORI-001', 'Mochi Original Klasik (Kacang Tanah)', 'mochi-original-klasik', 'Kulit mochi super kenyal dan lembut berisi tumbukan kacang tanah sangrai manis dengan aroma wijen khas.', 'Isi 6, Isi 12, Isi 24', 15000.00, 25000.00, 45, 10, 250, 'Mochi Original Klasik.jpg', 'aktif'),
(2, 1, 'MCH-ORI-002', 'Mochi Original Premium Wijen', 'mochi-original-premium-wijen', 'Mochi klasik balut wijen putih & hitam sangrai dengan isian pasta kacang mete gurih.', 'Isi 6, Isi 12', 18000.00, 30000.00, 30, 8, 260, 'Mochi Original Premium Wijen.jpg', 'aktif'),
(3, 2, 'MCH-COK-001', 'Mochi Coklat Lumer (Choco Lava)', 'mochi-coklat-lumer', 'Sensasi coklat ganache premium yang langsung lumer di mulut pada gigitan pertama.', 'Isi 6, Isi 12, Isi 24', 20000.00, 35000.00, 50, 10, 280, 'Mochi Coklat Lumer.jpg', 'aktif'),
(4, 2, 'MCH-COK-002', 'Mochi Coklat Almond Crunch', 'mochi-coklat-almond', 'Perpaduan coklat susu lumer dan potongan kacang almond panggang yang renyah.', 'Isi 6, Isi 12', 22000.00, 38000.00, 25, 8, 300, 'Mochi Coklat Almond.jpg', 'aktif'),
(5, 3, 'MCH-STR-001', 'Mochi Strawberry Fresh Daifuku', 'mochi-strawberry-fresh', 'Ichigo Daifuku autentik berisi buah strawberry segar utuh dan krim susu vanilla ringan.', 'Isi 4, Isi 6, Isi 12', 24000.00, 42000.00, 20, 6, 320, 'Mochi Strawberry Fresh.jpg', 'aktif'),
(6, 3, 'MCH-STR-002', 'Mochi Strawberry Cream Cheese', 'mochi-strawberry-cream-cheese', 'Perpaduan selai strawberry asam-manis dengan krim keju gurih dalam balutan kulit mochi pink.', 'Isi 6, Isi 12', 23000.00, 40000.00, 32, 8, 290, 'Mochi Strawberry Cream Cheese.jpg', 'aktif'),
(7, 4, 'MCH-MAT-001', 'Mochi Matcha Uji Premium', 'mochi-matcha-premium', 'Menggunakan 100% bubuk Uji Matcha Jepang grade A dengan rasa pahit-manis yang elegan.', 'Isi 6, Isi 12', 25000.00, 45000.00, 28, 8, 280, 'Mochi Matcha Premium.jpg', 'aktif'),
(8, 4, 'MCH-MAT-002', 'Mochi Matcha Red Bean (Ogura)', 'mochi-matcha-red-bean', 'Kombinasi klasik kulit mochi teh hijau dengan isian pasta kacang merah Azuki lembut.', 'Isi 6, Isi 12', 23000.00, 40000.00, 8, 10, 280, 'Matcha Red Bean Mochi.jpg', 'aktif');

INSERT INTO `mutasi_stok` (`id`, `produk_id`, `jenis_mutasi`, `jumlah`, `stok_sebelum`, `stok_sesudah`, `nomor_referensi`, `keterangan`, `pengguna_id`, `tanggal`) VALUES
(1, 1, 'masuk_restock', 50, 0, 50, 'PO-PROD-001', 'Produksi awal batch #1', 1, '2026-09-01 08:00:00'),
(2, 1, 'keluar_penjualan', -5, 50, 45, 'ORD-20260901-001', 'Penjualan pelanggan Budi Santoso', 2, '2026-09-01 10:15:00'),
(3, 3, 'masuk_restock', 55, 0, 55, 'PO-PROD-001', 'Produksi awal batch #1', 1, '2026-09-01 08:00:00'),
(4, 3, 'keluar_penjualan', -5, 55, 50, 'ORD-20260902-002', 'Penjualan pelanggan Siti Aminah', 3, '2026-09-02 14:30:00'),
(5, 8, 'masuk_restock', 15, 0, 15, 'PO-PROD-002', 'Produksi Matcha Red Bean', 1, '2026-09-03 08:00:00'),
(6, 8, 'penyesuaian_opname', -7, 15, 8, 'OPN-20260905-01', 'Stok opname mingguan (sampel tester & kemasan rusak)', 1, '2026-09-05 17:00:00');

INSERT INTO `pesanan` (`id`, `no_pesanan`, `pengguna_id`, `total_belanja`, `ongkir`, `total_bayar`, `status_pesanan`, `status_pembayaran`, `metode_pembayaran`, `kurir`, `nomor_resi`, `nama_penerima`, `no_telp_penerima`, `alamat_pengiriman`, `catatan`, `is_read_admin`, `tanggal_pesanan`) VALUES
(1, 'ORD-20260901-001', 2, 125000.00, 15000.00, 140000.00, 'selesai', 'lunas', 'transfer_bank', 'JNE YES', 'JNE882910293', 'Budi Santoso', '085611223344', 'Jl. Melati Indah Blok B-12, Bandung', 'Mohon tambahkan ice gel agar tetap segar', 1, '2026-09-01 10:15:00'),
(2, 'ORD-20260902-002', 3, 175000.00, 0.00, 175000.00, 'dikirim', 'lunas', 'transfer_bank', 'GoSend Instant', 'GS-9920192', 'Siti Aminah', '087899887766', 'Perum Griya Asri No. 45, Surabaya', 'Gratis ongkir promo belanja > 150rb', 1, '2026-09-02 14:30:00'),
(3, 'ORD-20260906-003', 4, 82000.00, 12000.00, 94000.00, 'menunggu_pembayaran', 'belum_lunas', 'cod', 'J&T Express', NULL, 'Andi Wijaya', '081344556677', 'Jl. Sudirman Kav. 21, Jakarta Pusat', 'Bayar tunai ke kurir', 0, '2026-09-06 09:45:00');

INSERT INTO `detail_pesanan` (`id`, `pesanan_id`, `produk_id`, `varian_dipilih`, `kuantitas`, `harga_satuan`, `hpp_satuan`, `subtotal`) VALUES
(1, 1, 1, 'Isi 6', 5, 25000.00, 15000.00, 125000.00),
(2, 2, 3, 'Isi 6', 5, 35000.00, 20000.00, 175000.00),
(3, 3, 5, 'Isi 6', 1, 42000.00, 24000.00, 42000.00),
(4, 3, 6, 'Isi 6', 1, 40000.00, 23000.00, 40000.00);

INSERT INTO `akun_rekening` (`kode_akun`, `nama_akun`, `kelompok_akun`, `posisi_normal`, `saldo_awal`) VALUES
('101', 'Kas Tunai (COD)', 'Aset', 'Debit', 5000000.00),
('102', 'Bank BCA Bisnis (Transfer)', 'Aset', 'Debit', 15000000.00),
('103', 'Piutang Usaha', 'Aset', 'Debit', 0.00),
('104', 'Persediaan Barang Jadi (Mochi)', 'Aset', 'Debit', 4500000.00),
('201', 'Utang Usaha Bahan Baku', 'Kewajiban', 'Kredit', 0.00),
('301', 'Modal Pemilik Usaha', 'Ekuitas', 'Kredit', 24500000.00),
('401', 'Pendapatan Penjualan Mochi', 'Pendapatan', 'Kredit', 0.00),
('402', 'Pendapatan Ongkos Kirim', 'Pendapatan', 'Kredit', 0.00),
('501', 'Harga Pokok Penjualan (HPP)', 'Beban_Pokok', 'Debit', 0.00),
('601', 'Beban Bahan Baku & Kemasan', 'Beban_Operasional', 'Debit', 0.00),
('602', 'Beban Pengiriman & Kurir', 'Beban_Operasional', 'Debit', 0.00),
('603', 'Beban Operasional Toko & Listrik', 'Beban_Operasional', 'Debit', 0.00);

INSERT INTO `jurnal_keuangan` (`id`, `no_jurnal`, `tanggal`, `kode_akun`, `debit`, `kredit`, `keterangan`, `referensi_transaksi`, `pengguna_id`) VALUES
(1, 'JRN-20260901-001', '2026-09-01', '102', 140000.00, 0.00, 'Penerimaan Transfer Bank BCA Pesanan Budi Santoso', 'ORD-20260901-001', 1),
(2, 'JRN-20260901-001', '2026-09-01', '401', 0.00, 125000.00, 'Pendapatan Penjualan Mochi Original Klasik (5 box)', 'ORD-20260901-001', 1),
(3, 'JRN-20260901-001', '2026-09-01', '402', 0.00, 15000.00, 'Pendapatan Ongkos Kirim Pesanan ORD-20260901-001', 'ORD-20260901-001', 1),
(4, 'JRN-20260901-002', '2026-09-01', '501', 75000.00, 0.00, 'Pengakuan HPP 5 Box Mochi Original Klasik', 'ORD-20260901-001', 1),
(5, 'JRN-20260901-002', '2026-09-01', '104', 0.00, 75000.00, 'Pengurangan Persediaan Barang Jadi', 'ORD-20260901-001', 1),
(6, 'JRN-20260902-003', '2026-09-02', '102', 175000.00, 0.00, 'Penerimaan Transfer Bank BCA Pesanan Siti Aminah', 'ORD-20260902-002', 1),
(7, 'JRN-20260902-003', '2026-09-02', '401', 0.00, 175000.00, 'Pendapatan Penjualan Mochi Coklat Lumer (5 box)', 'ORD-20260902-002', 1),
(8, 'JRN-20260902-004', '2026-09-02', '501', 100000.00, 0.00, 'Pengakuan HPP 5 Box Mochi Coklat Lumer', 'ORD-20260902-002', 1),
(9, 'JRN-20260902-004', '2026-09-02', '104', 0.00, 100000.00, 'Pengurangan Persediaan Barang Jadi', 'ORD-20260902-002', 1),
(10, 'JRN-20260904-005', '2026-09-04', '601', 450000.00, 0.00, 'Pembelian Tepung Ketan Jepang, Uji Matcha & Box Kemasan', 'BBN-OPR-001', 1),
(11, 'JRN-20260904-005', '2026-09-04', '102', 0.00, 450000.00, 'Pembayaran Bahan Baku via Bank BCA', 'BBN-OPR-001', 1);

INSERT INTO `ulasan` (`id`, `pengguna_id`, `pesanan_id`, `produk_id`, `rating`, `komentar`, `dibuat_pada`) VALUES
(1, 2, 1, 1, 5, 'Kulit mochinya super lembut dan kenyal, isian kacang tanahnya wangi banget! Pengiriman cepat dengan ice pack.', '2026-09-02 14:20:00'),
(2, 3, 2, 4, 5, 'Mochi Coklat Almond favorit keluarga! Coklatnya lumer tapi tidak bikin enek, kacang almondnya renyah.', '2026-09-06 11:05:00'),
(3, 4, NULL, 7, 5, 'Rasa Matcha Premium-nya autentik seperti mochi di Kyoto. Cocok banget buat hampers ulang tahun sahabat.', '2026-09-09 16:45:00'),
(4, 2, NULL, 6, 4, 'Strawberry Cream Cheese perpaduannya pas, segar asam manis creamy. Bakal repeat order lagi!', '2026-09-12 09:30:00');

INSERT INTO `promo` (`id`, `kode_promo`, `judul`, `deskripsi`, `tipe_diskon`, `nilai_diskon`, `min_belanja`, `berlaku_hingga`, `status`) VALUES
(1, 'MOCHIBARU15', 'Diskon Pelanggan Baru 15%', 'Nikmati potongan 15% untuk pembelian pertama semua varian Gift Box Mo-Chi Time.', 'persen', 15.00, 50000.00, '2026-12-31', 'aktif'),
(2, 'HEMAT10K', 'Potongan Langsung Rp 10.000', 'Belanja makin hemat untuk teman ngeteh sore hari dengan potongan Rp 10.000.', 'nominal', 10000.00, 60000.00, '2026-12-31', 'aktif'),
(3, 'MATCHALOVER20', 'Spesial Pecinta Matcha 20%', 'Diskon 20% khusus pembelian paket bundling varian Matcha Premium & Red Bean.', 'persen', 20.00, 100000.00, '2026-12-31', 'aktif');
