<?php $title='Pesanan'; require __DIR__.'/../partials/header.php'; ?>
<div class="card p-3 mb-4">
    <h5>Daftar Pesanan (Admin)</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Detail Transaksi</th>
                    <th>Status & Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rows as $r): ?>
                <tr>
                    <td>
                        <strong><?=e($r['no_pesanan'])?></strong>
                        <div class="small text-muted"><?=date('d/m/Y H:i',strtotime($r['tanggal_pesanan']))?></div>
                        <div class="mt-1 badge bg-secondary"><?=strtoupper($r['metode_pembayaran'])?></div>
                    </td>
                    <td>
                        <div class="fw-bold"><?=e($r['nama_lengkap'])?></div>
                        <div class="small text-muted"><?=e($r['alamat_pengiriman'])?></div>
                    </td>
                    <td>
                        <div class="fw-bold text-danger-emphasis"><?=rupiah($r['total_bayar'])?></div>
                        <?php if((float)($r['diskon'] ?? 0) > 0): ?><div class="small text-success">Promo<?=!empty($r['nama_promo'])?' '.e($r['nama_promo']):''?>: -<?=rupiah($r['diskon'])?></div><?php endif; ?>
                        <?php if($r['bukti_transfer']): ?>
                            <a class="btn btn-sm btn-outline-primary mt-1" target="_blank" href="<?=base_url('uploads/'.e($r['bukti_transfer']))?>"><i class="bi bi-image"></i> Lihat Bukti</a>
                        <?php else: ?>
                            <div class="small text-muted mt-1">Belum ada bukti</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="post" action="<?=base_url('index.php?route=pesanan')?>">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?=$r['id']?>">
                            
                            <div class="d-flex flex-column gap-2" style="max-width: 200px;">
                                <select name="status_pembayaran" class="form-select form-select-sm <?=$r['status_pembayaran']==='lunas'?'border-success':'border-warning'?>">
                                    <option value="belum_lunas" <?=$r['status_pembayaran']==='belum_lunas'?'selected':''?>>Belum Lunas</option>
                                    <option value="lunas" <?=$r['status_pembayaran']==='lunas'?'selected':''?>>Lunas</option>
                                </select>
                                
                                <select name="status_pesanan" class="form-select form-select-sm">
                                    <?php foreach(['menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan'] as $s): ?>
                                    <option value="<?=$s?>" <?=$r['status_pesanan']===$s?'selected':''?>><?=ucwords(str_replace('_',' ',$s))?></option>
                                    <?php endforeach; ?>
                                </select>
                                
                                <input type="text" class="form-control form-control-sm" name="nomor_resi" placeholder="Nomor Resi" value="<?=e($r['nomor_resi'])?>">
                                
                                <button type="submit" class="btn btn-sm btn-dark w-100">Update Manual</button>
                            </div>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__.'/../partials/footer.php'; ?>
