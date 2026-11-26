<?php $title='Promo & Diskon — Mo-Chi Time'; require __DIR__.'/../partials/header.php'; ?>

<div class="card p-4 p-md-5 mb-4 text-center" style="background: linear-gradient(135deg, #FF6B9D 0%, #FF9B71 100%); color: #fff;">
    <span class="badge bg-white text-danger rounded-pill px-3 py-2 mx-auto mb-2">🎉 Penawaran Spesial</span>
    <h2 class="fw-bold mb-2">Promo & Voucher Diskon Mo-Chi Time</h2>
    <p class="mb-0 opacity-90 mx-auto" style="max-width: 600px;">Salin kode voucher di bawah ini dan gunakan saat proses Checkout untuk menikmati potongan harga spesial!</p>
</div>

<div class="row g-4 mb-5">
    <?php foreach ($promos as $pr): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 p-4 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2 fw-bold">
                    <?=$pr['tipe_diskon']==='persen' ? 'DISKON '.(int)$pr['nilai_diskon'].'%' : 'POTONGAN '.rupiah($pr['nilai_diskon'])?>
                </span>
                <small class="text-muted">s/d <?=date('d M Y', strtotime($pr['berlaku_hingga']))?></small>
            </div>
            <h5 class="fw-bold mb-2"><?=e($pr['judul'])?></h5>
            <p class="small text-muted flex-grow-1"><?=e($pr['deskripsi'])?></p>
            <div class="small text-muted mb-3"><i class="bi bi-bag-check me-1 text-success"></i> Min. belanja: <strong><?=rupiah($pr['min_belanja'])?></strong></div>
            <div class="p-2 rounded-3 bg-light border d-flex justify-content-between align-items-center mb-3">
                <code class="fw-bold fs-6 text-dark px-2"><?=e($pr['kode_promo'])?></code>
                <button type="button" class="btn btn-sm btn-dark rounded-pill px-3" onclick="copyVoucher('<?=e($pr['kode_promo'])?>')"><i class="bi bi-clipboard me-1"></i> Salin</button>
            </div>
            <a href="<?=base_url('index.php?route=checkout&promo='.urlencode($pr['kode_promo']))?>" class="btn btn-yellow w-100">Gunakan di Checkout &rarr;</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card p-4 border-start border-success border-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h5 class="fw-bold mb-1">🚚 Promo Otomatis Gratis Ongkir!</h5>
            <p class="small text-muted mb-0">Belanja minimal <strong>Rp 150.000</strong> dalam satu transaksi dan dapatkan Gratis Ongkos Kirim otomatis tanpa perlu kode voucher.</p>
        </div>
        <a href="<?=base_url('index.php?route=catalog')?>" class="btn btn-dark rounded-pill px-4 flex-shrink-0">Belanja Sekarang</a>
    </div>
</div>

<script>
function copyVoucher(kode) {
    navigator.clipboard.writeText(kode).then(() => {
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Kode ' + kode + ' disalin!', showConfirmButton: false, timer: 2200 });
    });
}
</script>

<?php require __DIR__.'/../partials/footer.php'; ?>
