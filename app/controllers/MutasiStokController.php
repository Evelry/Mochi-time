<?php
class MutasiStokController {
    public function index() {
        require_internal();

        $rows = db()->query("
            SELECT m.*, p.nama_produk, p.kode_produk, u.nama_lengkap
            FROM mutasi_stok m
            JOIN produk p ON p.id = m.produk_id
            LEFT JOIN pengguna u ON u.id = m.pengguna_id
            ORDER BY m.tanggal DESC, m.id DESC
        ")->fetchAll();

        $summary = db()->query("
            SELECT
                COALESCE(SUM(CASE WHEN jenis_mutasi IN ('masuk_restock','retur_masuk') THEN ABS(jumlah) ELSE 0 END),0) AS total_masuk,
                COALESCE(SUM(CASE WHEN jenis_mutasi='keluar_penjualan' THEN ABS(jumlah) ELSE 0 END),0) AS total_keluar,
                COUNT(*) AS total_transaksi
            FROM mutasi_stok
        ")->fetch();

        view('mutasi_stok/index', compact('rows', 'summary'));
    }
}
