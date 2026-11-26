<?php $title='Keranjang'; require __DIR__.'/../partials/header.php'; ?>
<style>
    .cart-title { font-family: 'Fredoka One', cursive; font-size: 2.5rem; text-transform: uppercase; margin-bottom: 30px; letter-spacing: 1px; color: #112B3C;}
    .cart-item { border: none; border-bottom: 1px solid #eee; padding: 20px 0; display: flex; gap: 20px; align-items: center;}
    .cart-img { width: 120px; height: 120px; object-fit: cover; border-radius: 12px; background: #f8f8f8;}
    .cart-details { flex-grow: 1; }
    .cart-item-title { font-size: 1.1rem; font-weight: 400; color: #112B3C; margin-bottom: 15px;}
    .cart-qty-ctrl { display: inline-flex; align-items: center; border: 1px solid #ddd; padding: 5px 10px; border-radius: 5px; gap: 15px;}
    .cart-qty-ctrl a { text-decoration: none; color: #112B3C; font-weight: bold; }
    .qty-btn { background: none; border: 0; padding: 0 4px; color: #112B3C; font-size: 1.1rem; line-height: 1; cursor: pointer; }
    .qty-btn:disabled { color: #bbb; cursor: not-allowed; }
    .remove-link { font-size: 0.9rem; color: #112B3C; text-decoration: underline; margin-top: 10px; display: inline-block;}
    .cart-price { font-size: 1.2rem; font-weight: 400; }

    .subtotal-row { display: flex; justify-content: space-between; font-size: 1.3rem; margin: 30px 0 20px; }
    .checkout-btn { background-color: #112B3C; color: white; font-weight: 600; font-size: 1.1rem; border-radius: 8px; padding: 15px; width: 100%; border: none; margin-bottom: 15px;}
    .continue-btn { background-color: white; color: #112B3C; font-weight: 600; font-size: 1.1rem; border-radius: 8px; padding: 15px; width: 100%; border: 1px solid #ddd; margin-bottom: 20px;}
    .delivery-info { color: #112B3C; font-size: 0.95rem; line-height: 1.5; text-align: center; margin: 40px 0; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background:#fff;}
    .empty-cart { text-align: center; padding: 60px 20px; }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h1 class="cart-title">KERANJANG</h1>

        <?php if(empty($items)): ?>
        <div class="empty-cart bg-white rounded-4 shadow-sm">
            <!-- GAMBAR KOSONG: Ganti icon atau image jika perlu -->
            <img src="<?=e(placeholder_image_src())?>" width="120" class="rounded-circle" style="margin-bottom:20px;" alt="Keranjang kosong">
            <h4 class="fw-bold mb-3">Keranjangmu masih kosong nih!</h4>
            <p class="text-muted mb-4">Yuk isi dengan mochi favoritmu.</p>
            <a href="<?=base_url('index.php?route=home')?>" class="checkout-btn text-decoration-none d-inline-block" style="width: auto; padding: 10px 30px;">Belanja Sekarang</a>
        </div>
        <?php else: ?>
        
        <div class="cart-items bg-white p-4 rounded-4 shadow-sm">
            <?php foreach($items as $key => $it): ?>
            <div class="cart-item">
                <img src="<?=e(product_image_src($it))?>" class="cart-img" alt="<?=e($it['nama_produk'])?>">
                <div class="cart-details">
                    <div class="cart-item-title">"<?=e($it['nama_produk'])?>" mochi gift box</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="cart-qty-ctrl">
                                <form method="post" action="<?=base_url('index.php?route=keranjang')?>" class="m-0">
                                    <?=csrf_field()?>
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="key" value="<?=e($key)?>">
                                    <input type="hidden" name="qty" value="<?=max(1,(int)$it['qty']-1)?>">
                                    <button type="submit" class="qty-btn" aria-label="Kurangi" <?=$it['qty']<=1?'disabled':''?>><i class="bi bi-dash"></i></button>
                                </form>
                                <span><?=$it['qty']?></span>
                                <form method="post" action="<?=base_url('index.php?route=keranjang')?>" class="m-0">
                                    <?=csrf_field()?>
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="key" value="<?=e($key)?>">
                                    <input type="hidden" name="qty" value="<?=(int)$it['qty']+1?>">
                                    <button type="submit" class="qty-btn" aria-label="Tambah" <?=$it['qty']>=(int)($it['stok_tersedia'] ?? 999)?'disabled':''?>><i class="bi bi-plus"></i></button>
                                </form>
                            </div>
                            <br>
                            <form method="post" class="d-inline" action="<?=base_url('index.php?route=keranjang')?>">
                                <?=csrf_field()?>
                                <input type="hidden" name="action" value="hapus">
                                <input type="hidden" name="key" value="<?=e($key)?>">
                                <button type="submit" class="btn btn-link p-0 remove-link">Hapus</button>
                            </form>
                        </div>
                        <div class="cart-price fw-bold text-success">Rp <?=number_format($it['harga']*$it['qty'],0,',','.')?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="delivery-info shadow-sm mt-4">
            <h5 class="fw-bold mb-3">Pilih Tanggal Pengiriman</h5>
            <p>Mo-chi Time melakukan pengiriman eksklusif menggunakan Ekspedisi Kilat (Next-Day Delivery). Pesanan akan tiba pada tanggal yang dipilih 95% tepat waktu, namun untuk event sensitif seperti Ulang Tahun, kami menyarankan pengiriman dilakukan satu hari sebelumnya untuk mencegah keterlambatan tak terduga.</p>
            <div class="text-center mt-3 text-muted">
                <!-- GAMBAR KALENDER: Bisa diganti dengan gambar kalender mockup -->
                <i class="bi bi-calendar-check fs-1"></i><br>
                <small><i>(Pilihan tanggal pengiriman tersedia pada saat Checkout)</i></small>
            </div>
        </div>

        <div class="mt-4">
            <?php require __DIR__.'/../partials/promo_box.php'; ?>
        </div>

        <div class="bg-white p-4 rounded-4 shadow-sm mt-4">
            <div class="subtotal-row mt-0 <?=$diskon>0?'mb-2':''?>">
                <span>Subtotal</span>
                <span class="<?=$diskon>0?'':'fw-bold'?>">Rp <?=number_format($subtotal,0,',','.')?></span>
            </div>
            <?php if($diskon>0): ?>
            <div class="subtotal-row mt-0 text-success" style="font-size:1.1rem">
                <span>Diskon promo</span>
                <span>- Rp <?=number_format($diskon,0,',','.')?></span>
            </div>
            <div class="subtotal-row mt-0">
                <span>Total</span>
                <span class="fw-bold">Rp <?=number_format($subtotal-$diskon,0,',','.')?></span>
            </div>
            <?php endif; ?>

            <a href="<?=base_url('index.php?route=checkout')?>" class="btn checkout-btn d-block text-decoration-none text-center">Lanjut ke Checkout</a>
            
            <div class="d-flex gap-2 mb-3">
                <button class="btn w-100" style="background:#5a31f4; color:white; font-weight:bold; border-radius:8px;">ShopeePay</button>
                <button class="btn w-100" style="background:#00a5cf; color:white; font-weight:bold; border-radius:8px;">DANA</button>
                <button class="btn w-100" style="background:#000; color:white; font-weight:bold; border-radius:8px;">G Pay</button>
            </div>

            <a href="<?=base_url('index.php?route=home')?>" class="btn continue-btn d-block text-center text-decoration-none">Lanjut Belanja</a>
            <p class="text-center text-muted small mt-4 mb-0">Pajak sudah termasuk. Ongkos kirim dan kode diskon akan dihitung di halaman checkout.</p>
        </div>
        
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
