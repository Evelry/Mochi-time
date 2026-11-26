<?php $title='Laporan Keuangan & Jurnal — Admin ERP'; require __DIR__.'/../partials/header.php'; ?>

<div class="mb-4">
    <h2 class="fw-bold mb-1">Laporan Keuangan & Jurnal Umum Double-Entry 💰</h2>
    <p class="text-muted small mb-0">Rekapitulasi pendapatan penjualan, HPP, beban operasional, jurnal transaksi, serta Bagan Akun (Chart of Accounts).</p>
</div>

<!-- Ringkasan Laba Rugi -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100 border-start border-success border-4">
            <div class="small text-muted fw-bold text-uppercase">Total Pendapatan</div>
            <h4 class="fw-bold text-success mt-1 mb-0"><?=rupiah($totalPendapatan)?></h4>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100 border-start border-warning border-4">
            <div class="small text-muted fw-bold text-uppercase">Beban Pokok (HPP)</div>
            <h4 class="fw-bold text-dark mt-1 mb-0"><?=rupiah($totalHPP)?></h4>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100 border-start border-danger border-4">
            <div class="small text-muted fw-bold text-uppercase">Beban Operasional</div>
            <h4 class="fw-bold text-danger mt-1 mb-0"><?=rupiah($totalBebanOps)?></h4>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3 h-100 border-start border-primary border-4">
            <div class="small text-muted fw-bold text-uppercase">Laba / Rugi Bersih</div>
            <h4 class="fw-bold <?=$labaBersih>=0?'text-primary':'text-danger'?> mt-1 mb-0"><?=rupiah($labaBersih)?></h4>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Form Input Jurnal Umum -->
    <div class="col-lg-4">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-journal-plus text-primary me-2"></i>Input Jurnal Transaksi</h5>
            <form method="post" action="<?=base_url('index.php?route=keuangan')?>">
                <?=csrf_field()?>
                <input type="hidden" name="action" value="tambah_jurnal">

                <div class="mb-3">
                    <label class="form-label small fw-bold">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" class="form-control" value="<?=date('Y-m-d')?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Akun Debit (+)</label>
                    <select name="akun_debit" class="form-select" required>
                        <option value="">-- Pilih Akun Debit --</option>
                        <?php foreach ($akunList as $ak): ?>
                            <option value="<?=e($ak['kode_akun'])?>"><?=e($ak['kode_akun'])?> - <?=e($ak['nama_akun'])?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Akun Kredit (-)</label>
                    <select name="akun_kredit" class="form-select" required>
                        <option value="">-- Pilih Akun Kredit --</option>
                        <?php foreach ($akunList as $ak): ?>
                            <option value="<?=e($ak['kode_akun'])?>"><?=e($ak['kode_akun'])?> - <?=e($ak['nama_akun'])?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nominal (Rp)</label>
                    <input type="number" name="nominal" class="form-control" min="1" step="100" required placeholder="Contoh: 250000">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">No. Referensi / Bukti</label>
                    <input type="text" name="referensi_transaksi" class="form-control" placeholder="Contoh: BBN-OPR-002">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Uraian Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" required placeholder="Contoh: Pembelian kemasan box & stiker mochi"></textarea>
                </div>

                <button type="submit" class="btn btn-yellow w-100 py-2">Bukukan Jurnal</button>
            </form>
        </div>

        <!-- Tambah Akun Rekening (COA) -->
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-bank2 me-2"></i>Tambah Akun Rekening (COA)</h6>
            <form method="post" action="<?=base_url('index.php?route=keuangan')?>">
                <?=csrf_field()?>
                <input type="hidden" name="action" value="tambah_akun">
                <div class="row g-2 mb-2">
                    <div class="col-4"><input type="text" name="kode_akun" class="form-control form-control-sm" placeholder="Kode (604)" required></div>
                    <div class="col-8"><input type="text" name="nama_akun" class="form-control form-control-sm" placeholder="Nama Akun" required></div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-7">
                        <select name="kelompok_akun" class="form-select form-select-sm">
                            <option value="Aset">Aset</option>
                            <option value="Kewajiban">Kewajiban</option>
                            <option value="Ekuitas">Ekuitas</option>
                            <option value="Pendapatan">Pendapatan</option>
                            <option value="Beban_Pokok">Beban Pokok</option>
                            <option value="Beban_Operasional" selected>Beban Operasional</option>
                        </select>
                    </div>
                    <div class="col-5">
                        <select name="posisi_normal" class="form-select form-select-sm">
                            <option value="Debit">Debit</option>
                            <option value="Kredit">Kredit</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <input type="number" name="saldo_awal" class="form-control form-control-sm" placeholder="Saldo Awal (0)" value="0">
                </div>
                <button type="submit" class="btn btn-sm btn-dark w-100">Simpan Akun</button>
            </form>
        </div>
    </div>

    <!-- Tab Jurnal Umum & Bagan Akun Rekening -->
    <div class="col-lg-8">
        <div class="card p-4">
            <ul class="nav nav-pills mb-3" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active fw-bold" data-bs-toggle="pill" data-bs-target="#tab-jurnal" type="button">Buku Jurnal Umum (<?=count($jurnal)?>)</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#tab-coa" type="button">Bagan Akun & Saldo (<?=count($akunList)?>)</button>
                </li>
            </ul>

            <div class="tab-content">
                <!-- Tab Jurnal -->
                <div class="tab-pane fade show active" id="tab-jurnal">
                    <form method="get" action="<?=base_url('index.php')?>" class="row g-2 mb-3">
                        <input type="hidden" name="route" value="keuangan">
                        <div class="col-auto"><input type="date" name="dari" class="form-control form-control-sm" value="<?=e($dari)?>"></div>
                        <div class="col-auto"><input type="date" name="sampai" class="form-control form-control-sm" value="<?=e($sampai)?>"></div>
                        <div class="col-auto"><button type="submit" class="btn btn-sm btn-dark">Filter Tanggal</button></div>
                        <?php if ($dari || $sampai): ?>
                            <div class="col-auto"><a href="<?=base_url('index.php?route=keuangan')?>" class="btn btn-sm btn-light">Reset</a></div>
                        <?php endif; ?>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal & No. Jurnal</th>
                                    <th>Akun Rekening</th>
                                    <th>Keterangan</th>
                                    <th class="text-end">Debit</th>
                                    <th class="text-end">Kredit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sumDebit = 0;
                                $sumKredit = 0;
                                foreach ($jurnal as $j):
                                    $sumDebit += (float)$j['debit'];
                                    $sumKredit += (float)$j['kredit'];
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold small"><?=date('d/m/Y', strtotime($j['tanggal']))?></div>
                                        <code class="small"><?=e($j['no_jurnal'])?></code>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border"><?=e($j['kode_akun'])?></span>
                                        <span class="fw-semibold small"><?=e($j['nama_akun'])?></span>
                                    </td>
                                    <td class="small">
                                        <?=e($j['keterangan'])?>
                                        <?php if ($j['referensi_transaksi']): ?>
                                            <div class="text-muted" style="font-size:0.75rem;">Ref: <?=e($j['referensi_transaksi'])?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end text-success fw-semibold"><?=$j['debit'] > 0 ? rupiah($j['debit']) : '-'?></td>
                                    <td class="text-end text-danger fw-semibold"><?=$j['kredit'] > 0 ? rupiah($j['kredit']) : '-'?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="3" class="text-end">TOTAL MUTASI JURNAL</td>
                                    <td class="text-end text-success"><?=rupiah($sumDebit)?></td>
                                    <td class="text-end text-danger"><?=rupiah($sumKredit)?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Tab Bagan Akun (COA) -->
                <div class="tab-pane fade" id="tab-coa">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Akun</th>
                                    <th>Kelompok</th>
                                    <th class="text-end">Saldo Awal</th>
                                    <th class="text-end">Saldo Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($akunList as $a):
                                    $saldoAkhir = ($a['posisi_normal'] === 'Debit')
                                        ? ((float)$a['saldo_awal'] + (float)$a['total_debit'] - (float)$a['total_kredit'])
                                        : ((float)$a['saldo_awal'] + (float)$a['total_kredit'] - (float)$a['total_debit']);
                                ?>
                                <tr>
                                    <td><code><?=e($a['kode_akun'])?></code></td>
                                    <td class="fw-semibold"><?=e($a['nama_akun'])?></td>
                                    <td><span class="badge bg-light text-dark border"><?=str_replace('_',' ',e($a['kelompok_akun']))?></span></td>
                                    <td class="text-end small"><?=rupiah($a['saldo_awal'])?></td>
                                    <td class="text-end fw-bold"><?=rupiah($saldoAkhir)?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
