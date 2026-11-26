<?php
class WishlistController {
    public function index(): void {
        require_login();
        $stmt = db()->prepare("
            SELECT w.id AS wishlist_id, w.dibuat_pada AS disimpan_pada, p.*, k.nama_kategori
            FROM wishlist w
            JOIN produk p ON p.id = w.produk_id
            JOIN kategori k ON k.id = p.kategori_id
            WHERE w.pengguna_id = ?
            ORDER BY w.dibuat_pada DESC
        ");
        $stmt->execute([auth()['id']]);
        $items = $stmt->fetchAll();
        view('wishlist/index', compact('items'));
    }

    public function toggle(): void {
        require_login();
        verify_csrf();
        $uid      = auth()['id'];
        $produkId = (int)($_POST['produk_id'] ?? 0);
        $redirect = $_POST['redirect'] ?? base_url('index.php?route=catalog');

        if ($produkId > 0) {
            $cek = db()->prepare("SELECT id FROM wishlist WHERE pengguna_id = ? AND produk_id = ?");
            $cek->execute([$uid, $produkId]);
            $exist = $cek->fetchColumn();

            if ($exist) {
                db()->prepare("DELETE FROM wishlist WHERE id = ?")->execute([$exist]);
                flash('info', 'Produk dihapus dari daftar Wishlist favorit.');
            } else {
                db()->prepare("INSERT INTO wishlist (pengguna_id, produk_id) VALUES (?, ?)")->execute([$uid, $produkId]);
                flash('success', 'Produk berhasil disimpan ke Wishlist favorit!');
            }
        }
        // Hanya izinkan redirect ke halaman aplikasi ini (hindari open redirect).
        if (strpos($redirect, base_url('index.php')) !== 0) $redirect = base_url('index.php?route=catalog');
        redirect($redirect);
    }
}
