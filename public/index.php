<?php
require_once __DIR__.'/../config/app.php';

$route = $_GET['route'] ?? 'catalog';
if ($route === 'catalog') {
    // Publik (tanpa login). ?route=catalog&action=detail&id=.. menampilkan detail produk.
    require_once __DIR__.'/../app/controllers/CatalogController.php';
    $catalog = new CatalogController();
    (($_GET['action'] ?? '') === 'detail') ? $catalog->detail() : $catalog->index();
    exit;
}
if (in_array($route, ['testimonials', 'promos'], true)) {
    require_once __DIR__.'/../app/controllers/InfoController.php';
    $controller = new InfoController();
    $route === 'testimonials' ? $controller->testimonials() : $controller->promos();
    exit;
}

if ($route === 'login') {
    if (auth()) {
        $dest = is_internal() ? 'home' : 'catalog';
        redirect(base_url('index.php?route='.$dest));
    }
    if (is_post()) {
        verify_csrf();
        try {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $stmt = db()->prepare("SELECT * FROM pengguna WHERE LOWER(email) = LOWER(?) LIMIT 1");
            $stmt->execute([$email]);
            $u = $stmt->fetch();

            if (!$u) {
                flash('danger', 'Email tidak ditemukan di database.');
            } elseif ((int)($u['status_aktif'] ?? 0) !== 1) {
                flash('danger', 'Akun dinonaktifkan oleh administrator.');
            } elseif (password_verify($password, $u['kata_sandi']) || $password === $u['kata_sandi']) {
                unset($u['kata_sandi']);
                // Buat ID session baru setelah autentikasi berhasil agar sesi login
                // tersimpan konsisten dan tidak memakai session ID dari halaman login.
                if (session_status() === PHP_SESSION_ACTIVE) {
                    session_regenerate_id(true);
                }
                $_SESSION['user'] = $u;
                // Token CSRF baru untuk sesi yang sudah terautentikasi.
                $_SESSION['csrf'] = bin2hex(random_bytes(16));
                flash('success', 'Selamat datang, '.$u['nama_lengkap'].'!');

                $destination = in_array($u['peran'] ?? '', ['owner','staff'], true) ? 'home' : 'catalog';
                redirect(base_url('index.php?route='.$destination));
            } else {
                flash('danger', 'Password salah. (Default akun demo: password123)');
            }
        } catch (Throwable $e) {
            error_log('Login error: '.$e->getMessage());
            flash('danger', 'Error Database: ' . $e->getMessage());
        }
    }
    view('auth/login'); exit;
}
if ($route === 'logout') {
    session_destroy();
    redirect(base_url('index.php?route=login'));
}

require_login();

/* Rute internal dibatasi per peran (lapis kedua selain pengecekan di controller). */
$ownerOnly = ['keuangan','kelola_promo','pengguna'];
$internal  = ['produk','kategori','stok','mutasi_stok','pesanan','notifikasi'];
$map = [
 'home' => ['HomeController','index'],
 'kategori' => ['KategoriController','index'],
 'produk' => ['ProdukController','index'],
 'pengguna' => ['PenggunaController','index'],
 'mutasi_stok' => ['MutasiStokController','index'],
 'stok' => ['StokController','index'],
 'keuangan' => ['KeuanganController','index'],
 'wishlist' => ['WishlistController','index'],
 'wishlist_toggle' => ['WishlistController','toggle'],
 'pengaturan_akun' => ['AkunController','index'],
 'testimoni' => ['HalamanController','testimoni'],
 'tentang' => ['HalamanController','tentang'],
 'promo' => ['HalamanController','promo'],
 'kelola_promo' => ['PromoController','index'],
 'pesanan' => ['PesananController','index'],
 'notifikasi' => ['PesananController','notifikasi'],
 'keranjang' => ['KeranjangController','keranjang'],
 'checkout' => ['KeranjangController','checkout'],
 'pembayaran' => ['KeranjangController','pembayaran'],
 'pesanan_saya' => ['PesananController','riwayat_pelanggan'],
 'lacak' => ['PesananController','lacak'],
 'bayar_pesanan' => ['PesananController','bayar_mock'],
 'rating' => ['PesananController','rating_mock'],
];

if (!isset($map[$route])) $route = 'home';
if (in_array($route, $ownerOnly, true)) require_owner();
elseif (in_array($route, $internal, true)) require_internal();
[$controller,$method] = $map[$route];

$file = __DIR__.'/../app/controllers/'.$controller.'.php';
require_once $file;
(new $controller())->$method();
