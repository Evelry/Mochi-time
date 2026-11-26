<?php $title='Lacak Pesanan'; require __DIR__.'/../partials/header.php'; ?>
<style>
.timeline-steps { display: flex; justify-content: space-between; position: relative; margin-bottom: 40px; }
.timeline-steps::before { content: ''; position: absolute; top: 15px; left: 0; right: 0; height: 3px; background: #e9ecef; z-index: 1; }
.step { position: relative; z-index: 2; text-align: center; width: 20%; }
.step-icon { width: 35px; height: 35px; border-radius: 50%; background: #e9ecef; color: #adb5bd; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; margin-bottom: 8px; border: 3px solid #fff; }
.step.active .step-icon { background: #ffbc0d; color: #fff; }
.step.active ~ .step .step-icon { background: #e9ecef; color: #adb5bd; }
.step.active::after { content: ''; position: absolute; top: 15px; left: -50%; right: 50%; height: 3px; background: #ffbc0d; z-index: -1; }
.step:first-child::after { display: none; }
</style>

<div class="mb-4">
    <a href="<?=base_url('index.php?route=pesanan_saya')?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card p-4 shadow-sm mb-4">
    <h4 class="fw-bold mb-4">Status Pesanan #<?=e($pesanan['no_pesanan'])?></h4>
    
    <?php 
        $st = $pesanan['status_pesanan'];
        $s1 = 'active'; // dibuat
        $s2 = ($pesanan['status_pembayaran']=='lunas') ? 'active' : ''; 
        $s3 = in_array($st, ['diproses','dikirim','selesai']) ? 'active' : '';
        $s4 = in_array($st, ['dikirim','selesai']) ? 'active' : '';
        $s5 = ($st=='selesai') ? 'active' : '';
    ?>
    
    <div class="timeline-steps mt-3">
        <div class="step <?=$s1?>"><div class="step-icon"><i class="bi bi-cart"></i></div><div class="small fw-bold">Dibuat</div></div>
        <div class="step <?=$s2?>"><div class="step-icon"><i class="bi bi-wallet2"></i></div><div class="small fw-bold">Dibayar</div></div>
        <div class="step <?=$s3?>"><div class="step-icon"><i class="bi bi-box-seam"></i></div><div class="small fw-bold">Diproses</div></div>
        <div class="step <?=$s4?>"><div class="step-icon"><i class="bi bi-truck"></i></div><div class="small fw-bold">Dikirim</div></div>
        <div class="step <?=$s5?>"><div class="step-icon"><i class="bi bi-check2-all"></i></div><div class="small fw-bold">Selesai</div></div>
    </div>
</div>

<?php if(in_array($pesanan['status_pesanan'], ['dikirim','selesai'])): ?>
<div class="card p-4 shadow-sm mb-4 border-info">
    <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Informasi Pengiriman (Live Tracking Mock)</h5>
    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
        <img src="https://ui-avatars.com/api/?name=Kurir+Jono&background=random" class="rounded-circle" width="60">
        <div class="flex-grow-1">
            <h6 class="fw-bold mb-1">Kurir Jono sedang menuju lokasimu!</h6>
            <div class="text-muted small"><i class="bi bi-bicycle me-1"></i> B 1234 MCH (<?=e($pesanan['kurir'])?>)</div>
            <div class="text-muted small mt-1">Resi: <strong><?=e($pesanan['nomor_resi']?:'Otomatis Dibuat')?></strong></div>
        </div>
        <div>
            <a href="https://wa.me/6280000000000" target="_blank" class="btn btn-success rounded-circle p-3"><i class="bi bi-whatsapp fs-5"></i></a>
        </div>
    </div>
    <div class="mt-3 small text-muted text-center">
        <i class="bi bi-info-circle me-1"></i> Estimasi tiba dalam 15 - 30 menit. Mohon bersiap di lokasi.
    </div>
</div>
<?php endif; ?>

<div class="card p-4 shadow-sm">
    <h5 class="fw-bold mb-3">Detail Produk</h5>
    <?php foreach($detail as $d): ?>
    <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
        <img src="<?=e(product_image_src($d))?>" width="60" height="60" class="rounded-3 object-fit-cover">
        <div>
            <div class="fw-bold"><?=e($d['nama_produk'])?></div>
            <div class="text-muted small"><?=$d['kuantitas']?> x <?=rupiah($d['harga_satuan'])?></div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if((float)($pesanan['diskon'] ?? 0) > 0): ?>
    <div class="d-flex justify-content-between text-success mb-1">
        <span>Diskon<?=!empty($pesanan['nama_promo'])?' ('.e($pesanan['nama_promo']).')':''?></span>
        <span>- <?=rupiah($pesanan['diskon'])?></span>
    </div>
    <?php endif; ?>
    <div class="d-flex justify-content-between fw-bold fs-5 mt-2">
        <span>Total Bayar</span>
        <span style="color: #ffbc0d;"><?=rupiah($pesanan['total_bayar'])?></span>
    </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
