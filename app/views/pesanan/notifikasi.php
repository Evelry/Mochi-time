<?php $title='Notifikasi Pesanan'; require __DIR__.'/../partials/header.php'; ?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0"><i class="bi bi-bell-fill text-warning me-2"></i>Pusat Notifikasi</h5>
    </div>

    <?php if(empty($notifs)): ?>
        <div class="text-center text-muted p-5">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
            Belum ada notifikasi pesanan masuk.
        </div>
    <?php else: ?>
        <div class="list-group list-group-flush">
            <?php foreach($notifs as $n): ?>
            <a href="<?=base_url('index.php?route=pesanan')?>" class="list-group-item list-group-item-action py-3 px-0 border-bottom">
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <?php if($n['status_pesanan'] === 'menunggu_pembayaran'): ?>
                                <span class="badge bg-danger rounded-pill">Baru</span>
                            <?php elseif($n['status_pesanan'] === 'selesai'): ?>
                                <span class="badge bg-success rounded-pill">Selesai</span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill"><?=strtoupper($n['status_pesanan'])?></span>
                            <?php endif; ?>
                            <small class="text-muted"><?=date('d M Y, H:i', strtotime($n['tanggal_pesanan']))?></small>
                        </div>
                        <h6 class="mb-1 fw-bold">Pesanan #<?=e($n['no_pesanan'])?> dari <?=e($n['nama_lengkap'])?></h6>
                        <p class="mb-0 text-muted small">
                            Metode: <strong><?=strtoupper($n['metode_pembayaran'])?></strong> | 
                            Total: <strong><?=rupiah($n['total_bayar'])?></strong>
                        </p>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
