<?php $title='Checkout'; require __DIR__.'/../partials/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h3 class="fw-bold mb-1">Checkout</h3><div class="text-muted">Lengkapi data pengiriman dan pilih metode pembayaran.</div></div>
  <a class="btn btn-dark" href="<?=base_url('index.php?route=keranjang')?>"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="row"><div class="col-lg-7">
<?php require __DIR__.'/../partials/promo_box.php'; ?>
</div></div>

<form method="post" action="<?=base_url('index.php?route=checkout')?>">
<?php echo csrf_field(); ?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="card p-4 mb-4">
      <h5 class="fw-bold mb-3">Alamat Pengiriman</h5>
      <div class="mb-3"><label class="form-label">Nama Penerima</label><input class="form-control" name="nama_penerima" required value="<?=e($u['nama_lengkap'])?>"></div>
      <div class="mb-3"><label class="form-label">No. Telepon</label><input class="form-control" name="no_telp_penerima" required value="<?=e($u['no_telp'])?>"></div>
      <div class="mb-3"><label class="form-label">Alamat Lengkap</label><textarea class="form-control" name="alamat_pengiriman" rows="3" required><?=e($u['alamat'])?></textarea></div>
      <div class="mb-3">
        <label class="form-label">Kurir</label>
        <select class="form-select" name="kurir">
          <?php foreach(['JNE Regular','J&T Express','SiCepat BEST','AnterAja'] as $k): ?>
          <option value="<?=$k?>"><?=$k?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-1"><label class="form-label">Catatan (opsional)</label><textarea class="form-control" name="catatan" rows="2" placeholder="Contoh: titip di pos satpam"></textarea></div>
    </div>

    <div class="card p-4">
      <h5 class="fw-bold mb-3">Metode Pembayaran</h5>
      
      <!-- Transfer Bank -->
      <div class="form-check border rounded-3 p-3 mb-2" onclick="document.getElementById('mtb').checked=true; toggleBank(true);">
        <input class="form-check-input ms-0 me-2" type="radio" name="metode_pembayaran" id="mtb" value="transfer_bank" checked onchange="toggleBank(true)">
        <label class="form-check-label w-100" style="cursor:pointer;" for="mtb">
          <strong>Transfer Bank</strong>
          <div class="small text-muted">Transfer ke rekening toko.</div>
        </label>
        <!-- Bank Options (Shows when Transfer Bank is selected) -->
        <div id="bank_options" class="mt-3">
           <label class="form-label small fw-bold">Pilih Bank Tujuan:</label>
           <select class="form-select form-select-sm" name="bank_tujuan">
             <option value="BCA">BCA - 1234567890 a/n Toko Mochi</option>
             <option value="Mandiri">Mandiri - 0987654321 a/n Toko Mochi</option>
             <option value="BRI">BRI - 1122334455 a/n Toko Mochi</option>
             <option value="BNI">BNI - 5544332211 a/n Toko Mochi</option>
           </select>
        </div>
      </div>

      <!-- COD -->
      <div class="form-check border rounded-3 p-3" onclick="document.getElementById('mcod').checked=true; toggleBank(false);">
        <input class="form-check-input ms-0 me-2" type="radio" name="metode_pembayaran" id="mcod" value="cod" onchange="toggleBank(false)">
        <label class="form-check-label w-100" style="cursor:pointer;" for="mcod">
          <strong>COD (Bayar di Tempat)</strong>
          <div class="small text-muted">Bayar tunai saat pesanan diterima kurir.</div>
        </label>
        <!-- COD Info (Shows when COD is selected) -->
        <div id="cod_info" class="mt-2 text-warning small d-none">
          <i class="bi bi-info-circle"></i> Pastikan Anda menyiapkan uang pas saat kurir tiba.
        </div>
      </div>

    </div>
  </div>

  <div class="col-lg-5">
    <div class="card p-4">
      <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
      <?php foreach($items as $it): ?>
      <div class="d-flex justify-content-between small mb-2">
        <span><?=e($it['nama_produk'])?> (<?=e($it['varian'])?>) x<?=$it['qty']?></span>
        <strong><?=rupiah($it['harga']*$it['qty'])?></strong>
      </div>
      <?php endforeach; ?>
      <hr>
      <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span><?=rupiah($subtotal)?></span></div>
      <?php if(($diskon ?? 0) > 0): ?>
      <div class="d-flex justify-content-between mb-2 text-success"><span>Diskon<?=!empty($promoInfo['promo']['kode_promo'])?' ('.e($promoInfo['promo']['kode_promo']).')':''?></span><span>- <?=rupiah($diskon)?></span></div>
      <?php endif; ?>
      <div class="d-flex justify-content-between mb-2"><span class="text-muted">Ongkos Kirim</span><span><?=$ongkir==0?'Gratis':rupiah($ongkir)?></span></div>
      <hr>
      <div class="d-flex justify-content-between mb-4 fs-5"><strong>Total</strong><strong class="text-danger-emphasis"><?=rupiah($total)?></strong></div>
      <button type="submit" class="btn btn-yellow w-100 btn-lg">Buat Pesanan</button>
    </div>
  </div>
</div>
</form>

<script>
function toggleBank(isTransfer) {
    const bankOptions = document.getElementById('bank_options');
    const codInfo = document.getElementById('cod_info');
    
    if (isTransfer) {
        bankOptions.classList.remove('d-none');
        codInfo.classList.add('d-none');
    } else {
        bankOptions.classList.add('d-none');
        codInfo.classList.remove('d-none');
    }
}
</script>

<?php require __DIR__.'/../partials/footer.php'; ?>
