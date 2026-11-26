<?php $title='Pengaturan Akun — Mo-Chi Time'; require __DIR__.'/../partials/header.php'; ?>

<div class="mb-4">
    <h2 class="fw-bold mb-1">Pengaturan Akun Saya ⚙️</h2>
    <p class="text-muted small mb-0">Kelola informasi profil, alamat pengiriman default, dan keamanan kata sandi.</p>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-person-vcard me-2 text-primary"></i>Informasi Profil & Alamat</h5>
            <form method="post" action="<?=base_url('index.php?route=pengaturan_akun')?>">
                <?=csrf_field()?>
                <input type="hidden" name="action" value="update_profil">

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" required value="<?=e($user['nama_lengkap'])?>">
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Alamat Email</label>
                        <input type="email" name="email" class="form-control" required value="<?=e($user['email'])?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">No. Telepon / WhatsApp</label>
                        <input type="text" name="no_telp" class="form-control" value="<?=e($user['no_telp'] ?? '')?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Alamat Pengiriman Utama</label>
                    <textarea name="alamat" class="form-control" rows="3"><?=e($user['alamat'] ?? '')?></textarea>
                </div>

                <button type="submit" class="btn btn-yellow px-4 py-2">Simpan Perubahan Profil</button>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2 text-danger"></i>Ubah Kata Sandi</h5>
            <form method="post" action="<?=base_url('index.php?route=pengaturan_akun')?>">
                <?=csrf_field()?>
                <input type="hidden" name="action" value="ubah_password">

                <div class="mb-3">
                    <label class="form-label small fw-bold">Kata Sandi Saat Ini</label>
                    <input type="password" name="password_lama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Kata Sandi Baru (Min. 6 Karakter)</label>
                    <input type="password" name="password_baru" class="form-control" minlength="6" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_konfirmasi" class="form-control" minlength="6" required>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2">Perbarui Kata Sandi</button>
            </form>
        </div>

        <div class="card p-3 bg-light">
            <div class="small text-muted">
                <strong>Status Akun:</strong> <span class="badge bg-success">Aktif</span><br>
                <strong>Peran:</strong> <?=strtoupper(e($user['peran']))?><br>
                <strong>Terdaftar Sejak:</strong> <?=date('d M Y', strtotime($user['dibuat_pada']))?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
