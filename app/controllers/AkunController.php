<?php
class AkunController {
    public function index(): void {
        require_login();
        $u = auth();

        if (is_post()) {
            verify_csrf();
            $action = $_POST['action'] ?? '';

            if ($action === 'update_profil') {
                $nama   = trim($_POST['nama_lengkap'] ?? '');
                $email  = trim($_POST['email'] ?? '');
                $noTelp = trim($_POST['no_telp'] ?? '');
                $alamat = trim($_POST['alamat'] ?? '');

                if ($nama === '' || $email === '') {
                    flash('danger', 'Nama lengkap dan email wajib diisi.');
                } else {
                    $cek = db()->prepare("SELECT id FROM pengguna WHERE email = ? AND id != ?");
                    $cek->execute([$email, $u['id']]);
                    if ($cek->fetch()) {
                        flash('danger', 'Email sudah digunakan oleh akun lain.');
                    } else {
                        db()->prepare("UPDATE pengguna SET nama_lengkap = ?, email = ?, no_telp = ?, alamat = ? WHERE id = ?")
                            ->execute([$nama, $email, $noTelp, $alamat, $u['id']]);
                        $s = db()->prepare("SELECT * FROM pengguna WHERE id = ?");
                        $s->execute([$u['id']]);
                        $_SESSION['user'] = $s->fetch();
                        flash('success', 'Profil akun berhasil diperbarui.');
                    }
                }
                redirect(base_url('index.php?route=pengaturan_akun'));
            }

            if ($action === 'ubah_password') {
                $passLama = $_POST['password_lama'] ?? '';
                $passBaru = $_POST['password_baru'] ?? '';
                $passKonf = $_POST['password_konfirmasi'] ?? '';

                $s = db()->prepare("SELECT kata_sandi FROM pengguna WHERE id = ?");
                $s->execute([$u['id']]);
                $hashLama = (string)$s->fetchColumn();

                if (!password_verify($passLama, $hashLama)) {
                    flash('danger', 'Kata sandi saat ini tidak sesuai.');
                } elseif (strlen($passBaru) < 6) {
                    flash('danger', 'Kata sandi baru minimal 6 karakter.');
                } elseif ($passBaru !== $passKonf) {
                    flash('danger', 'Konfirmasi kata sandi baru tidak cocok.');
                } else {
                    db()->prepare("UPDATE pengguna SET kata_sandi = ? WHERE id = ?")
                        ->execute([password_hash($passBaru, PASSWORD_BCRYPT), $u['id']]);
                    flash('success', 'Kata sandi berhasil diubah.');
                }
                redirect(base_url('index.php?route=pengaturan_akun'));
            }
        }

        $s = db()->prepare("SELECT * FROM pengguna WHERE id = ?");
        $s->execute([$u['id']]);
        $user = $s->fetch();
        view('akun/index', compact('user'));
    }
}
