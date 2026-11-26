<?php
/**
 * Manajemen pengguna & peran — HANYA owner.
 * Peran yang bisa dipilih: owner, staff, pelanggan ('kasir' disiapkan di database untuk tahap berikutnya).
 */
class PenggunaController {
    private const PERAN = ['owner', 'staff', 'pelanggan'];

    public function index() {
        require_owner();

        if (is_post()) {
            verify_csrf();
            $action = $_POST['action'] ?? '';

            if ($action === 'save') {
                $id   = (int)($_POST['id'] ?? 0);
                $pass = $_POST['kata_sandi'] ?? '';
                $peran = $_POST['peran'] ?? '';
                if (!in_array($peran, self::PERAN, true)) {
                    flash('danger', 'Peran tidak valid.');
                    redirect(base_url('index.php?route=pengguna'));
                }
                $status = (int)($_POST['status_aktif'] ?? 1);
                // Owner yang sedang login tidak boleh menurunkan peran / menonaktifkan dirinya sendiri.
                if ($id === (int)auth()['id']) {
                    $peran  = 'owner';
                    $status = 1;
                }

                $data = [
                    trim($_POST['nama_lengkap'] ?? ''),
                    trim($_POST['email'] ?? ''),
                    $_POST['no_telp'] ?? '',
                    $_POST['alamat'] ?? '',
                    $peran,
                    $status,
                ];
                if ($id) {
                    $sql = "UPDATE pengguna SET nama_lengkap=?, email=?, no_telp=?, alamat=?, peran=?, status_aktif=?"
                         . ($pass ? ", kata_sandi=?" : "") . " WHERE id=?";
                    if ($pass) $data[] = password_hash($pass, PASSWORD_BCRYPT);
                    $data[] = $id;
                } else {
                    $sql = "INSERT INTO pengguna(nama_lengkap, email, no_telp, alamat, peran, status_aktif, kata_sandi) VALUES(?,?,?,?,?,?,?)";
                    $data[] = password_hash($pass ?: 'password123', PASSWORD_BCRYPT);
                }
                db()->prepare($sql)->execute($data);
                flash('success', 'Pengguna berhasil disimpan.');
                redirect(base_url('index.php?route=pengguna'));
            }

            if ($action === 'delete') {
                if ((int)$_POST['id'] === (int)auth()['id']) {
                    flash('danger', 'Akun yang sedang login tidak dapat dihapus.');
                } else {
                    db()->prepare("DELETE FROM pengguna WHERE id=?")->execute([(int)$_POST['id']]);
                    flash('success', 'Pengguna dihapus.');
                }
                redirect(base_url('index.php?route=pengguna'));
            }
        }

        $edit = null;
        if (isset($_GET['edit'])) {
            $s = db()->prepare("SELECT * FROM pengguna WHERE id=?");
            $s->execute([(int)$_GET['edit']]);
            $edit = $s->fetch();
        }
        $rows = db()->query("SELECT * FROM pengguna ORDER BY id DESC")->fetchAll();
        $peranList = self::PERAN;
        view('pengguna/index', compact('rows', 'edit', 'peranList'));
    }
}
