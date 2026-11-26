<?php
class HomeController {
    public function index() {
        $u = auth();
        if (in_array($u['peran'], ['owner', 'staff'], true)) {
            // Admin Dashboard Stats
            $total_pendapatan = is_owner()
                ? db()->query("SELECT SUM(total_bayar) FROM pesanan WHERE status_pembayaran='lunas'")->fetchColumn()
                : null; // Ringkasan keuangan hanya untuk owner
            $pesanan_aktif = db()->query("SELECT COUNT(*) FROM pesanan WHERE status_pesanan IN ('menunggu_pembayaran','diproses','dikirim')")->fetchColumn();
            $stok_menipis = db()->query("SELECT * FROM produk WHERE stok <= stok_minimum")->fetchAll();
            $produk_terlaris = db()->query("
                SELECT p.nama_produk, SUM(d.kuantitas) as total_terjual 
                FROM detail_pesanan d 
                JOIN produk p ON d.produk_id = p.id 
                GROUP BY d.produk_id 
                ORDER BY total_terjual DESC LIMIT 5
            ")->fetchAll();
            
            view('home/index', compact('total_pendapatan', 'pesanan_aktif', 'stok_menipis', 'produk_terlaris'));
        } else {
            // Customer Dashboard / Menu
            require_once __DIR__.'/CatalogController.php';
            (new CatalogController())->index();
        }
    }
}
