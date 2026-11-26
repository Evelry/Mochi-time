-- ============================================================
-- MIGRASI PROMO (aman dijalankan berulang kali)
-- Jalankan pada database db_mochi_erp yang sudah berisi data.
-- Tidak menghapus data. Catatan: aplikasi juga menjalankan penyesuaian ini
-- secara otomatis saat halaman Promo/Keranjang dibuka, jadi file ini opsional.
-- Jika tabel `promo` Anda masih skema lama (kolom tipe_diskon / berlaku_hingga),
-- cukup buka halaman Promo di aplikasi; konversi dilakukan otomatis.
-- ============================================================

CREATE TABLE IF NOT EXISTS `ulasan_pelanggan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_pelanggan` VARCHAR(100) NOT NULL,
  `isi_ulasan` TEXT NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `chk_ulasan_rating` CHECK (`rating` BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Testimoni yang ditampilkan pada halaman publik';

CREATE TABLE IF NOT EXISTS `promo` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_promo` VARCHAR(30) DEFAULT NULL,
  `judul` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `jenis_diskon` ENUM('persen','nominal') NOT NULL DEFAULT 'persen',
  `nilai_diskon` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `min_belanja` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `maks_diskon` DECIMAL(12,2) DEFAULT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `mulai_pada` DATETIME NOT NULL,
  `berakhir_pada` DATETIME NOT NULL,
  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_promo_kode` (`kode_promo`),
  INDEX `idx_promo_aktif_periode` (`status`,`mulai_pada`,`berakhir_pada`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Daftar promo dan diskon toko';

-- Konversi skema lama (kolom tipe_diskon / berlaku_hingga dari db_mochi_erp.sql) ke skema baru.
-- Dilewati otomatis bila tabel sudah memakai skema baru. Data promo lama dipertahankan.
SET @s = (SELECT IF(COUNT(*)>0, 'ALTER TABLE `promo` CHANGE `tipe_diskon` `jenis_diskon` ENUM(''persen'',''nominal'') NOT NULL DEFAULT ''persen''', 'SELECT 1') FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='tipe_diskon');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)>0, 'ALTER TABLE `promo` MODIFY `kode_promo` VARCHAR(30) DEFAULT NULL', 'SELECT 1') FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='berlaku_hingga');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)>0, 'ALTER TABLE `promo` MODIFY `deskripsi` TEXT DEFAULT NULL', 'SELECT 1') FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='berlaku_hingga');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `promo` ADD COLUMN `gambar` VARCHAR(255) DEFAULT NULL', 'SELECT 1') FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='gambar');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `promo` ADD COLUMN `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP', 'SELECT 1') FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='dibuat_pada');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `promo` ADD COLUMN `mulai_pada` DATETIME NULL', 'SELECT 1') FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='mulai_pada');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `promo` ADD COLUMN `berakhir_pada` DATETIME NULL', 'SELECT 1') FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='berakhir_pada');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)>0, 'UPDATE `promo` SET `mulai_pada`=CURDATE(), `berakhir_pada`=CONCAT(`berlaku_hingga`,'' 23:59:59'')', 'SELECT 1') FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='berlaku_hingga');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)>0, 'ALTER TABLE `promo` MODIFY `mulai_pada` DATETIME NOT NULL, MODIFY `berakhir_pada` DATETIME NOT NULL', 'SELECT 1') FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='berlaku_hingga');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)>0, 'ALTER TABLE `promo` DROP COLUMN `berlaku_hingga`', 'SELECT 1') FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='berlaku_hingga');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Kolom tambahan pada tabel promo (jika tabel dibuat dari migrasi sebelumnya)
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `promo` ADD COLUMN `kode_promo` VARCHAR(30) DEFAULT NULL AFTER `id`', 'SELECT 1')
  FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='kode_promo');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `promo` ADD COLUMN `min_belanja` DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `nilai_diskon`', 'SELECT 1')
  FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='min_belanja');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `promo` ADD COLUMN `maks_diskon` DECIMAL(12,2) DEFAULT NULL AFTER `min_belanja`', 'SELECT 1')
  FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promo' AND COLUMN_NAME='maks_diskon');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Kolom diskon pada tabel pesanan
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `pesanan` ADD COLUMN `diskon` DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `total_belanja`', 'SELECT 1')
  FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pesanan' AND COLUMN_NAME='diskon');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `pesanan` ADD COLUMN `promo_id` INT DEFAULT NULL AFTER `diskon`', 'SELECT 1')
  FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pesanan' AND COLUMN_NAME='promo_id');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `pesanan` ADD COLUMN `nama_promo` VARCHAR(150) DEFAULT NULL AFTER `promo_id`', 'SELECT 1')
  FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pesanan' AND COLUMN_NAME='nama_promo');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Dua promo contoh yang sedang aktif selama 30 hari (dilewati bila kodenya sudah ada)
INSERT IGNORE INTO `promo`
(`kode_promo`,`judul`,`deskripsi`,`jenis_diskon`,`nilai_diskon`,`min_belanja`,`maks_diskon`,`mulai_pada`,`berakhir_pada`,`status`) VALUES
('MOCHI10','Diskon 10% Semua Mochi','Nikmati diskon 10% untuk semua varian mochi. Maksimal potongan Rp25.000.','persen',10,50000,25000,NOW(),DATE_ADD(NOW(), INTERVAL 30 DAY),'aktif'),
('HEMAT15K','Potongan Rp15.000 Belanja Seru','Potongan langsung Rp15.000 untuk pembelian minimal Rp100.000.','nominal',15000,100000,NULL,NOW(),DATE_ADD(NOW(), INTERVAL 30 DAY),'aktif');
