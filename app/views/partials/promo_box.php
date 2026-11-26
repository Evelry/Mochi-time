<?php
/**
 * Kotak "Punya Promo?" untuk halaman keranjang dan checkout.
 * Variabel yang dibutuhkan: $promoReady, $promoInfo, $promoList, $subtotal, $kembali ('keranjang'|'checkout').
 * Penting: partial ini harus dirender DI LUAR tag <form> lain (form tidak boleh bersarang).
 */
if (empty($promoReady)) return;
$terpasang = $promoInfo['promo'] ?? null;
$aksiUrl   = base_url('index.php?route=keranjang');
?>
<div class="card p-4 mb-4 promo-box">
  <h5 class="fw-bold mb-3"><i class="bi bi-ticket-perforated me-2"></i>Punya Promo?</h5>

  <?php if(!empty($promoInfo['pesan'])): ?>
    <div class="alert alert-warning py-2 small"><?=e($promoInfo['pesan'])?></div>
  <?php endif; ?>

  <?php if($terpasang): ?>
    <div class="alert alert-success d-flex justify-content-between align-items-center gap-3 mb-3">
      <div>
        <div class="fw-bold"><i class="bi bi-check-circle-fill me-1"></i><?=e($terpasang['judul'])?></div>
        <div class="small">
          <?php if(!empty($terpasang['kode_promo'])): ?>Kode <code><?=e($terpasang['kode_promo'])?></code> · <?php endif; ?>
          Hemat <strong><?=rupiah($promoInfo['diskon'])?></strong>
        </div>
      </div>
      <form method="post" action="<?=$aksiUrl?>" class="m-0">
        <?=csrf_field()?>
        <input type="hidden" name="action" value="lepas_promo">
        <input type="hidden" name="kembali" value="<?=e($kembali)?>">
        <button type="submit" class="btn btn-sm btn-outline-danger">Lepas</button>
      </form>
    </div>
  <?php else: ?>
    <form method="post" action="<?=$aksiUrl?>" class="d-flex gap-2 mb-3">
      <?=csrf_field()?>
      <input type="hidden" name="action" value="pakai_promo">
      <input type="hidden" name="kembali" value="<?=e($kembali)?>">
      <input type="text" name="kode" class="form-control text-uppercase" placeholder="Masukkan kode promo" maxlength="30" required>
      <button type="submit" class="btn btn-dark px-4">Pakai</button>
    </form>
  <?php endif; ?>

  <?php if(!empty($promoList)): ?>
    <div class="small text-muted fw-bold mb-2">PROMO TERSEDIA</div>
    <?php foreach($promoList as $pr):
        $min = (float)$pr['min_belanja'];
        $memenuhi = $subtotal >= $min;
        $dipakai  = $terpasang && (int)$terpasang['id'] === (int)$pr['id'];
    ?>
    <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-center gap-3 <?=$dipakai?'border-success bg-success-subtle':''?>">
      <div>
        <div class="fw-bold"><?=e($pr['judul'])?>
          <span class="badge text-bg-warning ms-1"><?=e(promo_label_diskon($pr))?></span>
        </div>
        <div class="small text-muted">
          <?=$min>0 ? 'Min. belanja '.rupiah($min) : 'Tanpa minimum belanja'?>
          <?php if(($pr['jenis_diskon']??'')==='persen' && (float)($pr['maks_diskon']??0)>0): ?> · Maks. potongan <?=rupiah($pr['maks_diskon'])?><?php endif; ?>
          <?php if(!empty($pr['kode_promo'])): ?> · Kode <code><?=e($pr['kode_promo'])?></code><?php endif; ?>
        </div>
      </div>
      <?php if($dipakai): ?>
        <span class="badge text-bg-success">Dipakai</span>
      <?php else: ?>
      <form method="post" action="<?=$aksiUrl?>" class="m-0">
        <?=csrf_field()?>
        <input type="hidden" name="action" value="pakai_promo">
        <input type="hidden" name="kembali" value="<?=e($kembali)?>">
        <input type="hidden" name="promo_id" value="<?=(int)$pr['id']?>">
        <button type="submit" class="btn btn-sm <?=$memenuhi?'btn-yellow':'btn-outline-secondary'?>" <?=$memenuhi?'':'disabled'?>>
          <?=$memenuhi ? 'Pakai' : 'Kurang '.rupiah($min-$subtotal)?>
        </button>
      </form>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  <?php elseif(!$terpasang): ?>
    <div class="small text-muted">Belum ada promo aktif saat ini.</div>
  <?php endif; ?>
</div>
