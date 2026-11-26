-- ============================================================
-- MIGRASI RBAC: admin/user  ->  owner/staff/pelanggan (+kasir disiapkan)
-- Jalankan SEKALI pada database lama (phpMyAdmin).
-- ============================================================

-- 1) Perluas ENUM sementara agar nilai lama & baru sama-sama valid
ALTER TABLE `pengguna`
  MODIFY `peran` ENUM('admin','user','owner','staff','pelanggan','kasir') NOT NULL DEFAULT 'pelanggan';

-- 2) Konversi data lama
UPDATE `pengguna` SET `peran` = 'owner'     WHERE `peran` = 'admin';
UPDATE `pengguna` SET `peran` = 'pelanggan' WHERE `peran` = 'user';

-- 3) Ciutkan ENUM ke definisi final
ALTER TABLE `pengguna`
  MODIFY `peran` ENUM('owner','staff','pelanggan','kasir') NOT NULL DEFAULT 'pelanggan';

-- 4) Akun demo (password: password123). Abaikan jika tidak diperlukan.
UPDATE `pengguna` SET `email` = 'owner@gmail.com' WHERE `email` = 'admin@gmail.com';
INSERT IGNORE INTO `pengguna` (`nama_lengkap`,`email`,`kata_sandi`,`no_telp`,`alamat`,`peran`,`status_aktif`)
VALUES ('Staff Toko Mochi','staff@gmail.com','$2y$10$h6wYCDRN.TkSvdHDKb.lJ.mAJVXewX4wisVkDbWbgI0Lr.3Gj8/Gq','081200000001','Gudang Mochi Store','staff',1);
