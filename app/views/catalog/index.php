<?php
$title = 'Katalog Produk';
require __DIR__ . '/../partials/header.php';

?>

<!-- Hero Section -->
<style>
    /* Hero Banner */
    .hero { background-color: #ff9b42; color: white; padding: 60px 20px; text-align: center; border-radius: 0 0 20px 20px; margin-top: -30px; margin-left: -20px; margin-right: -20px; margin-bottom: 40px;}
    .hero h1 { font-family: 'Fredoka One', cursive; font-size: 3rem; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 2px; text-shadow: 2px 2px 0px #112B3C;}
    .hero-btn { background-color: #ffbc0d; color: #112B3C; font-weight: 800; border-radius: 30px; padding: 10px 30px; border: none; text-transform: uppercase; font-size: 1rem;}

    /* Product Cards */
    .p-card { border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: #fff; transition: transform 0.2s;}
    .p-card:hover { transform: translateY(-5px); }
    .p-img-wrapper { position: relative; height: 220px; background: #e9ecef; }
    .p-img { width: 100%; height: 100%; object-fit: cover; }
    .p-badge { position: absolute; bottom: 10px; left: 10px; background: #fff; color: #112B3C; font-weight: 800; font-size: 0.75rem; padding: 5px 10px; border-radius: 20px; text-transform: uppercase; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .p-badge.vegan { color: #4caf50; }
    .p-badge.bestseller { color: #9c27b0; }
    
    .p-body { padding: 20px; display: flex; flex-direction: column; height: 100%; }
    .p-title { font-weight: 600; font-size: 1.2rem; margin-bottom: 10px; flex-grow: 1; }
    .p-title a { color: inherit; text-decoration: none; }
    .p-title a:hover { color: #ff6b9d; }
    .p-rating { font-size: .85rem; color: #f5a623; margin-bottom: 8px; }
    .p-badge.habis { color: #dc3545; }
    /* Filter katalog */
    .filter-bar { background: #fff; border-radius: 16px; padding: 16px; box-shadow: 0 4px 15px rgba(0,0,0,.05); margin-bottom: 24px; }
    .pill-kat { display: inline-block; padding: 6px 16px; border-radius: 30px; border: 2px solid #112B3C; color: #112B3C; font-weight: 700; font-size: .85rem; text-decoration: none; margin: 0 6px 8px 0; }
    .pill-kat:hover { background: #c5ebc3; color: #112B3C; }
    .pill-kat.active { background: #112B3C; color: #fff; }
    .p-price { font-family: 'Fredoka One', cursive; font-size: 1.4rem; color: #112B3C; margin-bottom: 15px; }
</style>

<section class="hero mb-5">
    <!-- GAMBAR HERO: Ganti background url jika ingin menambahkan gambar promosi background -->
    <div class="small fw-bold mb-2" style="letter-spacing: 2px;">PREORDER SEKARANG</div>
    <h1>KOLEKSI<br>MO-CHI</h1>
    <button class="hero-btn mt-3" onclick="document.getElementById('shop-section').scrollIntoView({behavior:'smooth'})">Belanja Sekarang</button>
</section>

<div id="shop-section">
    <h2 class="fw-bold text-uppercase mb-4" style="color: #112B3C;">GIFT BOX MOCHI</h2>

    <?php
    // Bangun URL filter dengan mempertahankan parameter lain (kombinasi kategori + sort + pencarian).
    $filterUrl = function (array $override) use ($kategori, $q, $sort) {
        $params = array_merge(['route' => 'catalog', 'kategori' => $kategori ?: null, 'q' => $q ?: null, 'sort' => $sort !== 'terbaru' ? $sort : null], $override);
        return base_url('index.php?' . http_build_query(array_filter($params, fn($v) => $v !== null && $v !== ''))) . '#shop-section';
    };
    ?>
    <div class="filter-bar">
        <form method="get" action="<?= base_url('index.php') ?>" class="row g-2 mb-3">
            <input type="hidden" name="route" value="catalog">
            <?php if ($kategori): ?><input type="hidden" name="kategori" value="<?= $kategori ?>"><?php endif; ?>
            <div class="col-md-6">
                <input type="search" name="q" class="form-control" placeholder="Cari nama produk..." value="<?= e($q) ?>">
            </div>
            <div class="col-md-4">
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($sortOptions as $val => $label): ?>
                        <option value="<?= $val ?>" <?= $sort === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid"><button class="btn btn-yellow">Cari</button></div>
        </form>
        <div>
            <a class="pill-kat <?= !$kategori ? 'active' : '' ?>" href="<?= $filterUrl(['kategori' => null]) ?>">Semua</a>
            <?php foreach ($kategoriList as $k): ?>
                <a class="pill-kat <?= $kategori === (int)$k['id'] ? 'active' : '' ?>" href="<?= $filterUrl(['kategori' => $k['id']]) ?>"><?= e($k['nama_kategori']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($rows)): ?>
        <div class="card p-5 text-center">
            <h5 class="fw-bold">Produk tidak ditemukan</h5>
            <p class="text-muted small mb-3">Coba ubah kata kunci atau pilih kategori lain.</p>
            <div><a class="btn btn-yellow px-4" href="<?= base_url('index.php?route=catalog') ?>">Reset Filter</a></div>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($rows as $p): ?>
            <?php $src_gambar = product_image_src($p); $urlDetail = base_url('index.php?route=catalog&action=detail&id='.(int)$p['id']); ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="p-card h-100 d-flex flex-column">
                    <div class="p-img-wrapper">
                        <!-- FOTO PRODUK -->
                        <a href="<?= $urlDetail ?>"><img class="p-img" src="<?= e($src_gambar) ?>" alt="<?= e($p['nama_produk']) ?>" loading="lazy"></a>

                        <?php if ((int)$p['stok'] <= 0): ?>
                            <span class="p-badge habis">HABIS</span>
                        <?php elseif ((int)$p['terjual'] >= 3): ?>
                            <span class="p-badge bestseller">TERLARIS</span>
                        <?php endif; ?>
                    </div>
                    <div class="p-body">
                        <div class="p-title"><a href="<?= $urlDetail ?>"><?= e($p['nama_produk']) ?></a></div>
                        <?php if ($p['jml_ulasan'] > 0): ?>
                            <div class="p-rating"><i class="bi bi-star-fill"></i> <?= e($p['rata_rating']) ?> <span class="text-muted">(<?= (int)$p['jml_ulasan'] ?>)</span></div>
                        <?php endif; ?>
                        <div class="p-price">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></div>
                        
                        <div class="mt-auto">
                            <?php if (is_internal()): ?>
                                <a href="<?= $urlDetail ?>" class="btn btn-outline-dark w-100">Lihat Detail</a>
                            <?php elseif (auth()): ?>
                                <!-- User logged in, form to add to cart -->
                                <form method="post" action="<?= base_url('index.php?route=keranjang') ?>" class="add-to-cart-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="tambah">
                                    <input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn-yellow w-100 p-2">Tambah ke Keranjang</button>
                                </form>
                            <?php else: ?>
                                <!-- User NOT logged in, show modal -->
                                <button type="button" class="btn-yellow w-100 p-2" data-bs-toggle="modal" data-bs-target="#loginModal">Tambah ke Keranjang</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 20px; border: none;">
      <div class="modal-header border-0 pb-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center p-4">
        <h3 class="fw-bold mb-3" style="font-family: 'Fredoka One', cursive; color: #112B3C;">Oops!</h3>
        <p class="mb-4">Masuk dulu ya sebelum berbelanja, supaya keranjangmu tersimpan aman!</p>
        <a href="?route=login" class="btn btn-yellow w-100 mb-2 p-3 text-decoration-none d-block">Masuk Sekarang</a>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>