<?php $title='Kartu & Mutasi Stok — Admin ERP'; require __DIR__.'/../partials/header.php'; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h2 class="fw-bold mb-1">Manajemen Inventaris & Kartu Mutasi Stok 📦</h2>
        <p class="text-muted small mb-0">Pantau audit trail stok masuk (restock/retur), stok keluar penjualan, dan lakukan penyesuaian opname.</p>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-success-subtle text-success fs-6 px-3 py-2 rounded-pill">Total Masuk: +<?=$totalMasuk?> box</span>
        <span class="badge bg-danger-subtle text-danger fs-6 px-3 py-2 rounded-pill">Total Keluar: -<?=$totalKeluar?> box</span>
    </div>
</div>

<div class="row g-4">
    <!-- Form Input Mutasi Stok Masuk / Opname -->
    <div class="col-lg-4">
        <div class="card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-plus-circle-fill text-success me-2"></i>Catat Mutasi Stok</h5>
            <form method="post" action="<?=base_url('index.php?route=stok')?>">
                <?=csrf_field()?>
                <input type="hidden" name="action" value="tambah_mutasi">

                <div class="mb-3">
                    <label class="form-label small fw-bold">Pilih Produk Mochi</label>
                    <select name="produk_id" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php foreach ($produkList as $p): ?>
                            <option value="<?=$p['id']?>"><?=e($p['kode_produk'])?> — <?=e($p['nama_produk'])?> (Stok: <?=$p['stok']?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Jenis Mutasi</label>
                    <select name="jenis_mutasi" class="form-select" required>
                        <option value="masuk_restock">Stok Masuk (Produksi / Restock)</option>
                        <option value="retur_masuk">Retur Masuk Pelanggan</option>
                        <option value="penyesuaian_opname">Penyesuaian Stok Opname (+/-)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Jumlah (Box)</label>
                    <input type="number" name="jumlah" class="form-control" required placeholder="Contoh: 20 (atau -2 untuk opname)">
                    <div class="form-text small">Untuk restock/retur otomatis menambah stok. Untuk opname bisa diisi angka negatif.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nomor Referensi / Batch</label>
                    <input type="text" name="nomor_referensi" class="form-control" placeholder="Contoh: PO-PROD-005">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Produksi pagi batch #2"></textarea>
                </div>

                <button type="submit" class="btn btn-yellow w-100 py-2">Simpan Mutasi Stok</button>
            </form>
        </div>
    </div>

    <!-- Tabel Riwayat Kartu Stok -->
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                <h5 class="fw-bold mb-0">Riwayat Kartu Stok Masuk & Keluar</h5>

                <form method="get" action="<?=base_url('index.php')?>" class="d-flex gap-2">
                    <input type="hidden" name="route" value="stok">
                    <select name="produk_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="0">Semua Produk</option>
                        <?php foreach ($produkList as $p): ?>
                            <option value="<?=$p['id']?>" <?=$filterProduk===(int)$p['id']?'selected':''?>><?=e($p['nama_produk'])?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="jenis" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Jenis</option>
                        <option value="masuk_restock" <?=$filterJenis==='masuk_restock'?'selected':''?>>Masuk Restock</option>
                        <option value="keluar_penjualan" <?=$filterJenis==='keluar_penjualan'?'selected':''?>>Keluar Penjualan</option>
                        <option value="penyesuaian_opname" <?=$filterJenis==='penyesuaian_opname'?'selected':''?>>Opname</option>
                        <option value="retur_masuk" <?=$filterJenis==='retur_masuk'?'selected':''?>>Retur Masuk</option>
                    </select>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Jenis</th>
                            <th class="text-center">Mutasi</th>
                            <th class="text-center">Saldo Stok</th>
                            <th>Referensi & Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($mutasi)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data mutasi stok.</td></tr>
                        <?php else: ?>
                            <?php foreach ($mutasi as $m):
                                $isMasuk = (int)$m['jumlah'] > 0;
                                $badgeMap = [
                                    'masuk_restock'      => 'bg-success-subtle text-success',
                                    'keluar_penjualan'   => 'bg-danger-subtle text-danger',
                                    'penyesuaian_opname' => 'bg-warning-subtle text-warning-emphasis',
                                    'retur_masuk'        => 'bg-info-subtle text-info-emphasis',
                                ];
                                $bClass = $badgeMap[$m['jenis_mutasi']] ?? 'bg-secondary-subtle text-secondary';
                            ?>
                            <tr>
                                <td class="small text-muted"><?=date('d/m/Y H:i', strtotime($m['tanggal']))?></td>
                                <td>
                                    <div class="fw-bold"><?=e($m['nama_produk'])?></div>
                                    <div class="small text-muted"><?=e($m['kode_produk'])?></div>
                                </td>
                                <td><span class="badge <?=$bClass?> rounded-pill"><?=strtoupper(str_replace('_',' ',e($m['jenis_mutasi'])))?></span></td>
                                <td class="text-center fw-bold <?=$isMasuk?'text-success':'text-danger'?>">
                                    <?=$isMasuk ? '+'.$m['jumlah'] : $m['jumlah']?>
                                </td>
                                <td class="text-center">
                                    <span class="small text-muted"><?=$m['stok_sebelum']?> &rarr;</span>
                                    <strong class="fs-6"><?=$m['stok_sesudah']?></strong>
                                </td>
                                <td>
                                    <code><?=e($m['nomor_referensi'])?></code>
                                    <div class="small text-muted"><?=e($m['keterangan'])?></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
