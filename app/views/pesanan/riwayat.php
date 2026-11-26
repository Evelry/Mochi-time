<?php $title='Pesanan Saya'; require __DIR__.'/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Pesanan Saya</h3>
</div>

<?php if(empty($rows)): ?>
    <div class="text-center text-muted p-5 bg-white rounded-4 shadow-sm">
        <i class="bi bi-bag-x fs-1 d-block mb-3"></i>
        Belum ada riwayat pesanan.
        <div class="mt-3"><a href="<?=base_url('index.php?route=home')?>" class="btn btn-yellow">Mulai Belanja</a></div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach($rows as $r): ?>
        <div class="col-12">
            <div class="card p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="text-muted small"><i class="bi bi-calendar-event me-1"></i><?=date('d M Y, H:i', strtotime($r['tanggal_pesanan']))?></span>
                        <div class="fw-bold mt-1 fs-5">#<?=e($r['no_pesanan'])?></div>
                    </div>
                    <?php 
                        $bg = 'bg-secondary';
                        if($r['status_pesanan']=='menunggu_pembayaran') $bg = 'bg-danger';
                        if($r['status_pesanan']=='diproses') $bg = 'bg-warning text-dark';
                        if($r['status_pesanan']=='dikirim') $bg = 'bg-info text-dark';
                        if($r['status_pesanan']=='selesai') $bg = 'bg-success';
                    ?>
                    <span class="badge <?=$bg?> fs-6 rounded-pill px-3 py-2"><?=strtoupper(str_replace('_',' ',$r['status_pesanan']))?></span>
                </div>
                
                <hr class="text-muted">
                
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Belanja</div>
                        <div class="fw-bold fs-5" style="color: var(--pink);"><?=rupiah($r['total_bayar'])?></div>
                    </div>
                    <div class="d-flex gap-2">
                        <?php if($r['status_pesanan'] == 'menunggu_pembayaran'): ?>
                            <a href="<?=base_url('index.php?route=bayar_pesanan&id='.$r['id'])?>" class="btn btn-dark fw-bold">Bayar Sekarang</a>
                        <?php else: ?>
                            <a href="<?=base_url('index.php?route=lacak&id='.$r['id'])?>" class="btn btn-outline-dark fw-bold">Lacak Status</a>
                        <?php endif; ?>
                        
                        <?php if($r['status_pesanan'] == 'selesai'): ?>
                            <button class="btn btn-warning fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#ratingModal">Beri Ulasan</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Rating Modal -->
<div class="modal fade" id="ratingModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 20px; border: none;">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold">Nilai Pesanan Ini</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="post" action="<?=base_url('index.php?route=rating')?>">
      <?=csrf_field()?>
      <div class="modal-body text-center p-4">
        <h1 class="text-warning mb-3" style="cursor: pointer;">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-half"></i>
        </h1>
        <input type="hidden" name="rating" value="5">
        <textarea class="form-control mb-3" rows="3" placeholder="Ceritakan pengalamanmu menikmati mochi kami..." required></textarea>
        <button type="submit" class="btn btn-yellow w-100 fw-bold">Kirim Ulasan</button>
      </div>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
