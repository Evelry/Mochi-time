<?php
if (!ob_get_level()) {
    ob_start();
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__.'/database.php';

function db(): PDO {
    static $db;
    if (!$db) $db = (new Database())->connect();
    return $db;
}
function base_url(string $path=''): string {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $base = rtrim(dirname($script), '/');
    if ($base === '.' || $base === '') $base = '';
    return $base . ($path ? '/' . ltrim($path, '/') : '');
}
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function rupiah($n): string {
    return 'Rp '.number_format((float)$n, 0, ',', '.');
}
function redirect(string $url): never {
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
    if (!headers_sent()) {
        header('Location: ' . $url);
    } else {
        echo '<script>window.location.href=' . json_encode($url) . ';</script>';
        echo '<noscript><meta http-equiv="refresh" content="0;url=' . e($url) . '"></noscript>';
    }
    exit;
}
function flash(?string $type=null, ?string $message=null) {
    if ($type && $message) {
        $_SESSION['flash'] = compact('type','message');
        return null; // hanya menyimpan; pesan dibaca/dihapus saat flash() dipanggil tanpa argumen
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function auth(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!auth()) redirect(base_url('index.php?route=login'));
}
/* ---------- Hak akses berbasis peran (RBAC) ----------
 * Peran: owner, staff, pelanggan (kasir disiapkan di ENUM untuk tahap berikutnya).
 */
function role(): string { return (string)(auth()['peran'] ?? ''); }
function is_owner(): bool { return role() === 'owner'; }
function is_staff(): bool { return role() === 'staff'; }
function is_internal(): bool { return in_array(role(), ['owner', 'staff'], true); }
function role_label(?string $r = null): string {
    $labels = ['owner'=>'Owner','staff'=>'Staff','pelanggan'=>'Pelanggan','kasir'=>'Kasir'];
    $r = $r ?? role();
    return $labels[$r] ?? ucfirst($r);
}
function require_role(array $roles, string $msg = 'Anda tidak memiliki hak akses ke halaman ini.'): void {
    require_login();
    if (!in_array(role(), $roles, true)) {
        flash('danger', $msg);
        redirect(base_url('index.php?route='.(is_internal() ? 'home' : 'catalog')));
    }
}
/** Halaman operasional: owner dan staff. */
function require_internal(): void { require_role(['owner','staff']); }
/** Halaman strategis (keuangan, promo, pengguna): hanya owner. */
function require_owner(): void { require_role(['owner'], 'Halaman ini khusus Owner.'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">';
}
function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('CSRF token tidak valid.');
    }
}
function &cart(): array {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) $_SESSION['cart'] = [];
    return $_SESSION['cart'];
}
function cart_count(): int {
    $n = 0; foreach (cart() as $c) $n += (int)$c['qty']; return $n;
}
function cart_total(): float {
    $t = 0.0; foreach (cart() as $c) $t += $c['harga'] * $c['qty']; return $t;
}

// ============================================================
// GAMBAR PRODUK (tertanam di kode: config/embedded_images.php)
// product_image_src() didefinisikan di file tersebut.
// ============================================================
require_once __DIR__.'/embedded_images.php';
require_once __DIR__.'/promo.php';

/** Ilustrasi mochi SVG sebagai cadangan terakhir bila gambar tidak ditemukan. */
function placeholder_image_src(): string {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><rect width="200" height="200" fill="#FFE9EF"/>'
         . '<ellipse cx="100" cy="150" rx="62" ry="10" fill="#F5C9D5"/>'
         . '<path d="M38 118c0-38 28-66 62-66s62 28 62 66c0 20-28 32-62 32s-62-12-62-32z" fill="#fff"/>'
         . '<circle cx="80" cy="112" r="5" fill="#4B3A3F"/><circle cx="120" cy="112" r="5" fill="#4B3A3F"/>'
         . '<path d="M92 124q8 8 16 0" stroke="#4B3A3F" stroke-width="4" fill="none" stroke-linecap="round"/></svg>';
    return 'data:image/svg+xml;base64,'.base64_encode($svg);
}

/** Foto dekoratif halaman Promo/Testimoni: kunci = original | coklat | strawberry | matcha. */
function site_image_src(string $nama): string {
    $map = [
        'original'   => 'Mochi Original Klasik.jpg',
        'coklat'     => 'Mochi Coklat Lumer.jpg',
        'strawberry' => 'Mochi Strawberry Fresh.jpg',
        'matcha'     => 'Mochi Matcha Premium.jpg',
    ];
    $all = default_product_images();
    return $all[$map[$nama] ?? $map['original']] ?? placeholder_image_src();
}

function view(string $name, array $data=[]): void {
    extract($data);
    require __DIR__.'/../app/views/'.$name.'.php';
}
