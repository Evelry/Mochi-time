<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=e($title??'Mo-Chi Time')?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fredoka+One&family=Inter:wght@400;600;800&display=swap');
        
        body { background: #f8f8f8; font-family: 'Inter', sans-serif; color: #112B3C; padding-top: 100px; }
        
        /* Navbar Style Doughnut Time */
        .dt-navbar { 
            background-color: #c5ebc3; 
            height: 70px; 
            position: fixed; 
            top: 0; left: 0; right: 0; 
            z-index: 1030;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 20px;
        }
        .dt-brand { font-family: 'Fredoka One', cursive; font-size: 1.5rem; color: #112B3C; text-decoration: none; text-transform: uppercase; letter-spacing: 1px;}
        .dt-icon-btn { background: none; border: none; font-size: 1.8rem; color: #112B3C; cursor: pointer; position: relative; text-decoration: none;}
        
        /* Notification bar */
        .dt-notice { background-color: #112B3C; color: white; text-align: center; padding: 8px; font-size: 0.85rem; font-weight: 600; position: fixed; top: 70px; width: 100%; z-index: 1020;}

        /* Sidebar / Hamburger Menu Modal */
        .offcanvas { background-color: #f8f8f8; }
        .offcanvas-body a { color: #112B3C; font-weight: 800; font-size: 1.3rem; text-decoration: none; display: block; margin-bottom: 20px; text-transform: uppercase; }
        .offcanvas-body a:hover { color: #ffbc0d; }
        
        /* General Utils */
        .btn-yellow { background: #ff6b9d; color: white; font-weight: bold; border-radius: 12px; }
        .btn-yellow:hover { background: #e95589; color: white; }
        .btn-yellow { background-color: #ffbc0d; color: #112B3C; font-weight: 800; text-transform: uppercase; border: none; border-radius: 10px; transition: background 0.2s; }
        .btn-yellow:hover { background-color: #e5a80b; }
        /* Badge peran aktif */
        .role-badge { font-size: .75rem; padding: .5em .9em; color: #fff; letter-spacing: .5px; text-transform: uppercase; }
        .role-owner { background: #6f42c1; }
        .role-staff { background: #0d6efd; }
        .role-kasir { background: #fd7e14; }
        .role-pelanggan { background: #198754; }
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<?php 
$notif_count = 0;
if(is_internal()) {
    try {
        $notif_count = db()->query("SELECT COUNT(*) FROM pesanan WHERE is_read_admin = 0")->fetchColumn();
    } catch (PDOException $e) {
        $notif_count = 0; // Mengatasi error jika kolom belum di-import ke phpMyAdmin
    }
}
?>

<!-- Navbar -->
<nav class="dt-navbar">
    <button class="dt-icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
        <i class="bi bi-list"></i>
    </button>
    
    <a href="<?=base_url('index.php?route=catalog')?>" class="dt-brand">MO-CHI TIME</a>
    
    <div class="d-flex align-items-center gap-3">
        <?php if(auth()): ?>
            <span class="badge rounded-pill role-badge role-<?=e(role())?>">
                <i class="bi bi-person-badge me-1"></i><?=e(role_label())?>
            </span>
        <?php endif; ?>
        <?php if(is_internal()): ?>
            <a href="<?=base_url('index.php?route=notifikasi')?>" class="dt-icon-btn">
                <i class="bi bi-bell"></i>
                <?php if($notif_count > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;"><?=$notif_count?></span>
                <?php endif; ?>
            </a>
        <?php endif; ?>
        
        <a href="?route=keranjang" class="dt-icon-btn">
            <i class="bi bi-cart2"></i>
            <?php if(function_exists('cart_count')): ?>
                <?php $ck=cart_count(); if($ck>0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                    <?=$ck?>
                </span>
                <?php endif; ?>
            <?php endif; ?>
        </a>
    </div>
</nav>

<!-- Info Notice -->
<div class="dt-notice">
    🚚 Pengiriman kilat di Jakarta, Bandung & Surabaya.
</div>

<!-- Offcanvas Menu -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
    <div class="offcanvas-header border-bottom">
        <button type="button" class="btn-close fs-4" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body pt-4">
        <!-- GAMBAR MENU: Ganti src dengan path lokal image dari vscode jika ingin menambahkan gambar promo di atas menu -->
        <!-- <img src="uploads/promo-menu.jpg" class="img-fluid rounded-3 mb-4" alt="Promo"> -->
        
        <a href="<?=base_url('index.php?route=catalog')?>"><i class="bi bi-shop me-2"></i> KATALOG PRODUK</a>
        <a href="<?=base_url('index.php?route=testimonials')?>"><i class="bi bi-chat-heart me-2"></i> TESTIMONI PELANGGAN</a>
        <a href="<?=base_url('index.php?route=promos')?>"><i class="bi bi-percent me-2"></i> PROMO & DISKON</a>
        <a href="<?=base_url('index.php?route=keranjang')?>"><i class="bi bi-cart me-2"></i> KERANJANG SAYA</a>
        
        <hr class="my-4">
        <?php if(auth()): ?>
            <div class="text-muted small mb-3 fw-bold">AKUN SAYA (<?=strtoupper(e(auth()['nama_lengkap']))?>) &middot; <?=e(role_label())?></div>
            
            <?php if(is_internal()): ?>
                <?php // Menu operasional: owner & staff ?>
                <a href="?route=home" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="?route=produk" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-box-seam me-2"></i> Kelola Produk</a>
                <a href="?route=kategori" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-tags me-2"></i> Kelola Kategori</a>
                <a href="?route=pesanan" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-receipt me-2"></i> Kelola Pesanan</a>
                <a href="?route=stok" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-boxes me-2"></i> Kelola Stok</a>
                <a href="?route=mutasi_stok" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-arrow-left-right me-2"></i> Riwayat Mutasi Stok</a>
                <?php if(is_owner()): ?>
                    <?php // Menu strategis: khusus owner ?>
                    <a href="?route=keuangan" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-cash-coin me-2"></i> Keuangan & Jurnal</a>
                    <a href="?route=kelola_promo" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-percent me-2"></i> Kelola Promo</a>
                    <a href="?route=pengguna" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-people me-2"></i> Pengguna</a>
                <?php endif; ?>
                <a href="?route=pengaturan_akun" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-person-gear me-2"></i> Profil Saya</a>
            <?php else: ?>
                <a href="?route=wishlist" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-heart me-2"></i> Wishlist</a>
                <a href="?route=pesanan_saya" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-bag-check me-2"></i> Pesanan Saya</a>
                <a href="?route=pengaturan_akun" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-person-gear me-2"></i> Akun Saya</a>
            <?php endif; ?>
            <a href="?route=logout" class="text-danger" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a>
        <?php else: ?>
            <a href="?route=login" style="font-size: 1.1rem; text-transform: none; font-weight: 600;"><i class="bi bi-person me-2"></i> Masuk / Daftar</a>
        <?php endif; ?>
    </div>
</div>

<main class="container mb-5 pb-5">

<?php if(is_internal() && $notif_count > 0 && ($_GET['route']??'') !== 'notifikasi'): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'info',
            title: 'Ada <?=$notif_count?> Pesanan Baru!',
            text: 'Cek menu notifikasi sekarang.',
            showConfirmButton: true,
            confirmButtonText: 'Lihat',
            confirmButtonColor: '#ffbc0d',
            timer: 5000,
            timerProgressBar: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "<?=base_url('index.php?route=notifikasi')?>";
            }
        });
    });
</script>
<?php endif; ?>

<?php if($f=flash()): ?><div class="alert alert-<?=$f['type']?> alert-dismissible fade show mb-4"><?=$f['message']?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
