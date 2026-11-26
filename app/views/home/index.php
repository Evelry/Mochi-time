<?php $title = is_owner() ? 'Dashboard Owner' : 'Dashboard Staff'; require __DIR__.'/../partials/header.php'; ?>

<div class="row g-4 mb-4">
    <?php if(is_owner()): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card p-4 h-100 border-start border-success border-4">
            <div class="text-muted small fw-bold text-uppercase mb-1">Total Pendapatan (Lunas)</div>
            <h3 class="fw-bold mb-0 text-success"><?=rupiah((float)$total_pendapatan)?></h3>
        </div>
    </div>
    <?php endif; ?>
    <div class="col-md-6 col-lg-4">
        <div class="card p-4 h-100 border-start border-primary border-4">
            <div class="text-muted small fw-bold text-uppercase mb-1">Pesanan Aktif</div>
            <h3 class="fw-bold mb-0 text-primary"><?=$pesanan_aktif?> Pesanan</h3>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Peringatan Stok Menipis</h5>
            <?php if(empty($stok_menipis)): ?>
                <div class="text-muted">Semua stok produk di atas batas minimum.</div>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach($stok_menipis as $sm): ?>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <?=e($sm['nama_produk'])?>
                        <span class="badge bg-danger rounded-pill">Sisa <?=$sm['stok']?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div class="mt-3"><a href="<?=base_url('index.php?route=produk')?>" class="btn btn-sm btn-outline-dark">Kelola Produk</a></div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-graph-up-arrow text-primary me-2"></i>5 Produk Terlaris</h5>
            <?php if(empty($produk_terlaris)): ?>
                <div class="text-muted">Belum ada data penjualan.</div>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach($produk_terlaris as $pt): ?>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <?=e($pt['nama_produk'])?>
                        <span class="fw-bold"><?=$pt['total_terjual']?> terjual</span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
