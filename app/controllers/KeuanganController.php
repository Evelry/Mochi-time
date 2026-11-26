<?php
class KeuanganController {
    public function index(): void {
        require_owner();

        if (is_post()) {
            verify_csrf();
            $action = $_POST['action'] ?? '';

            if ($action === 'tambah_jurnal') {
                $tanggal    = $_POST['tanggal'] ?? date('Y-m-d');
                $akunDebit  = $_POST['akun_debit'] ?? '';
                $akunKredit = $_POST['akun_kredit'] ?? '';
                $nominal    = (float)($_POST['nominal'] ?? 0);
                $referensi  = trim($_POST['referensi_transaksi'] ?? '');
                $keterangan = trim($_POST['keterangan'] ?? '');

                if ($akunDebit === '' || $akunKredit === '' || $akunDebit === $akunKredit || $nominal <= 0 || $keterangan === '') {
                    flash('danger', 'Pastikan akun Debit & Kredit berbeda, nominal > 0, dan keterangan diisi.');
                    redirect(base_url('index.php?route=keuangan'));
                }

                $noJurnal = 'JRN-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
                $refVal   = $referensi !== '' ? $referensi : $noJurnal;

                db()->beginTransaction();
                try {
                    $ins = db()->prepare("
                        INSERT INTO jurnal_keuangan (no_jurnal, tanggal, kode_akun, debit, kredit, keterangan, referensi_transaksi, pengguna_id)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $ins->execute([$noJurnal, $tanggal, $akunDebit, $nominal, 0.00, $keterangan, $refVal, auth()['id']]);
                    $ins->execute([$noJurnal, $tanggal, $akunKredit, 0.00, $nominal, $keterangan, $refVal, auth()['id']]);
                    db()->commit();
                    flash('success', 'Jurnal umum ' . $noJurnal . ' berhasil dibukukan (Balance).');
                } catch (Throwable $e) {
                    db()->rollBack();
                    flash('danger', 'Gagal menyimpan jurnal keuangan.');
                }
                redirect(base_url('index.php?route=keuangan'));
            }

            if ($action === 'tambah_akun') {
                $kode     = trim($_POST['kode_akun'] ?? '');
                $nama     = trim($_POST['nama_akun'] ?? '');
                $kelompok = $_POST['kelompok_akun'] ?? 'Beban_Operasional';
                $posisi   = $_POST['posisi_normal'] ?? 'Debit';
                $saldo    = (float)($_POST['saldo_awal'] ?? 0);

                if ($kode !== '' && $nama !== '') {
                    try {
                        db()->prepare("INSERT INTO akun_rekening (kode_akun, nama_akun, kelompok_akun, posisi_normal, saldo_awal) VALUES (?, ?, ?, ?, ?)")
                            ->execute([$kode, $nama, $kelompok, $posisi, $saldo]);
                        flash('success', 'Akun rekening ' . $kode . ' - ' . $nama . ' berhasil ditambahkan.');
                    } catch (Throwable $e) {
                        flash('danger', 'Kode akun sudah terdaftar.');
                    }
                }
                redirect(base_url('index.php?route=keuangan'));
            }
        }

        $dari   = $_GET['dari'] ?? '';
        $sampai = $_GET['sampai'] ?? '';

        $sqlJurnal = "SELECT j.*, a.nama_akun, a.kelompok_akun, u.nama_lengkap AS nama_admin
                      FROM jurnal_keuangan j
                      JOIN akun_rekening a ON a.kode_akun = j.kode_akun
                      LEFT JOIN pengguna u ON u.id = j.pengguna_id
                      WHERE 1=1";
        $params = [];
        if ($dari !== '') {
            $sqlJurnal .= " AND j.tanggal >= ?";
            $params[] = $dari;
        }
        if ($sampai !== '') {
            $sqlJurnal .= " AND j.tanggal <= ?";
            $params[] = $sampai;
        }
        $sqlJurnal .= " ORDER BY j.tanggal DESC, j.id DESC";

        $stmt = db()->prepare($sqlJurnal);
        $stmt->execute($params);
        $jurnal = $stmt->fetchAll();

        $totalPendapatan  = (float)db()->query("SELECT COALESCE(SUM(j.kredit - j.debit),0) FROM jurnal_keuangan j JOIN akun_rekening a ON a.kode_akun=j.kode_akun WHERE a.kelompok_akun='Pendapatan'")->fetchColumn();
        $totalHPP         = (float)db()->query("SELECT COALESCE(SUM(j.debit - j.kredit),0) FROM jurnal_keuangan j JOIN akun_rekening a ON a.kode_akun=j.kode_akun WHERE a.kelompok_akun='Beban_Pokok'")->fetchColumn();
        $totalBebanOps    = (float)db()->query("SELECT COALESCE(SUM(j.debit - j.kredit),0) FROM jurnal_keuangan j JOIN akun_rekening a ON a.kode_akun=j.kode_akun WHERE a.kelompok_akun='Beban_Operasional'")->fetchColumn();
        $totalPengeluaran = $totalHPP + $totalBebanOps;
        $labaBersih       = $totalPendapatan - $totalPengeluaran;

        $akunList = db()->query("
            SELECT a.*, COALESCE(SUM(j.debit),0) AS total_debit, COALESCE(SUM(j.kredit),0) AS total_kredit
            FROM akun_rekening a
            LEFT JOIN jurnal_keuangan j ON j.kode_akun = a.kode_akun
            GROUP BY a.kode_akun
            ORDER BY a.kode_akun ASC
        ")->fetchAll();

        view('keuangan/index', compact(
            'jurnal', 'akunList', 'totalPendapatan', 'totalHPP', 'totalBebanOps', 'totalPengeluaran', 'labaBersih', 'dari', 'sampai'
        ));
    }
}
