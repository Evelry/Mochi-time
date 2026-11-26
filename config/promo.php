<?php
/**
 * Helper fitur Promo.
 *
 * - promo_ensure_schema() membuat/menyesuaikan tabel `promo` dan kolom diskon pada `pesanan`
 *   secara otomatis (tidak perlu import SQL manual). Saat tabel promo baru dibuat,
 *   2 promo contoh yang sedang aktif ikut ditambahkan.
 * - promo_terapkan() memvalidasi promo yang dipilih pelanggan (disimpan di session)
 *   terhadap subtotal keranjang dan menghitung nominal diskonnya.
 */

function promo_kolom_ada(PDO $pdo, string $tabel, string $kolom): bool {
    $r = $pdo->query("SHOW COLUMNS FROM `$tabel` LIKE " . $pdo->quote($kolom));
    return $r && $r->fetch() !== false;
}

/** Dua promo contoh yang langsung aktif (30 hari dari sekarang). */
function promo_seed_contoh(PDO $pdo): void {
    $pdo->exec("INSERT IGNORE INTO `promo`
        (`kode_promo`,`judul`,`deskripsi`,`jenis_diskon`,`nilai_diskon`,`min_belanja`,`maks_diskon`,`mulai_pada`,`berakhir_pada`,`status`) VALUES
        ('MOCHI10','Diskon 10% Semua Mochi','Nikmati diskon 10% untuk semua varian mochi. Maksimal potongan Rp25.000.','persen',10,50000,25000,NOW(),DATE_ADD(NOW(), INTERVAL 30 DAY),'aktif'),
        ('HEMAT15K','Potongan Rp15.000 Belanja Seru','Potongan langsung Rp15.000 untuk pembelian minimal Rp100.000.','nominal',15000,100000,NULL,NOW(),DATE_ADD(NOW(), INTERVAL 30 DAY),'aktif')");
}

function promo_ensure_schema(): bool {
    static $ok = null;
    if ($ok !== null) return $ok;
    if (!empty($_SESSION['promo_schema_v1'])) return $ok = true;

    try {
        $pdo = db();
        $sudahAda = $pdo->query("SHOW TABLES LIKE 'promo'")->fetchColumn() !== false;

        $pdo->exec("CREATE TABLE IF NOT EXISTS `promo` (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Daftar promo dan diskon toko'");

        $perubahan = false;

        // Skema lama dari dump db_mochi_erp.sql (tipe_diskon + berlaku_hingga) -> ubah ke skema baru
        // tanpa menghilangkan data promo yang sudah ada.
        if ($sudahAda && promo_kolom_ada($pdo, 'promo', 'tipe_diskon') && !promo_kolom_ada($pdo, 'promo', 'jenis_diskon')) {
            $pdo->exec("ALTER TABLE `promo` CHANGE `tipe_diskon` `jenis_diskon` ENUM('persen','nominal') NOT NULL DEFAULT 'persen'");
            $pdo->exec("ALTER TABLE `promo` MODIFY `kode_promo` VARCHAR(30) DEFAULT NULL");
            $pdo->exec("ALTER TABLE `promo` MODIFY `deskripsi` TEXT DEFAULT NULL");
            if (!promo_kolom_ada($pdo, 'promo', 'gambar')) {
                $pdo->exec("ALTER TABLE `promo` ADD COLUMN `gambar` VARCHAR(255) DEFAULT NULL");
            }
            if (!promo_kolom_ada($pdo, 'promo', 'dibuat_pada')) {
                $pdo->exec("ALTER TABLE `promo` ADD COLUMN `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP");
            }
            $pdo->exec("ALTER TABLE `promo` ADD COLUMN `mulai_pada` DATETIME NULL, ADD COLUMN `berakhir_pada` DATETIME NULL");
            $pdo->exec("UPDATE `promo` SET `mulai_pada` = CURDATE(), `berakhir_pada` = CONCAT(`berlaku_hingga`, ' 23:59:59')");
            $pdo->exec("ALTER TABLE `promo` MODIFY `mulai_pada` DATETIME NOT NULL, MODIFY `berakhir_pada` DATETIME NOT NULL");
            $pdo->exec("ALTER TABLE `promo` DROP COLUMN `berlaku_hingga`");
            $perubahan = true;
        }

        // Tabel dari migrasi sebelumnya belum punya kolom baru -> tambahkan.
        $tambahan = [
            'promo' => [
                'kode_promo'  => "ADD COLUMN `kode_promo` VARCHAR(30) DEFAULT NULL AFTER `id`",
                'min_belanja' => "ADD COLUMN `min_belanja` DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `nilai_diskon`",
                'maks_diskon' => "ADD COLUMN `maks_diskon` DECIMAL(12,2) DEFAULT NULL AFTER `min_belanja`",
            ],
            'pesanan' => [
                'diskon'     => "ADD COLUMN `diskon` DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `total_belanja`",
                'promo_id'   => "ADD COLUMN `promo_id` INT DEFAULT NULL AFTER `diskon`",
                'nama_promo' => "ADD COLUMN `nama_promo` VARCHAR(150) DEFAULT NULL AFTER `promo_id`",
            ],
        ];
        foreach ($tambahan as $tabel => $kolomKolom) {
            foreach ($kolomKolom as $kolom => $ddl) {
                if (!promo_kolom_ada($pdo, $tabel, $kolom)) {
                    $pdo->exec("ALTER TABLE `$tabel` $ddl");
                    $perubahan = true;
                }
            }
        }
        $idx = $pdo->query("SHOW INDEX FROM `promo` WHERE Column_name='kode_promo' AND Non_unique=0")->fetch();
        if (!$idx) {
            $pdo->exec("ALTER TABLE `promo` ADD UNIQUE KEY `uq_promo_kode` (`kode_promo`)");
        }

        // Promo contoh: saat tabel baru dibuat, atau saat tabel lama baru disesuaikan dan masih kosong.
        if (!$sudahAda || ($perubahan && (int)$pdo->query("SELECT COUNT(*) FROM `promo`")->fetchColumn() === 0)) {
            promo_seed_contoh($pdo);
        }

        $_SESSION['promo_schema_v1'] = true;
        return $ok = true;
    } catch (Throwable $e) {
        error_log('Promo schema error: ' . $e->getMessage());
        return $ok = false;
    }
}

/** Promo yang sedang berlaku (status aktif dan dalam periode). */
function promo_aktif_list(): array {
    try {
        return db()->query("SELECT * FROM promo
            WHERE status='aktif' AND mulai_pada <= NOW() AND berakhir_pada >= NOW()
            ORDER BY mulai_pada DESC, id DESC")->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

/** Ambil satu promo yang sedang berlaku berdasarkan id atau kode. */
function promo_cari(?int $id = null, ?string $kode = null): ?array {
    try {
        if ($id) {
            $s = db()->prepare("SELECT * FROM promo WHERE id=? AND status='aktif' AND mulai_pada <= NOW() AND berakhir_pada >= NOW() LIMIT 1");
            $s->execute([$id]);
        } elseif ($kode !== null && $kode !== '') {
            $s = db()->prepare("SELECT * FROM promo WHERE UPPER(kode_promo)=UPPER(?) AND status='aktif' AND mulai_pada <= NOW() AND berakhir_pada >= NOW() LIMIT 1");
            $s->execute([trim($kode)]);
        } else {
            return null;
        }
        $row = $s->fetch();
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

/** Hitung diskon sebuah promo untuk subtotal tertentu. Return ['ok','diskon','pesan']. */
function promo_hitung(array $p, float $subtotal): array {
    $min = (float)($p['min_belanja'] ?? 0);
    if ($subtotal <= 0) {
        return ['ok' => false, 'diskon' => 0.0, 'pesan' => 'Tambahkan produk ke keranjang terlebih dahulu.'];
    }
    if ($subtotal < $min) {
        return ['ok' => false, 'diskon' => 0.0,
            'pesan' => 'Belanja minimal ' . rupiah($min) . ' untuk memakai promo ini (kurang ' . rupiah($min - $subtotal) . ').'];
    }
    if (($p['jenis_diskon'] ?? 'persen') === 'persen') {
        $diskon = floor($subtotal * ((float)$p['nilai_diskon'] / 100));
        $maks = (float)($p['maks_diskon'] ?? 0);
        if ($maks > 0) $diskon = min($diskon, $maks);
    } else {
        $diskon = (float)$p['nilai_diskon'];
    }
    $diskon = max(0.0, min($diskon, $subtotal));
    return ['ok' => true, 'diskon' => $diskon, 'pesan' => null];
}

/**
 * Promo yang sedang dipakai pelanggan (session) divalidasi ulang terhadap subtotal.
 * Return ['promo' => ?array, 'diskon' => float, 'pesan' => ?string]
 * 'pesan' terisi jika promo yang tadinya dipilih sudah tidak berlaku (dan dilepas otomatis).
 */
function promo_terapkan(float $subtotal): array {
    $kosong = ['promo' => null, 'diskon' => 0.0, 'pesan' => null];
    $id = (int)($_SESSION['promo_id'] ?? 0);
    if (!$id) return $kosong;

    $p = promo_cari($id);
    if (!$p) {
        unset($_SESSION['promo_id']);
        return ['promo' => null, 'diskon' => 0.0, 'pesan' => 'Promo yang dipilih sudah tidak berlaku dan dilepas dari pesananmu.'];
    }
    $h = promo_hitung($p, $subtotal);
    if (!$h['ok']) {
        unset($_SESSION['promo_id']);
        return ['promo' => null, 'diskon' => 0.0, 'pesan' => 'Promo "' . $p['judul'] . '" dilepas. ' . $h['pesan']];
    }
    return ['promo' => $p, 'diskon' => $h['diskon'], 'pesan' => null];
}

/** Teks singkat nilai diskon, mis. "10%" atau "Rp 15.000". */
function promo_label_diskon(array $p): string {
    if (($p['jenis_diskon'] ?? '') === 'persen') {
        return rtrim(rtrim(number_format((float)$p['nilai_diskon'], 2, '.', ''), '0'), '.') . '%';
    }
    return rupiah($p['nilai_diskon']);
}
