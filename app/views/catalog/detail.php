<?php
$title = $p['nama_produk'].' — Mo-Chi Time';
require __DIR__.'/../partials/header.php';

$src      = product_image_src($p);
$stok     = (int)$p['stok'];
$urlLogin = base_url('index.php?route=login');
$urlSelf  = base_url('index.php?route=catalog&action=detail&id='.(int)$p['id']);
$isPelanggan = role() === 'pelanggan';
?>
<style>
    .d-img { width: 100%; aspect-ratio: 1 / 1; object-fit: cover; border-radius: 20px; background: #e9ecef; }
    .d-price { font-family: 'Fredoka One', cursive; font-size: 2rem; }
    .star { color: #f5a623; }
    .info-box { background: #fff; border-radius: 14px; padding: 16px 18px; box-shadow: 0 4px 15px rgba(0,0,0,.05); }
</style>

<nav class="small mb-3">
    <a href="<?= base_url('index.php?route=catalog') ?>" class="text-decoration-none text-muted">Katalog</a>
    <span class="text-muted"> / </span>
    <a href="<?= base_url('index.php?route=catalog&kategori='.(int)$p['kategori_id']) ?>" class="text-decoration-none text-muted"><?= e($p['nama_kategori']) ?></a>
</nav>

<?php if (is_internal()): ?>
    <div class="alert alert-info d-flex justify-content-between align-items-center">
        <span><i class="bi bi-eye me-1"></i> Mode pratinjau (<?= e(role_label()) ?>)<?= $p['status'] !== 'aktif' ? ' — produk ini NONAKTIF, tidak tampil di katalog.' : '' ?></span>
        <a class="btn btn-sm btn-dark" href="<?= base_url('index.php?route=produk&edit='.(int)$p['id']) ?>">Kelola Produk</a>
    </div>
<?php endif; ?>

<div class="row g-5">
    <div class="col-md-5">
        <img class="d-img" src="<?= e($src) ?>" alt="<?= e($p['nama_produk']) ?>">
    </div>

    <div class="col-md-7">
        <span class="badge text-bg-light mb-2"><?= e($p['nama_kategori']) ?></span>
        <h1 class="fw-bold h2"><?= e($p['nama_produk']) ?></h1>

        <div class="mb-2">
            <?php if ($jumlah > 0): ?>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="bi <?= $i <= round($rata) ? 'bi-star-fill' : 'bi-star' ?> star"></i>
                <?php endfor; ?>
                <strong class="ms-1"><?= e($rata) ?></strong>
                <span class="text-muted small">(<?= $jumlah ?> ulasan)</span>
            <?php else: ?>
                <span class="text-muted small">Belum ada ulasan</span>
            <?php endif; ?>
        </div>

        <div class="d-price mb-2"><?= rupiah((float)$p['harga_jual']) ?></div>
        <div class="mb-3">
            <?php if ($stok <= 0): ?>
                <span class="badge text-bg-danger">Stok habis</span>
            <?php elseif ($stok <= (int)$p['stok_minimum']): ?>
                <span class="badge text-bg-warning">Stok terbatas (<?= $stok ?> box)</span>
            <?php else: ?>
                <span class="badge text-bg-success">Tersedia (<?= $stok ?> box)</span>
            <?php endif; ?>
        </div>

        <?php if (!is_internal() && $stok > 0): ?>
            <?php if (!auth()): ?>
                <!-- Guest: arahkan ke login -->
                <a href="<?= $urlLogin ?>" class="btn btn-yellow px-4 py-2">Tambah ke Keranjang</a>
                <a href="<?= $urlLogin ?>" class="btn btn-outline-danger px-3 py-2"><i class="bi bi-heart"></i> Wishlist</a>
                <div class="small text-muted mt-2">Masuk dulu untuk berbelanja atau menyimpan wishlist.</div>
            <?php elseif ($isPelanggan): ?>
                <form method="post" action="<?= base_url('index.php?route=keranjang') ?>" class="row g-2 align-items-end mb-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="tambah">
                    <input type="hidden" name="produk_id" value="<?= (int)$p['id'] ?>">
                    <div class="col-5">
                        <label class="form-label small fw-bold">Varian</label>
                        <select name="varian" class="form-select">
                            <?php foreach ($varian as $v): ?><option><?= e($v) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-3">
                        <label class="form-label small fw-bold">Jumlah</label>
                        <input type="number" name="qty" class="form-control" value="1" min="1" max="<?= $stok ?>">
                    </div>
                    <div class="col-4 d-grid"><button class="btn btn-yellow py-2">Tambah ke Keranjang</button></div>
                </form>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($isPelanggan || !auth()): ?>
            <?php if ($isPelanggan): ?>
                <form method="post" action="<?= base_url('index.php?route=wishlist_toggle') ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="produk_id" value="<?= (int)$p['id'] ?>">
                    <input type="hidden" name="redirect" value="<?= e($urlSelf) ?>">
                    <button class="btn btn-outline-danger btn-sm mt-1">
                        <i class="bi <?= $inWishlist ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                        <?= $inWishlist ? 'Hapus dari Wishlist' : 'Simpan ke Wishlist' ?>
                    </button>
                </form>
            <?php endif; ?>
        <?php endif; ?>

        <hr class="my-4">

        <h5 class="fw-bold">Deskripsi</h5>
        <p><?= nl2br(e($p['deskripsi'] ?: 'Deskripsi produk belum tersedia.')) ?></p>

        <div class="row g-3 mt-1">
            <div class="col-md-6">
                <div class="info-box h-100">
                    <div class="fw-bold mb-1"><i class="bi bi-clock-history me-1"></i> Daya Tahan</div>
                    <div class="small"><?= e($p['daya_tahan'] ?: 'Informasi daya tahan belum tersedia.') ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-box h-100">
                    <div class="fw-bold mb-1"><i class="bi bi-box2-heart me-1"></i> Penyimpanan & Penyajian</div>
                    <div class="small"><?= nl2br(e($p['saran_penyajian'] ?: 'Simpan di tempat sejuk dan tertutup rapat.')) ?></div>
                </div>
            </div>
        </div>
        <div class="small text-muted mt-3">Berat: <?= (int)$p['berat_gram'] ?> g &middot; Varian: <?= e($p['varian_isi']) ?></div>
    </div>
</div>

<hr class="my-5">

<div class="row g-4">
    <div class="col-lg-8">
        <h4 class="fw-bold mb-3">Ulasan Pembeli</h4>
        <?php if (empty($ulasan)): ?>
            <p class="text-muted">Belum ada ulasan untuk produk ini.</p>
        <?php endif; ?>
        <?php foreach ($ulasan as $u): ?>
            <div class="info-box mb-3">
                <div class="d-flex justify-content-between">
                    <strong><?= e($u['nama_lengkap']) ?></strong>
                    <span class="small text-muted"><?= e(date('d M Y', strtotime($u['dibuat_pada']))) ?></span>
                </div>
                <div>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="bi <?= $i <= (int)$u['rating'] ? 'bi-star-fill' : 'bi-star' ?> star small"></i>
                    <?php endfor; ?>
                </div>
                <div class="mt-1"><?= nl2br(e($u['komentar'])) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($isPelanggan): ?>
    <div class="col-lg-4">
        <div class="info-box">
            <h6 class="fw-bold">Tulis Ulasan</h6>
            <form method="post" action="<?= base_url('index.php?route=testimoni') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="produk_id" value="<?= (int)$p['id'] ?>">
                <select name="rating" class="form-select mb-2">
                    <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> bintang</option><?php endfor; ?>
                </select>
                <textarea name="komentar" class="form-control mb-2" rows="3" required placeholder="Bagaimana rasa dan teksturnya?"></textarea>
                <button class="btn btn-yellow w-100">Kirim Ulasan</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
