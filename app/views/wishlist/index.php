<?php $title='Wishlist Favorit — Mo-Chi Time'; require __DIR__.'/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Wishlist Favorit Saya ❤️</h2>
        <p class="text-muted small mb-0">Simpan varian mochi incaranmu agar mudah dipesan kapan saja.</p>
    </div>
    <a href="<?=base_url('index.php?route=catalog')?>" class="btn btn-outline-dark rounded-pill px-4">+ Jelajahi Menu</a>
</div>

<?php if (empty($items)): ?>
    <div class="card p-5 text-center">
        <div class="fs-1 mb-2">💝</div>
        <h5 class="fw-bold">Wishlist kamu masih kosong</h5>
        <p class="text-muted small mb-4">Klik ikon hati pada kartu produk di katalog untuk menyimpan mochi favoritmu.</p>
        <div><a href="<?=base_url('index.php?route=catalog')?>" class="btn btn-yellow px-4 py-2">Lihat Katalog Mochi</a></div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($items as $p):
            $opsi  = array_map('trim', explode(',', $p['varian_isi'] ?: 'Isi 6, Isi 12'));
            $habis = (int)$p['stok'] <= 0;
        ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 overflow-hidden d-flex flex-column">
                <div class="position-relative" style="aspect-ratio:1/1; background:#FFF3EC;">
                    <img src="<?=product_image_src($p)?>" alt="<?=e($p['nama_produk'])?>" class="w-100 h-100 object-fit-cover">
                    <form method="post" action="<?=base_url('index.php?route=wishlist_toggle')?>" class="position-absolute top-0 end-0 m-2">
                        <?=csrf_field()?>
                        <input type="hidden" name="produk_id" value="<?=$p['id']?>">
                        <input type="hidden" name="redirect" value="<?=base_url('index.php?route=wishlist')?>">
                        <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" title="Hapus dari Wishlist">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="small text-muted mb-1"><?=e($p['nama_kategori'])?></div>
                    <h6 class="fw-bold mb-1"><?=e($p['nama_produk'])?></h6>
                    <div class="fw-bold fs-5 mb-3"><?=rupiah($p['harga_jual'])?></div>

                    <?php if ($habis): ?>
                        <button class="btn btn-outline-secondary w-100 mt-auto" disabled>Stok Habis</button>
                    <?php else: ?>
                        <form method="post" action="<?=base_url('index.php?route=keranjang')?>" class="d-flex gap-2 mt-auto">
                            <?=csrf_field()?>
                            <input type="hidden" name="action" value="tambah">
                            <input type="hidden" name="produk_id" value="<?=$p['id']?>">
                            <input type="hidden" name="qty" value="1">
                            <input type="hidden" name="redirect" value="<?=base_url('index.php?route=keranjang')?>">
                            <select name="varian" class="form-select form-select-sm" style="max-width:95px;">
                                <?php foreach ($opsi as $o): ?><option value="<?=e($o)?>"><?=e($o)?></option><?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-yellow btn-sm flex-grow-1">+ Keranjang</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__.'/../partials/footer.php'; ?>
