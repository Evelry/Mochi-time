-- ============================================================
-- MIGRASI: detail produk (daya tahan), wishlist & ulasan
-- Jalankan SEKALI pada database lama (phpMyAdmin).
-- Jika kolom/tabel sudah ada, bagian terkait akan menghasilkan error "Duplicate column" -> lewati.
-- ============================================================
ALTER TABLE `produk`
  ADD COLUMN `daya_tahan` VARCHAR(255) DEFAULT NULL AFTER `berat_gram`,
  ADD COLUMN `saran_penyajian` TEXT DEFAULT NULL AFTER `daya_tahan`;

UPDATE `produk` SET
  `daya_tahan` = 'Tahan 3 hari di suhu ruang, 7 hari di kulkas',
  `saran_penyajian` = 'Simpan di wadah tertutup. Jika dari kulkas, diamkan 15 menit di suhu ruang sebelum disajikan agar kenyal.'
WHERE `daya_tahan` IS NULL;

CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pengguna_id` INT NOT NULL,
  `produk_id` INT NOT NULL,
  `dibuat_pada` DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_user_produk` (`pengguna_id`, `produk_id`),
  CONSTRAINT `fk_wishlist_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `ulasan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pengguna_id` INT NOT NULL,
  `pesanan_id` INT DEFAULT NULL,
  `produk_id` INT DEFAULT NULL,
  `rating` TINYINT NOT NULL DEFAULT 5,
  `komentar` TEXT NOT NULL,
  `dibuat_pada` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_ulasan_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ulasan_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
