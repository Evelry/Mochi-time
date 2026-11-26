<?php $title='Testimoni Pelanggan — Mo-Chi Time'; require __DIR__.'/../partials/header.php'; ?>

<div class="row g-4 mb-4 align-items-center">
    <div class="col-lg-8">
        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2 mb-2">💬 Ulasan Terverifikasi</span>
        <h2 class="fw-bold mb-1">Testimoni & Ulasan Pelanggan</h2>
        <p class="text-muted mb-0">Cerita manis dari para pelanggan yang telah menikmati kelembutan Mo-Chi Time.</p>
    </div>
    <div class="col-lg-4">
        <div class="card p-3 text-center" style="background: #FFF3EC;">
            <div class="small text-muted fw-bold text-uppercase">Rating Kepuasan Pelanggan</div>
            <div class="display-6 fw-bold text-dark my-1"><?=$avgRating?> <span class="fs-5 text-muted">/ 5.0</span></div>
            <div class="text-warning fs-5"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <div class="small text-muted mt-1">Berdasarkan <?=count($ulasan)?> ulasan pelanggan</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card p-4 sticky-top" style="top: 120px;">
            <h5 class="fw-bold mb-2">Tulis Pengalamanmu ✍️</h5>
            <p class="small text-muted mb-3">Sudah mencicipi mochi kami? Bagikan ulasanmu untuk membantu pelanggan lain!</p>

            <?php if (auth()): ?>
                <form method="post" action="<?=base_url('index.php?route=testimoni')?>">
                    <?=csrf_field()?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Varian Produk (Opsional)</label>
                        <select name="produk_id" class="form-select">
                            <option value="">-- Semua / Umum --</option>
                            <?php foreach ($produkList as $pr): ?>
                                <option value="<?=$pr['id']?>"><?=e($pr['nama_produk'])?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Rating Bintang</label>
                        <select name="rating" class="form-select">
                            <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Puas)</option>
                            <option value="4">⭐⭐⭐⭐ (4 - Puas)</option>
                            <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                            <option value="2">⭐⭐ (2 - Kurang)</option>
                            <option value="1">⭐ (1 - Kecewa)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Ulasan Kamu</label>
                        <textarea name="komentar" class="form-control" rows="4" placeholder="Ceritakan tekstur mochi, rasa isian, atau kecepatan pengiriman..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-yellow w-100 py-2">Kirim Testimoni</button>
                </form>
            <?php else: ?>
                <div class="alert alert-light border text-center small mb-0">
                    Silakan <a href="<?=base_url('index.php?route=login')?>" class="fw-bold">Masuk ke Akun</a> terlebih dahulu untuk menulis testimoni.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-8">
        <?php if (empty($ulasan)): ?>
            <div class="card p-5 text-center text-muted">Belum ada ulasan pelanggan.</div>
        <?php else: ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($ulasan as $u): ?>
                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:#FFE8F0;color:#E85285;">
                                <?=strtoupper(substr($u['nama_lengkap'], 0, 1))?>
                            </div>
                            <div>
                                <div class="fw-bold"><?=e($u['nama_lengkap'])?></div>
                                <div class="small text-muted"><?=date('d M Y, H:i', strtotime($u['dibuat_pada']))?></div>
                            </div>
                        </div>
                        <div class="text-warning">
                            <?php for ($i=1; $i<=5; $i++): ?>
                                <i class="bi <?=$i <= (int)$u['rating'] ? 'bi-star-fill' : 'bi-star'?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <?php if (!empty($u['nama_produk'])): ?>
                        <div class="mb-2"><span class="badge bg-light text-dark border"><i class="bi bi-bag-check me-1 text-success"></i>Varian: <?=e($u['nama_produk'])?></span></div>
                    <?php endif; ?>
                    <p class="mb-0 text-dark"><?=nl2br(e($u['komentar']))?></p>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
