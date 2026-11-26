<?php $title='Promo & Diskon'; require __DIR__.'/../partials/header.php'; ?>
<style>
.promo-hero{background:#112b3c;color:#fff;border-radius:24px;padding:42px 34px}
.promo-card{border:0;border-radius:18px;overflow:hidden;box-shadow:0 5px 22px rgba(17,43,60,.08)}
.promo-image{height:210px;width:100%;object-fit:cover;background:#f4f0e8}
.discount-tag{display:inline-block;background:#ffbc0d;color:#112b3c;font-weight:800;padding:7px 12px;border-radius:999px}
</style>
<section class="promo-hero mb-4">
  <div class="row align-items-center g-4">
    <div class="col-lg-8"><span class="small fw-bold text-warning">PENAWARAN SPESIAL</span>
      <h1 class="display-6 fw-bold mt-2">Promo manis, momen makin istimewa!</h1>
      <p class="mb-0 text-white-50">Temukan promo dan diskon Mo-Chi Time yang sedang berlangsung.</p>
    </div>
    <div class="col-lg-4 text-center"><img src="<?=site_image_src('coklat')?>" alt="Mochi cokelat" class="img-fluid rounded-4" style="max-height:175px;object-fit:cover"></div>
  </div>
</section>
<?php if(!$available): ?>
  <div class="alert alert-warning">Data promo belum dapat dimuat. Pastikan database terhubung dan akun database memiliki izin membuat/mengubah tabel, lalu muat ulang halaman ini.</div>
<?php elseif(empty($rows)): ?>
  <div class="card p-5 text-center"><div class="display-5 mb-2">🎁</div><h5 class="fw-bold">Belum ada promo aktif</h5><p class="text-muted mb-0">Silakan kunjungi kembali halaman ini untuk melihat penawaran terbaru.</p></div>
<?php else: ?>
  <div class="row g-4">
  <?php foreach($rows as $r):
    $discount = $r['jenis_diskon']==='persen' ? rtrim(rtrim(number_format((float)$r['nilai_diskon'],2,'.',''),'0'),'.').'%' : rupiah($r['nilai_diskon']);
    $image = (!empty($r['gambar']) && is_file(__DIR__.'/../../../public/uploads/'.basename($r['gambar'])))
        ? base_url('uploads/'.rawurlencode(basename($r['gambar'])))
        : site_image_src('original');
  ?>
    <div class="col-md-6 col-lg-4"><article class="card promo-card h-100">
      <img class="promo-image" src="<?=e($image)?>" alt="<?=e($r['judul'])?>">
      <div class="card-body p-4 d-flex flex-column">
        <span class="discount-tag align-self-start mb-3">DISKON <?=$discount?></span>
        <h3 class="h5 fw-bold"><?=e($r['judul'])?></h3>
        <p class="text-muted flex-grow-1"><?=e($r['deskripsi'])?></p>
        <div class="small text-muted mb-1"><i class="bi bi-bag-check me-1 text-success"></i><?=(float)$r['min_belanja']>0 ? 'Min. belanja '.rupiah($r['min_belanja']) : 'Tanpa minimum belanja'?><?php if($r['jenis_diskon']==='persen' && (float)($r['maks_diskon']??0)>0): ?> · Maks. potongan <?=rupiah($r['maks_diskon'])?><?php endif; ?></div>
        <small class="text-muted d-block mb-3">Berlaku <?=e(date('d M Y',strtotime($r['mulai_pada'])))?> – <?=e(date('d M Y',strtotime($r['berakhir_pada'])))?></small>
        <?php if(!empty($r['kode_promo'])): ?>
        <div class="p-2 rounded-3 bg-light border d-flex justify-content-between align-items-center mb-3">
          <code class="fw-bold fs-6 text-dark px-2"><?=e($r['kode_promo'])?></code>
          <button type="button" class="btn btn-sm btn-dark rounded-pill px-3" onclick="salinKode('<?=e($r['kode_promo'])?>', this)"><i class="bi bi-clipboard me-1"></i>Salin</button>
        </div>
        <?php endif; ?>
        <?php if(auth() && role() === 'pelanggan'): ?>
          <?php if((int)$r['id'] === $promoDipakai): ?>
            <a class="btn btn-success fw-bold" href="<?=base_url('index.php?route=keranjang')?>"><i class="bi bi-check-circle me-1"></i>Promo Dipakai · Lihat Keranjang</a>
          <?php else: ?>
          <form method="post" action="<?=base_url('index.php?route=keranjang')?>" class="m-0">
            <?=csrf_field()?>
            <input type="hidden" name="action" value="pakai_promo">
            <input type="hidden" name="kembali" value="promos">
            <input type="hidden" name="promo_id" value="<?=(int)$r['id']?>">
            <button type="submit" class="btn btn-yellow w-100">Pakai Promo Ini</button>
          </form>
          <?php endif; ?>
        <?php elseif(!auth()): ?>
          <a class="btn btn-outline-dark" href="<?=base_url('index.php?route=login')?>">Masuk untuk memakai promo</a>
        <?php endif; ?>
      </div>
    </article></div>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
<div class="text-center mt-4"><a class="btn btn-warning fw-bold px-4" href="<?=base_url('index.php?route=catalog')?>">Lihat Katalog</a></div>
<script>
function salinKode(kode, btn) {
  const selesai = () => { const t = btn.innerHTML; btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin'; setTimeout(() => btn.innerHTML = t, 1500); };
  if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(kode).then(selesai); return; }
  const ta = document.createElement('textarea'); ta.value = kode; document.body.appendChild(ta); ta.select();
  try { document.execCommand('copy'); } catch (e) {} document.body.removeChild(ta); selesai();
}
</script>
<?php require __DIR__.'/../partials/footer.php'; ?>
