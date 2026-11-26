<?php $title='Tentang Kami & Kontak — Mo-Chi Time'; require __DIR__.'/../partials/header.php'; ?>

<div class="card p-4 p-md-5 mb-4" style="background: linear-gradient(135deg, #E9F5E3 0%, #FFF3EC 100%);">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge bg-white text-success border rounded-pill px-3 py-2 mb-2">🍡 Cerita Mo-Chi Time</span>
            <h2 class="fw-bold mb-3">Menghadirkan Kebahagiaan Lewat Mochi Artisan Berkualitas</h2>
            <p class="text-muted mb-3">
                <strong>Mo-Chi Time</strong> memadukan resep tradisional daifuku Jepang dengan cita rasa modern favorit masyarakat Indonesia. Setiap butir mochi dibuat secara <em>handcrafted</em> setiap pagi menggunakan tepung ketan pilihan tanpa bahan pengawet.
            </p>
            <p class="text-muted mb-0">
                Didukung sistem manajemen rantai pasok dan ERP terintegrasi, kami memastikan kesegaran stok, ketepatan pengiriman, serta pelayanan pelanggan yang transparan.
            </p>
        </div>
        <div class="col-lg-5">
            <div class="row g-3 text-center">
                <div class="col-6"><div class="bg-white p-4 rounded-4 border h-100"><div class="fs-2 fw-bold text-danger">100%</div><div class="small text-muted fw-semibold">Bahan Halal & Alami</div></div></div>
                <div class="col-6"><div class="bg-white p-4 rounded-4 border h-100"><div class="fs-2 fw-bold text-success">Fresh</div><div class="small text-muted fw-semibold">Produksi Setiap Hari</div></div></div>
                <div class="col-6"><div class="bg-white p-4 rounded-4 border h-100"><div class="fs-2 fw-bold text-warning">4.9★</div><div class="small text-muted fw-semibold">Rating Pelanggan</div></div></div>
                <div class="col-6"><div class="bg-white p-4 rounded-4 border h-100"><div class="fs-2 fw-bold text-primary">24 Jam</div><div class="small text-muted fw-semibold">Pengiriman Ekspres</div></div></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-5">
        <div class="card p-4 h-100 border-start border-warning border-4">
            <div class="fs-2 mb-2">🎯</div>
            <h4 class="fw-bold mb-3">Visi Kami</h4>
            <p class="text-muted mb-0">
                Menjadi merek mochi artisan terdepan di Indonesia yang dikenal karena kelembutan tekstur autentik, inovasi rasa lokal-Jepang, serta standar layanan e-commerce modern yang terpercaya.
            </p>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card p-4 h-100 border-start border-success border-4">
            <div class="fs-2 mb-2">🚀</div>
            <h4 class="fw-bold mb-3">Misi Kami</h4>
            <ul class="text-muted d-flex flex-column gap-2 mb-0 ps-3">
                <li>Menggunakan bahan baku premium tanpa pengawet untuk menjaga kualitas dan keamanan pangan.</li>
                <li>Menghadirkan varian rasa inovatif (Original, Coklat, Strawberry, Matcha) yang cocok untuk segala suasana.</li>
                <li>Mengoptimalkan operasional toko melalui sistem ERP terintegrasi agar ketersediaan stok selalu akurat.</li>
                <li>Memberikan pengalaman belanja online yang mudah, cepat, dan ramah pelanggan.</li>
            </ul>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4 h-100">
            <h4 class="fw-bold mb-3">Hubungi Toko Kami 📍</h4>
            <p class="small text-muted mb-4">Punya pertanyaan seputar pesanan partai besar, hampers acara, atau kerja sama? Tim kami siap membantu.</p>
            <div class="d-flex gap-3 mb-3">
                <div class="mochi-icon-btn flex-shrink-0"><i class="bi bi-geo-alt-fill text-danger"></i></div>
                <div><div class="fw-bold small">Alamat Dapur & Toko Utama</div><div class="small text-muted">Jl. Sakura Manis No. 88, Kebayoran Baru, Jakarta Selatan</div></div>
            </div>
            <div class="d-flex gap-3 mb-3">
                <div class="mochi-icon-btn flex-shrink-0"><i class="bi bi-whatsapp text-success"></i></div>
                <div><div class="fw-bold small">WhatsApp Customer Service</div><div class="small text-muted">+62 812-3456-7890</div></div>
            </div>
            <div class="d-flex gap-3 mb-3">
                <div class="mochi-icon-btn flex-shrink-0"><i class="bi bi-envelope-fill text-primary"></i></div>
                <div><div class="fw-bold small">Email Resmi</div><div class="small text-muted">halo@mochitime.id</div></div>
            </div>
            <div class="d-flex gap-3">
                <div class="mochi-icon-btn flex-shrink-0"><i class="bi bi-clock-fill text-warning"></i></div>
                <div><div class="fw-bold small">Jam Operasional</div><div class="small text-muted">Senin – Minggu: 08.00 – 21.00 WIB</div></div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4 h-100">
            <h4 class="fw-bold mb-3">Kirim Pesan Langsung ✉️</h4>
            <form method="post" action="<?=base_url('index.php?route=tentang')?>">
                <?=csrf_field()?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required value="<?=e(auth()['nama_lengkap'] ?? '')?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Alamat Email</label>
                        <input type="email" name="email" class="form-control" required value="<?=e(auth()['email'] ?? '')?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Isi Pesan</label>
                        <textarea name="pesan" class="form-control" rows="4" required placeholder="Tuliskan pertanyaan atau kebutuhanmu di sini..."></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-yellow px-4 py-2">Kirim Pesan Sekarang</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__.'/../partials/footer.php'; ?>
