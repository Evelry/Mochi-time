<?php $title='Testimoni Pelanggan'; require __DIR__.'/../partials/header.php'; ?>
<style>
.testimonial-hero{background:linear-gradient(120deg,#c5ebc3,#fff1c7);border-radius:24px;padding:42px 34px}
.testimonial-card{height:100%;border:0;border-radius:18px;box-shadow:0 5px 22px rgba(17,43,60,.07)}
.star-rating{color:#f4b400;letter-spacing:2px}
</style>
<section class="testimonial-hero mb-4">
  <div class="row align-items-center g-4">
    <div class="col-lg-8">
      <span class="badge text-bg-light mb-3">CERITA DARI PELANGGAN</span>
      <h1 class="fw-bold display-6">Manisnya cerita bersama Mo-Chi Time</h1>
      <p class="mb-0">Pendapat pelanggan membantu kami menjaga kualitas dan menghadirkan mochi yang selalu berkesan.</p>
    </div>
    <div class="col-lg-4 text-center">
      <img src="<?=site_image_src('matcha')?>" alt="Mochi matcha" class="img-fluid rounded-4" style="max-height:190px;object-fit:cover">
    </div>
  </div>
</section>
<h2 class="h4 fw-bold mb-3">Testimoni pelanggan</h2>
<?php if(!$available): ?>
  <div class="alert alert-warning">Data testimoni belum tersedia. Jalankan pembaruan database pada <code>database/database.sql</code> untuk mengaktifkan halaman ini.</div>
<?php elseif(empty($rows)): ?>
  <div class="card p-5 text-center"><div class="display-5 mb-2">💬</div><h5 class="fw-bold">Belum ada testimoni</h5><p class="text-muted mb-0">Testimoni pelanggan akan ditampilkan di halaman ini setelah tersedia.</p></div>
<?php else: ?>
  <div class="row g-3">
  <?php foreach($rows as $r): ?>
    <div class="col-md-6 col-lg-4"><article class="card testimonial-card p-4">
      <div class="star-rating mb-2"><?=str_repeat('★', max(0,min(5,(int)$r['rating'])))?><?=str_repeat('☆', 5-max(0,min(5,(int)$r['rating'])))?></div>
      <p class="mb-4">“<?=e($r['isi_ulasan'])?>”</p>
      <div class="mt-auto fw-bold"><?=e($r['nama_pelanggan'])?></div>
      <small class="text-muted"><?=e(date('d M Y', strtotime($r['dibuat_pada'])))?></small>
    </article></div>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
<section class="mt-5">
  <h2 class="h5 fw-bold mb-3">Dibuat dengan bahan pilihan</h2>
  <div class="row g-3">
    <div class="col-6 col-md-3"><img class="img-fluid rounded-4 w-100" style="height:150px;object-fit:cover" src="<?=site_image_src('original')?>" alt="Mochi original"></div>
    <div class="col-6 col-md-3"><img class="img-fluid rounded-4 w-100" style="height:150px;object-fit:cover" src="<?=site_image_src('coklat')?>" alt="Mochi cokelat"></div>
    <div class="col-6 col-md-3"><img class="img-fluid rounded-4 w-100" style="height:150px;object-fit:cover" src="<?=site_image_src('strawberry')?>" alt="Mochi stroberi"></div>
    <div class="col-6 col-md-3"><img class="img-fluid rounded-4 w-100" style="height:150px;object-fit:cover" src="<?=site_image_src('matcha')?>" alt="Mochi matcha"></div>
  </div>
</section>
<?php require __DIR__.'/../partials/footer.php'; ?>
