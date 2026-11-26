<?php
$title = 'Produk';
require __DIR__ . '/../partials/header.php';

?>

<div class="card p-4 mb-4">
    <h5><?= $edit ? 'Edit' : 'Tambah' ?> Produk</h5>
    <form method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
        <input type="hidden" name="gambar_lama" value="<?= e($edit['gambar'] ?? '') ?>">

        <div class="row g-3">
            <div class="col-md-3">
                <label>Kategori</label>
                <select class="form-select" name="kategori_id" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($edit['kategori_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                            <?= e($c['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label>Kode Produk</label>
                <input class="form-control" name="kode_produk" required value="<?= e($edit['kode_produk'] ?? '') ?>">
            </div>

            <div class="col-md-6">
                <label>Nama Produk</label>
                <input class="form-control" name="nama_produk" required value="<?= e($edit['nama_produk'] ?? '') ?>">
            </div>

            <div class="col-md-4">
                <label>Slug</label>
                <input class="form-control" name="slug" required value="<?= e($edit['slug'] ?? '') ?>">
            </div>

            <div class="col-md-8">
                <label>Varian Isi</label>
                <input class="form-control" name="varian_isi" value="<?= e($edit['varian_isi'] ?? 'Isi 6, Isi 12, Isi 20') ?>">
            </div>

            <div class="col-md-4">
                <label>Harga Beli</label>
                <input class="form-control" type="number" name="harga_beli" value="<?= e($edit['harga_beli'] ?? 0) ?>">
            </div>

            <div class="col-md-4">
                <label>Harga Jual</label>
                <input class="form-control" type="number" name="harga_jual" value="<?= e($edit['harga_jual'] ?? 0) ?>">
            </div>

            <div class="col-md-2">
                <label>Stok</label>
                <input class="form-control" type="number" name="stok" value="<?= e($edit['stok'] ?? 0) ?>">
            </div>

            <div class="col-md-2">
                <label>Min. Stok</label>
                <input class="form-control" type="number" name="stok_minimum" value="<?= e($edit['stok_minimum'] ?? 5) ?>">
            </div>

            <div class="col-md-2">
                <label>Berat (g)</label>
                <input class="form-control" type="number" name="berat_gram" value="<?= e($edit['berat_gram'] ?? 250) ?>">
            </div>

            <div class="col-md-5">
                <label>Gambar</label>
                <input class="form-control" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,.svg">
                <?php if ($edit): ?>
                    <?php $preview_edit = product_image_src($edit); ?>
                    <?php if ($preview_edit !== ''): ?>
                        <div class="mt-2 d-flex align-items-center gap-2">
                            <img src="<?= e($preview_edit) ?>" style="width:48px;height:48px;object-fit:cover;border-radius:8px;">
                            <small class="text-muted">Gambar saat ini</small>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <div class="col-md-3">
                <label>Status</label>
                <select class="form-select" name="status">
                    <option value="aktif" <?= ($edit['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= ($edit['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>

            <div class="col-md-7">
                <label>Deskripsi Lengkap</label>
                <textarea class="form-control" name="deskripsi" rows="4"><?= e($edit['deskripsi'] ?? '') ?></textarea>
            </div>
            <div class="col-md-5">
                <label>Daya Tahan Produk</label>
                <input class="form-control" name="daya_tahan" maxlength="255" placeholder="Tahan 3 hari di suhu ruang, 7 hari di kulkas" value="<?= e($edit['daya_tahan'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label>Saran Penyajian / Penyimpanan</label>
                <textarea class="form-control" name="saran_penyajian" rows="2" placeholder="Simpan di wadah tertutup; sajikan pada suhu ruang."><?= e($edit['saran_penyajian'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="mt-3">
            <button class="btn btn-dark">Simpan Produk</button>
            <?php if ($edit): ?>
                <a class="btn btn-light" href="?route=produk">Batal</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="d-flex justify-content-between">
        <h5 class="fw-bold">Master Produk</h5>
        <span class="text-muted small"><?= count($rows) ?> produk</span>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <?php $src_tabel = product_image_src($r); ?>
                    <tr>
                        <td>
                            <div class="d-flex gap-2 align-items-center">
                                <?php if ($src_tabel !== ''): ?>
                                    <img class="product-img" src="<?= e($src_tabel) ?>" style="width:52px;height:52px;object-fit:cover;border-radius:10px;">
                                <?php endif; ?>
                                <div>
                                    <strong><?= e($r['nama_produk']) ?></strong>
                                    <div class="small text-muted"><?= e($r['kode_produk']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= e($r['nama_kategori']) ?></td>
                        <td><?= rupiah($r['harga_jual']) ?></td>
                        <td>
                            <span class="badge <?= $r['stok'] <= $r['stok_minimum'] ? 'text-bg-danger' : 'text-bg-light' ?>">
                                <?= $r['stok'] ?>
                            </span>
                        </td>
                        <td><?= e($r['status']) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-dark" href="?route=produk&edit=<?= $r['id'] ?>">Edit</a>
                            <form class="d-inline" method="post">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <button data-confirm="Hapus produk?" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>