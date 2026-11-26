<?php $title='Pembayaran'; require __DIR__.'/../partials/header.php'; ?>
<style>
.mock-midtrans { background: #112B3C; color: white; border-radius: 20px; overflow: hidden; max-width: 450px; margin: 0 auto; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
.mock-header { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
.mock-body { padding: 30px 20px; }
.amount { font-family: 'Fredoka One', cursive; font-size: 2.5rem; color: #ffbc0d; margin: 15px 0; }
</style>

<div class="text-center mb-4 mt-3">
    <h3 class="fw-bold text-dark">Selesaikan Pembayaran</h3>
    <p class="text-muted">Simulasi Payment Gateway Terintegrasi</p>
</div>

<div class="mock-midtrans">
    <div class="mock-header">
        <h5 class="mb-0 fw-bold" style="letter-spacing:2px;">MO-CHI TIME PAY</h5>
        <div class="small opacity-50 mt-1">Order ID: <?=e($pesanan['no_pesanan'])?></div>
    </div>
    <div class="mock-body text-center">
        <div class="small text-uppercase fw-bold opacity-75">Total Tagihan</div>
        <div class="amount"><?=rupiah($pesanan['total_bayar'])?></div>
        
        <div class="bg-white p-3 rounded-4 mb-4 mt-4 d-inline-block">
            <!-- Dummy QR Code -->
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=Mo-Chi+Time+<?=e($pesanan['no_pesanan'])?>" alt="QRIS">
        </div>
        <div class="small opacity-75 mb-4">Scan QR code di atas menggunakan aplikasi M-Banking atau E-Wallet (GoPay, OVO, Dana, ShopeePay).</div>
        
        <form method="post" action="<?=base_url('index.php?route=bayar_pesanan&id='.$pesanan['id'])?>">
            <?=csrf_field()?>
            <button type="submit" class="btn w-100 fw-bold p-3 fs-5" style="background:#ffbc0d; color:#112B3C; border-radius:12px;">
                <i class="bi bi-check-circle-fill me-2"></i>Simulasikan Berhasil
            </button>
        </form>
    </div>
</div>

<div class="text-center mt-4">
    <a href="<?=base_url('index.php?route=pesanan_saya')?>" class="text-muted"><i class="bi bi-arrow-left"></i> Bayar Nanti</a>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
