<?php $title='Riwayat Mutasi Stok'; require __DIR__.'/../partials/header.php'; ?>
<style>
.mutation-card{border:0;border-radius:16px;box-shadow:0 4px 16px rgba(17,43,60,.06)}
.mutation-icon{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;font-size:1.25rem}
.mutation-in{background:#e4f6e8;color:#198754}.mutation-out{background:#fde8e8;color:#dc3545}.mutation-adjust{background:#fff2d6;color:#9a6700}
</style>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
  <div><h1 class="h3 fw-bold mb-1">Riwayat Mutasi Stok</h1><p class="text-muted mb-0">Kartu stok barang masuk, keluar, dan penyesuaian inventaris.</p></div>
  <span class="badge text-bg-dark"><?=number_format((int)$summary['total_transaksi'])?> transaksi</span>
</div>
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card mutation-card p-4"><div class="d-flex align-items-center gap-3"><div class="mutation-icon mutation-in"><i class="bi bi-box-arrow-in-down"></i></div><div><div class="small text-muted">Total barang masuk</div><div class="h3 fw-bold text-success mb-0"><?=number_format((int)$summary['total_masuk'])?> unit</div></div></div></div></div>
  <div class="col-md-4"><div class="card mutation-card p-4"><div class="d-flex align-items-center gap-3"><div class="mutation-icon mutation-out"><i class="bi bi-box-arrow-up"></i></div><div><div class="small text-muted">Total barang keluar</div><div class="h3 fw-bold text-danger mb-0"><?=number_format((int)$summary['total_keluar'])?> unit</div></div></div></div></div>
  <div class="col-md-4"><div class="card mutation-card p-4"><div class="d-flex align-items-center gap-3"><div class="mutation-icon mutation-adjust"><i class="bi bi-arrow-left-right"></i></div><div><div class="small text-muted">Jumlah transaksi</div><div class="h3 fw-bold mb-0"><?=number_format((int)$summary['total_transaksi'])?></div></div></div></div></div>
</div>
<div class="card p-3 p-md-4">
  <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Kartu pergerakan stok</h2><span class="small text-muted">Terbaru lebih dahulu</span></div>
  <?php if(empty($rows)): ?><div class="text-center text-muted py-5"><i class="bi bi-inbox display-5 d-block mb-2"></i>Belum ada riwayat mutasi stok.</div>
  <?php else: ?>
  <div class="table-responsive"><table class="table align-middle">
    <thead class="table-light"><tr><th>Tanggal</th><th>Produk</th><th>Jenis Mutasi</th><th>Jumlah</th><th>Stok Sebelum</th><th>Stok Sesudah</th><th>Referensi / Keterangan</th><th>Petugas</th></tr></thead>
    <tbody><?php foreach($rows as $r):
      $incoming=in_array($r['jenis_mutasi'],['masuk_restock','retur_masuk'],true);
      $outgoing=$r['jenis_mutasi']==='keluar_penjualan';
      $kind=$incoming?'mutation-in':($outgoing?'mutation-out':'mutation-adjust');
      $label=['masuk_restock'=>'Barang Masuk · Restock','retur_masuk'=>'Barang Masuk · Retur','keluar_penjualan'=>'Barang Keluar · Penjualan','penyesuaian_opname'=>'Penyesuaian Opname'][$r['jenis_mutasi']]??$r['jenis_mutasi'];
    ?>
      <tr>
        <td class="text-nowrap"><?=e(date('d/m/Y H:i',strtotime($r['tanggal'])))?></td>
        <td><div class="fw-bold"><?=e($r['nama_produk'])?></div><small class="text-muted"><?=e($r['kode_produk'])?></small></td>
        <td><span class="badge <?=$incoming?'text-bg-success':($outgoing?'text-bg-danger':'text-bg-warning')?>"><?=e($label)?></span></td>
        <td class="fw-bold <?=$incoming?'text-success':($outgoing?'text-danger':'')?>"><?=$incoming?'+':''?><?=number_format((int)$r['jumlah'])?></td>
        <td><?=number_format((int)$r['stok_sebelum'])?></td><td class="fw-bold"><?=number_format((int)$r['stok_sesudah'])?></td>
        <td><div><?=e($r['nomor_referensi']??'—')?></div><small class="text-muted"><?=e($r['keterangan']??'')?></small></td>
        <td><?=e($r['nama_lengkap']??'Sistem / tidak tercatat')?></td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>
</div>
<?php require __DIR__.'/../partials/footer.php'; ?>
