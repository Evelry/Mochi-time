-- Jalankan sekali melalui phpMyAdmin jika memakai database dari versi sebelumnya.
-- Password seluruh akun demo di bawah menjadi: password123
UPDATE pengguna
SET kata_sandi = '$2y$10$h6wYCDRN.TkSvdHDKb.lJ.mAJVXewX4wisVkDbWbgI0Lr.3Gj8/Gq',
    status_aktif = 1
WHERE email IN ('owner@gmail.com', 'staff@gmail.com', 'budi@gmail.com', 'dewi@gmail.com');
