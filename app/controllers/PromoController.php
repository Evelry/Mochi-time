<?php
class PromoController {

    /** Ubah nilai input datetime-local (2026-11-24T08:00) menjadi 'Y-m-d H:i:s', atau null bila tidak valid. */
    private function parseWaktu(?string $v): ?string {
        $v = trim((string)$v);
        if ($v === '') return null;
        $t = strtotime(str_replace('T', ' ', $v));
        return $t === false ? null : date('Y-m-d H:i:s', $t);
    }

    public function index() {
        require_owner();
        $siap = promo_ensure_schema();

        if ($siap && is_post()) {
            verify_csrf();
            $action = $_POST['action'] ?? '';

            if ($action === 'save') {
                $id        = (int)($_POST['id'] ?? 0);
                $judul     = trim($_POST['judul'] ?? '');
                $deskripsi = trim($_POST['deskripsi'] ?? '');
                $kode      = strtoupper(trim($_POST['kode_promo'] ?? ''));
                $jenis     = ($_POST['jenis_diskon'] ?? '') === 'nominal' ? 'nominal' : 'persen';
                $nilai     = (float)($_POST['nilai_diskon'] ?? 0);
                $minBelanja = max(0.0, (float)($_POST['min_belanja'] ?? 0));
                $maksRaw   = trim((string)($_POST['maks_diskon'] ?? ''));
                $maks      = ($jenis === 'persen' && $maksRaw !== '' && (float)$maksRaw > 0) ? (float)$maksRaw : null;
                $mulai     = $this->parseWaktu($_POST['mulai_pada'] ?? '');
                $berakhir  = $this->parseWaktu($_POST['berakhir_pada'] ?? '');
                $status    = ($_POST['status'] ?? '') === 'nonaktif' ? 'nonaktif' : 'aktif';

                $error = null;
                if ($judul === '') $error = 'Judul promo wajib diisi.';
                elseif ($nilai <= 0) $error = 'Nilai diskon harus lebih dari 0.';
                elseif ($jenis === 'persen' && $nilai > 100) $error = 'Diskon persen tidak boleh lebih dari 100%.';
                elseif (!$mulai || !$berakhir) $error = 'Tanggal mulai dan berakhir wajib diisi dengan benar.';
                elseif (strtotime($berakhir) <= strtotime($mulai)) $error = 'Tanggal berakhir harus setelah tanggal mulai.';
                elseif ($kode !== '' && !preg_match('/^[A-Z0-9_-]{3,30}$/', $kode)) $error = 'Kode promo hanya boleh huruf/angka/_/- (3-30 karakter).';

                if ($error) {
                    flash('danger', $error);
                    redirect(base_url('index.php?route=kelola_promo' . ($id ? '&edit='.$id : '')));
                }

                // Gambar (opsional)
                $gambar = $_POST['gambar_lama'] ?? null;
                if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                        $dir = __DIR__ . '/../../public/uploads';
                        if (!is_dir($dir)) @mkdir($dir, 0775, true);
                        $nama = uniqid('promo_') . '.' . $ext;
                        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $dir . '/' . $nama)) $gambar = $nama;
                    } else {
                        flash('danger', 'Format gambar tidak didukung. Gunakan JPG, PNG, atau WEBP.');
                        redirect(base_url('index.php?route=kelola_promo' . ($id ? '&edit='.$id : '')));
                    }
                }

                try {
                    $args = [$kode === '' ? null : $kode, $judul, $deskripsi, $jenis, $nilai, $minBelanja, $maks, $gambar ?: null, $mulai, $berakhir, $status];
                    if ($id) {
                        $args[] = $id;
                        db()->prepare("UPDATE promo SET kode_promo=?,judul=?,deskripsi=?,jenis_diskon=?,nilai_diskon=?,min_belanja=?,maks_diskon=?,gambar=?,mulai_pada=?,berakhir_pada=?,status=? WHERE id=?")->execute($args);
                    } else {
                        db()->prepare("INSERT INTO promo (kode_promo,judul,deskripsi,jenis_diskon,nilai_diskon,min_belanja,maks_diskon,gambar,mulai_pada,berakhir_pada,status) VALUES (?,?,?,?,?,?,?,?,?,?,?)")->execute($args);
                    }
                    flash('success', 'Promo "' . e($judul) . '" berhasil disimpan.');
                } catch (PDOException $e) {
                    if ($e->getCode() === '23000') {
                        flash('danger', 'Kode promo "' . e($kode) . '" sudah dipakai promo lain.');
                        redirect(base_url('index.php?route=kelola_promo' . ($id ? '&edit='.$id : '')));
                    }
                    flash('danger', 'Gagal menyimpan promo: ' . e($e->getMessage()));
                }
                redirect(base_url('index.php?route=kelola_promo'));
            }

            if ($action === 'toggle') {
                db()->prepare("UPDATE promo SET status = IF(status='aktif','nonaktif','aktif') WHERE id=?")->execute([(int)($_POST['id'] ?? 0)]);
                flash('success', 'Status promo diperbarui.');
                redirect(base_url('index.php?route=kelola_promo'));
            }

            if ($action === 'delete') {
                db()->prepare("DELETE FROM promo WHERE id=?")->execute([(int)($_POST['id'] ?? 0)]);
                flash('success', 'Promo dihapus. Pesanan lama yang memakai promo ini tidak terpengaruh.');
                redirect(base_url('index.php?route=kelola_promo'));
            }
        }

        $edit = null;
        $rows = [];
        if ($siap) {
            if (isset($_GET['edit'])) {
                $s = db()->prepare("SELECT * FROM promo WHERE id=?");
                $s->execute([(int)$_GET['edit']]);
                $edit = $s->fetch() ?: null;
            }
            $rows = db()->query("SELECT p.*,
                    (p.status='aktif' AND p.mulai_pada <= NOW() AND p.berakhir_pada >= NOW()) AS sedang_berlaku,
                    (p.mulai_pada > NOW()) AS terjadwal,
                    (p.berakhir_pada < NOW()) AS kedaluwarsa,
                    (SELECT COUNT(*) FROM pesanan o WHERE o.promo_id = p.id) AS dipakai
                FROM promo p ORDER BY p.id DESC")->fetchAll();
        }
        view('promo/index', compact('siap', 'rows', 'edit'));
    }
}
