<?php
class PesananController {
    public function index() {
        require_internal();
        if(is_post()){
            verify_csrf();
            if(($_POST['action']??'')==='update'){
                db()->prepare("UPDATE pesanan SET status_pesanan=?,status_pembayaran=?,nomor_resi=? WHERE id=?")->execute([$_POST['status_pesanan'],$_POST['status_pembayaran'],trim($_POST['nomor_resi']??''),(int)$_POST['id']]);
                flash('success','Status pesanan diperbarui.'); redirect(base_url('index.php?route=pesanan'));
            }
        }
        $rows=db()->query("SELECT p.*,u.nama_lengkap, (SELECT COUNT(*) FROM detail_pesanan d WHERE d.pesanan_id=p.id) item_count FROM pesanan p JOIN pengguna u ON u.id=p.pengguna_id ORDER BY p.tanggal_pesanan DESC")->fetchAll();
        view('pesanan/index',compact('rows'));
    }

    public function notifikasi() {
        require_internal();
        
        // Mark all as read when opening notification page
        try {
            db()->query("UPDATE pesanan SET is_read_admin = 1 WHERE is_read_admin = 0");
        } catch (PDOException $e) {
            // Abaikan jika kolom is_read_admin belum ada
        }
        
        // Get latest notifications (recent orders)
        $notifs = db()->query("
            SELECT p.*, u.nama_lengkap 
            FROM pesanan p 
            JOIN pengguna u ON u.id = p.pengguna_id 
            ORDER BY p.tanggal_pesanan DESC 
            LIMIT 20
        ")->fetchAll();
        
        view('pesanan/notifikasi', compact('notifs'));
    }

    // ==== CUSTOMER AREA ====
    
    public function riwayat_pelanggan() {
        require_login();
        $u = auth();
        $rows = db()->query("SELECT * FROM pesanan WHERE pengguna_id = ".$u['id']." ORDER BY tanggal_pesanan DESC")->fetchAll();
        view('pesanan/riwayat', compact('rows'));
    }

    public function lacak() {
        require_login();
        $id = (int)($_GET['id']??0);
        $u = auth();
        $pesanan = db()->query("SELECT * FROM pesanan WHERE id = $id AND pengguna_id = ".$u['id'])->fetch();
        if(!$pesanan) {
            flash('danger','Pesanan tidak ditemukan.');
            redirect(base_url('index.php?route=pesanan_saya'));
        }
        $detail = db()->query("SELECT d.*, p.nama_produk, p.gambar, p.kode_produk, p.slug FROM detail_pesanan d JOIN produk p ON p.id=d.produk_id WHERE d.pesanan_id = $id")->fetchAll();
        view('pesanan/lacak', compact('pesanan','detail'));
    }

    public function bayar_mock() {
        require_login();
        $id = (int)($_GET['id']??0);
        $u = auth();
        $pesanan = db()->query("SELECT * FROM pesanan WHERE id = $id AND pengguna_id = ".$u['id'])->fetch();
        if(!$pesanan) {
            flash('danger','Pesanan tidak ditemukan.');
            redirect(base_url('index.php?route=pesanan_saya'));
        }
        
        if (is_post()) {
            verify_csrf();
            // Simulate payment success
            db()->prepare("UPDATE pesanan SET status_pembayaran='lunas', status_pesanan='diproses' WHERE id=?")->execute([$id]);
            flash('success', 'Pembayaran berhasil dikonfirmasi secara otomatis! Pesanan segera diproses.');
            redirect(base_url('index.php?route=lacak&id='.$id));
        }
        view('pesanan/bayar', compact('pesanan'));
    }

    public function rating_mock() {
        require_login();
        if (is_post()) {
            verify_csrf();
            // Just a mock, we redirect back with success message. In reality, we'd insert into `ulasan` table.
            flash('success', 'Terima kasih atas ulasan bintang '.$_POST['rating'].'-nya! Sangat membantu kami.');
            redirect(base_url('index.php?route=pesanan_saya'));
        }
    }
}
