<?php $title='Kelola Promo'; require __DIR__.'/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h3 class="fw-bold mb-1">Kelola Promo</h3>
    <div class="text-muted">Buat dan atur promo diskon yang bisa dipakai pelanggan saat checkout.</div>
  </div>
  <a class="btn btn-outline-dark" href="<?=base_url('index.php?route=promos')?>" target="_blank"><i class="bi bi-eye me-1"></i>Lihat Halaman Promo</a>
</div>

<?php if(!$siap): ?>
  <div class="alert alert-danger">Tabel promo tidak dapat disiapkan otomatis. Pastikan akun database memiliki izin <code>CREATE</code> dan <code>ALTER</code>, atau import file <code>database/migration_add_testimonials_promos.sql</code> lewat phpMyAdmin.</div>
<?php else:
  $v = fn($k, $d = '') => $edit[$k] ?? $d;
  $fmt = fn($t) => date('Y-m-d\TH:i', strtotime($t));
  $mulaiVal    = $edit ? $fmt($edit['mulai_pada'])    : date('Y-m-d\TH:i');
  $berakhirVal = $edit ? $fmt($edit['berakhir_pada']) : date('Y-m-d\TH:i', strtotime('+30 days'));
  $jenisVal    = $v('jenis_diskon', 'persen');
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="card p-4">
      <h5 class="fw-bold mb-3"><?=$edit ? 'Edit Promo' : 'Buat Promo Baru'?></h5>
      <form method="post" enctype="multipart/form-data" action="<?=base_url('index.php?route=kelola_promo')?>">
        <?=csrf_field()?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?=e($v('id'))?>">
        <input type="hidden" name="gambar_lama" value="<?=e($v('gambar'))?>">

        <div class="mb-3">
          <label class="form-label">Judul Promo</label>
          <input class="form-control" name="judul" required maxlength="150" value="<?=e($v('judul'))?>" placeholder="Contoh: Diskon Akhir Pekan">
        </div>
        <div class="mb-3">
          <label class="form-label">Kode Promo <span class="text-muted small">(opsional)</span></label>
          <input class="form-control text-uppercase" name="kode_promo" maxlength="30" value="<?=e($v('kode_promo'))?>" placeholder="Contoh: MOCHI10">
          <div class="form-text">Pelanggan bisa mengetik kode ini saat checkout. Kosongkan jika promo hanya dipilih dari daftar.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <textarea class="form-control" name="deskripsi" rows="2"><?=e($v('deskripsi'))?></textarea>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">Jenis Diskon</label>
            <select class="form-select" name="jenis_diskon" id="jenisDiskon">
              <option value="persen"  <?=$jenisVal==='persen'?'selected':''?>>Persen (%)</option>
              <option value="nominal" <?=$jenisVal==='nominal'?'selected':''?>>Nominal (Rp)</option>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label" id="labelNilai"><?=$jenisVal==='persen'?'Besar Diskon (%)':'Potongan (Rp)'?></label>
            <input class="form-control" type="number" name="nilai_diskon" min="1" step="any" required value="<?=e($edit ? (float)$edit['nilai_diskon'] : '')?>">
          </div>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">Min. Belanja (Rp)</label>
            <input class="form-control" type="number" name="min_belanja" min="0" step="1000" value="<?=e($edit ? (float)$edit['min_belanja'] : 0)?>">
          </div>
          <div class="col-6" id="boxMaks">
            <label class="form-label">Maks. Potongan (Rp)</label>
            <input class="form-control" type="number" name="maks_diskon" min="0" step="1000" value="<?=e(!empty($edit['maks_diskon']) ? (float)$edit['maks_diskon'] : '')?>" placeholder="Tanpa batas">
          </div>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">Mulai</label>
            <input class="form-control" type="datetime-local" name="mulai_pada" required value="<?=e($mulaiVal)?>">
          </div>
          <div class="col-6">
            <label class="form-label">Berakhir</label>
            <input class="form-control" type="datetime-local" name="berakhir_pada" required value="<?=e($berakhirVal)?>">
          </div>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="aktif"    <?=$v('status','aktif')==='aktif'?'selected':''?>>Aktif</option>
              <option value="nonaktif" <?=$v('status','aktif')==='nonaktif'?'selected':''?>>Nonaktif</option>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label">Gambar <span class="text-muted small">(opsional)</span></label>
            <input class="form-control" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
          </div>
        </div>
        <?php if($edit && !empty($edit['gambar'])): ?>
          <div class="small text-muted mb-3">Gambar saat ini: <?=e($edit['gambar'])?> (unggah baru untuk mengganti)</div>
        <?php endif; ?>

        <div class="d-flex gap-2">
          <button class="btn btn-yellow px-4"><?=$edit ? 'Simpan Perubahan' : 'Buat Promo'?></button>
          <?php if($edit): ?><a class="btn btn-outline-secondary" href="<?=base_url('index.php?route=kelola_promo')?>">Batal</a><?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card p-3">
      <h5 class="fw-bold mb-3 px-1">Daftar Promo</h5>
      <?php if(empty($rows)): ?>
        <div class="text-muted p-3">Belum ada promo. Buat promo pertama lewat formulir di samping.</div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>Promo</th><th>Diskon</th><th>Periode</th><th>Status</th><th></th></tr></thead>
          <tbody>
          <?php foreach($rows as $r): ?>
            <tr>
              <td>
                <strong><?=e($r['judul'])?></strong>
                <div class="small text-muted">
                  <?php if(!empty($r['kode_promo'])): ?>Kode <code><?=e($r['kode_promo'])?></code> · <?php endif; ?>
                  Min. <?=rupiah($r['min_belanja'])?> · Dipakai <?=(int)$r['dipakai']?>x
                </div>
              </td>
              <td>
                <?=e(promo_label_diskon($r))?>
                <?php if($r['jenis_diskon']==='persen' && (float)($r['maks_diskon']??0)>0): ?>
                  <div class="small text-muted">maks. <?=rupiah($r['maks_diskon'])?></div>
                <?php endif; ?>
              </td>
              <td class="small"><?=e(date('d M Y H:i',strtotime($r['mulai_pada'])))?><br>s/d <?=e(date('d M Y H:i',strtotime($r['berakhir_pada'])))?></td>
              <td>
                <?php if($r['status']==='nonaktif'): ?><span class="badge text-bg-secondary">Nonaktif</span>
                <?php elseif($r['kedaluwarsa']): ?><span class="badge text-bg-dark">Berakhir</span>
                <?php elseif($r['terjadwal']): ?><span class="badge text-bg-info">Terjadwal</span>
                <?php else: ?><span class="badge text-bg-success">Sedang aktif</span><?php endif; ?>
              </td>
              <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-dark" href="<?=base_url('index.php?route=kelola_promo&edit='.(int)$r['id'])?>">Edit</a>
                <form class="d-inline" method="post" action="<?=base_url('index.php?route=kelola_promo')?>">
                  <?=csrf_field()?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?=(int)$r['id']?>">
                  <button class="btn btn-sm btn-outline-secondary"><?=$r['status']==='aktif'?'Nonaktifkan':'Aktifkan'?></button>
                </form>
                <form class="d-inline" method="post" action="<?=base_url('index.php?route=kelola_promo')?>" onsubmit="return confirm('Hapus promo ini?')">
                  <?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=(int)$r['id']?>">
                  <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
(function () {
  const jenis = document.getElementById('jenisDiskon');
  const label = document.getElementById('labelNilai');
  const maks  = document.getElementById('boxMaks');
  function sinkron() {
    const persen = jenis.value === 'persen';
    label.textContent = persen ? 'Besar Diskon (%)' : 'Potongan (Rp)';
    maks.style.display = persen ? '' : 'none';
  }
  jenis.addEventListener('change', sinkron);
  sinkron();
})();
</script>
<?php endif; ?>

<?php require __DIR__.'/../partials/footer.php'; ?>
