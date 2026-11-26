<?php
class StokController {
    public function index(): void {
        require_internal();

        if (is_post() && ($_POST['action'] ?? '') === 'tambah_mutasi') {
            verify_csrf();
            $produkId  = (int)($_POST['produk_id'] ?? 0);
            $jenis     = $_POST['jenis_mutasi'] ?? 'masuk_restock';
            $jumlahInp = (int)($_POST['jumlah'] ?? 0);
            $ref       = trim($_POST['nomor_referensi'] ?? '');
            $ket       = trim($_POST['keterangan'] ?? '');

            $allowed = ['masuk_restock', 'penyesuaian_opname', 'retur_masuk'];
            if (!in_array($jenis, $allowed, true)) $jenis = 'masuk_restock';

            $s = db()->prepare("SELECT * FROM produk WHERE id = ?");
            $s->execute([$produkId]);
            $prod = $s->fetch();

            if (!$prod || $jumlahInp === 0) {
                flash('danger', 'Pilih produk dan masukkan jumlah mutasi yang valid.');
                redirect(base_url('index.php?route=stok'));
            }

            $delta       = ($jenis === 'penyesuaian_opname') ? $jumlahInp : abs($jumlahInp);
            $stokSebelum = (int)$prod['stok'];
            $stokSesudah = max(0, $stokSebelum + $delta);
            $deltaAktual = $stokSesudah - $stokSebelum;

            db()->beginTransaction();
            try {
                db()->prepare("UPDATE produk SET stok = ? WHERE id = ?")->execute([$stokSesudah, $produkId]);
                db()->prepare("
                    INSERT INTO mutasi_stok (produk_id, jenis_mutasi, jumlah, stok_sebelum, stok_sesudah, nomor_referensi, keterangan, pengguna_id)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ")->execute([
                    $produkId, $jenis, $deltaAktual, $stokSebelum, $stokSesudah,
                    $ref !== '' ? $ref : ('MUT-' . date('YmdHis')),
                    $ket !== '' ? $ket : 'Input manual admin',
                    auth()['id'],
                ]);
                db()->commit();
                flash('success', 'Mutasi stok berhasil dicatat! Stok ' . $prod['nama_produk'] . ' kini ' . $stokSesudah . ' box.');
            } catch (Throwable $e) {
                db()->rollBack();
                flash('danger', 'Gagal mencatat mutasi stok.');
            }
            redirect(base_url('index.php?route=stok'));
        }

        $filterProduk = (int)($_GET['produk_id'] ?? 0);
        $filterJenis  = trim($_GET['jenis'] ?? '');

        $sql = "SELECT m.*, p.nama_produk, p.kode_produk, u.nama_lengkap AS nama_admin
                FROM mutasi_stok m
                JOIN produk p ON p.id = m.produk_id
                LEFT JOIN pengguna u ON u.id = m.pengguna_id
                WHERE 1=1";
        $params = [];
        if ($filterProduk > 0) {
            $sql .= " AND m.produk_id = ?";
            $params[] = $filterProduk;
        }
        if ($filterJenis !== '') {
            $sql .= " AND m.jenis_mutasi = ?";
            $params[] = $filterJenis;
        }
        $sql .= " ORDER BY m.tanggal DESC, m.id DESC";

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        $mutasi = $stmt->fetchAll();

        $totalMasuk  = (int)db()->query("SELECT COALESCE(SUM(jumlah),0) FROM mutasi_stok WHERE jumlah > 0")->fetchColumn();
        $totalKeluar = (int)db()->query("SELECT COALESCE(SUM(ABS(jumlah)),0) FROM mutasi_stok WHERE jumlah < 0")->fetchColumn();
        $produkList  = db()->query("SELECT id, kode_produk, nama_produk, stok, stok_minimum FROM produk ORDER BY nama_produk ASC")->fetchAll();

        view('stok/index', compact('mutasi', 'produkList', 'filterProduk', 'filterJenis', 'totalMasuk', 'totalKeluar'));
    }
}
