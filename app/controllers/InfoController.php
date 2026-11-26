<?php
class InfoController {
    public function testimonials() {
        try {
            $rows = db()->query("SELECT nama_pelanggan, isi_ulasan, rating, dibuat_pada
                FROM ulasan_pelanggan WHERE status='aktif'
                ORDER BY dibuat_pada DESC")->fetchAll();
            $available = true;
        } catch (PDOException $e) {
            $rows = [];
            $available = false;
        }
        view('public/testimonials', compact('rows', 'available'));
    }

    public function promos() {
        $rows = [];
        $available = promo_ensure_schema();
        if ($available) {
            try {
                $rows = db()->query("SELECT id, kode_promo, judul, deskripsi, jenis_diskon, nilai_diskon, min_belanja, maks_diskon, gambar, mulai_pada, berakhir_pada
                    FROM promo
                    WHERE status='aktif' AND mulai_pada <= NOW() AND berakhir_pada >= NOW()
                    ORDER BY mulai_pada DESC, id DESC")->fetchAll();
            } catch (PDOException $e) {
                $rows = [];
                $available = false;
            }
        }
        $promoDipakai = (int)($_SESSION['promo_id'] ?? 0);
        view('public/promos', compact('rows', 'available', 'promoDipakai'));
    }
}
