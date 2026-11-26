<?php
class HalamanController {
    public function testimoni(): void {
        if (is_post()) {
            require_login();
            verify_csrf();
            $u        = auth();
            $rating   = max(1, min(5, (int)($_POST['rating'] ?? 5)));
            $produkId = !empty($_POST['produk_id']) ? (int)$_POST['produk_id'] : null;
            $komentar = trim($_POST['komentar'] ?? '');

            if ($komentar === '') {
                flash('danger', 'Komentar ulasan tidak boleh kosong.');
            } else {
                db()->prepare("INSERT INTO ulasan (pengguna_id, produk_id, rating, komentar) VALUES (?, ?, ?, ?)")
                    ->execute([$u['id'], $produkId, $rating, $komentar]);
                flash('success', 'Terima kasih! Ulasan dan testimoni kamu berhasil diterbitkan.');
            }
            redirect(base_url('index.php?route=testimoni'));
        }

        $ulasan = db()->query("
            SELECT u.*, pg.nama_lengkap, pr.nama_produk
            FROM ulasan u
            JOIN pengguna pg ON pg.id = u.pengguna_id
            LEFT JOIN produk pr ON pr.id = u.produk_id
            ORDER BY u.dibuat_pada DESC, u.id DESC
        ")->fetchAll();

        $avgRating  = !empty($ulasan) ? round(array_sum(array_column($ulasan, 'rating')) / count($ulasan), 1) : 5.0;
        $produkList = db()->query("SELECT id, nama_produk FROM produk WHERE status='aktif' ORDER BY nama_produk ASC")->fetchAll();
        view('halaman/testimoni', compact('ulasan', 'avgRating', 'produkList'));
    }

    public function tentang(): void {
        if (is_post()) {
            verify_csrf();
            $nama  = trim($_POST['nama'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pesan = trim($_POST['pesan'] ?? '');
            if ($nama && $email && $pesan) {
                flash('success', 'Pesan kamu telah terkirim ke tim Mo-Chi Time! Kami akan membalas maksimal 1x24 jam.');
            } else {
                flash('danger', 'Harap lengkapi nama, email, dan isi pesan.');
            }
            redirect(base_url('index.php?route=tentang'));
        }
        view('halaman/tentang');
    }

    public function promo(): void {
        // Halaman promo lama memakai skema tabel lama; arahkan ke halaman promo terbaru.
        redirect(base_url('index.php?route=promos'));
    }
}
