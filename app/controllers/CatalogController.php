<?php
/**
 * Katalog publik: daftar produk (filter + sorting + pencarian) dan halaman detail.
 * Dapat diakses guest, pelanggan, staff, dan owner.
 */
class CatalogController {
    /** Opsi sorting (whitelist) => klausa ORDER BY. */
    private const SORT = [
        'terbaru'  => 'p.id DESC',
        'termurah' => 'p.harga_jual ASC, p.id DESC',
        'termahal' => 'p.harga_jual DESC, p.id DESC',
        'terlaris' => 'terjual DESC, p.stok DESC, p.id DESC',
    ];

    public function index() {
        $kategori = (int)($_GET['kategori'] ?? 0);
        $q        = trim($_GET['q'] ?? '');
        $sort     = $_GET['sort'] ?? 'terbaru';
        if (!isset(self::SORT[$sort])) $sort = 'terbaru';

        $sql = "SELECT p.*, k.nama_kategori,
                    (SELECT COALESCE(SUM(d.kuantitas),0) FROM detail_pesanan d WHERE d.produk_id = p.id) AS terjual,
                    (SELECT ROUND(AVG(u.rating),1) FROM ulasan u WHERE u.produk_id = p.id) AS rata_rating,
                    (SELECT COUNT(*) FROM ulasan u WHERE u.produk_id = p.id) AS jml_ulasan
                FROM produk p
                JOIN kategori k ON k.id = p.kategori_id
                WHERE p.status = 'aktif'";
        $args = [];
        if ($kategori > 0) { $sql .= " AND p.kategori_id = ?"; $args[] = $kategori; }
        if ($q !== '')     { $sql .= " AND p.nama_produk LIKE ?"; $args[] = '%'.$q.'%'; }
        $sql .= " ORDER BY ".self::SORT[$sort];

        $stmt = db()->prepare($sql);
        $stmt->execute($args);
        $rows = $stmt->fetchAll();
        $kategoriList = db()->query("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori")->fetchAll();
        $sortOptions = [
            'terbaru'  => 'Terbaru',
            'termurah' => 'Harga Termurah',
            'termahal' => 'Harga Termahal',
            'terlaris' => 'Terlaris / Stok Tersedia',
        ];
        view('catalog/index', compact('rows', 'kategoriList', 'kategori', 'q', 'sort', 'sortOptions'));
    }

    public function detail() {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = db()->prepare("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON k.id = p.kategori_id WHERE p.id = ?");
        $stmt->execute([$id]);
        $p = $stmt->fetch();

        // Produk nonaktif hanya boleh dilihat staff/owner (mode pratinjau).
        if (!$p || ($p['status'] !== 'aktif' && !is_internal())) {
            flash('danger', 'Produk tidak ditemukan.');
            redirect(base_url('index.php?route=catalog'));
        }

        $r = db()->prepare("SELECT ROUND(AVG(rating),1) AS rata, COUNT(*) AS jumlah FROM ulasan WHERE produk_id = ?");
        $r->execute([$id]);
        $ringkas = $r->fetch();
        $rata   = $ringkas['jumlah'] ? (float)$ringkas['rata'] : 0.0;
        $jumlah = (int)$ringkas['jumlah'];

        $u = db()->prepare("SELECT u.rating, u.komentar, u.dibuat_pada, pg.nama_lengkap
                            FROM ulasan u JOIN pengguna pg ON pg.id = u.pengguna_id
                            WHERE u.produk_id = ? ORDER BY u.dibuat_pada DESC, u.id DESC LIMIT 10");
        $u->execute([$id]);
        $ulasan = $u->fetchAll();

        $inWishlist = false;
        if (role() === 'pelanggan') {
            $w = db()->prepare("SELECT 1 FROM wishlist WHERE pengguna_id = ? AND produk_id = ?");
            $w->execute([auth()['id'], $id]);
            $inWishlist = (bool)$w->fetchColumn();
        }
        $varian = array_filter(array_map('trim', explode(',', (string)$p['varian_isi'])));

        view('catalog/detail', compact('p', 'rata', 'jumlah', 'ulasan', 'inWishlist', 'varian'));
    }
}
