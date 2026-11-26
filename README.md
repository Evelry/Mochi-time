# Mochi ERP — PHP Native MVC + MySQL

Project ini dibuat berdasarkan `database.sql` yang dilampirkan. Struktur database memiliki modul pengguna, kategori, produk, pesanan/detail pesanan, mutasi stok, akun rekening, dan jurnal keuangan.

## Fitur
- Login admin/user menggunakan `password_verify()`
- Dashboard ERP
- CRUD Kategori
- CRUD Produk
- CRUD Pengguna
- CRUD Pesanan
- CRUD Akun Rekening
- CRUD Jurnal Keuangan
- Mutasi stok/restock dan kartu stok
- Front-end katalog produk untuk user
- Bootstrap 5 responsive
- PDO prepared statements
- Upload gambar produk
- Flash message dan proteksi halaman admin

## Instalasi XAMPP
1. Ekstrak folder `mochi_erp` ke `htdocs`.
2. Import `database.sql` melalui phpMyAdmin.
3. Sesuaikan `config/database.php` bila username/password MySQL berbeda.
4. Pastikan folder `public/uploads` dapat ditulis.
5. Buka:
   `http://localhost/mochi_erp/public/`
6. Login demo:
   - Owner: `owner@gmail.com` / `password123`
   - Staff: `staff@gmail.com` / `password123`
   - User: `budi@gmail.com` / `password123`

## Catatan
Database sumber menyimpan password demo dalam bentuk hash bcrypt. Aplikasi tetap menggunakan `password_verify()` dan `password_hash()` untuk password baru.


## Pembaruan fitur (November 2026)

- Halaman publik **Testimoni Pelanggan**: `?route=testimonials`.
- Halaman publik **Promo & Diskon**: `?route=promos`.
- Admin **Riwayat Mutasi Stok**: `?route=mutasi_stok` (owner & staff).
- Empat gambar mochi lokal disimpan di `public/images/` dan dipanggil menggunakan `base_url('images/...')`, sehingga jalur gambar mengikuti lokasi instalasi aplikasi.

### Aktivasi tabel tambahan

Import ulang `database/database.sql` pada database yang sudah berisi data (skrip awal proyek memiliki perintah DROP TABLE untuk tabel inti, jadi jangan jalankan ulang seluruh file pada database produksi/yang datanya ingin dipertahankan). Untuk database yang sudah digunakan, import file `database/migration_add_testimonials_promos.sql` melalui phpMyAdmin. File migrasi ini tidak menghapus tabel/data yang sudah ada.

Halaman testimoni hanya menampilkan ulasan dengan status `aktif`. Halaman promo hanya menampilkan promo berstatus `aktif` yang sedang berada dalam rentang tanggal berlaku. Data dapat ditambahkan melalui phpMyAdmin, contoh:

```sql
INSERT INTO ulasan_pelanggan (nama_pelanggan, isi_ulasan, rating, status)
VALUES ('Nama Pelanggan', 'Mochinya enak dan kemasannya rapi.', 5, 'aktif');

INSERT INTO promo (judul, deskripsi, jenis_diskon, nilai_diskon, mulai_pada, berakhir_pada, status)
VALUES ('Promo Contoh', 'Deskripsi promo toko.', 'persen', 10, NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), 'aktif');
```

Gambar promo opsional. Jika diisi, simpan nama file gambar di `public/uploads/` dan isi kolom `gambar` dengan nama file tersebut.


## Perbaikan login dan lokasi gambar produk (20 November 2026)

- Setelah login berhasil, akun `admin` diarahkan ke dashboard (`?route=home`) dan akun pelanggan diarahkan ke katalog (`?route=catalog`). Session ID diperbarui setelah autentikasi.
- Form login mengirim POST secara eksplisit ke route login. Jika database gagal diakses, halaman menampilkan pesan konfigurasi database alih-alih berhenti tanpa pesan.
- Bagian ikon/logo pembayaran pada footer (Visa, Mastercard, GoPay) telah dihapus; footer hanya menampilkan copyright.

### Lokasi gambar produk

Gambar produk dibaca dari kolom `produk.gambar` dan harus diletakkan di folder **`public/uploads/`**. Katalog publik dan tabel admin menggunakan path `uploads/` ditambah nama file dari database. Untuk mengganti placeholder SVG dengan foto, simpan foto JPG/PNG/WebP di folder tersebut lalu ubah nilai kolom `produk.gambar` melalui menu **Admin → Kelola Produk → Edit** (upload gambar) atau phpMyAdmin.

Nama file placeholder saat ini pada data SQL:

| Produk | Nama file SVG yang tersimpan di database |
|---|---|
| Mochi Original Klasik | `mochi_original_klasik.svg` |
| Mochi Original Premium Wijen | `mochi_original_wijen.svg` |
| Mochi Coklat Lumer | `mochi_coklat_lumer.svg` |
| Mochi Coklat Almond | `mochi_coklat_almond.svg` |
| Mochi Strawberry Fresh | `mochi_strawberry_fresh.svg` |
| Mochi Strawberry Cream Cheese | `mochi_strawberry_cheese.svg` |
| Mochi Matcha Premium | `mochi_matcha_premium.svg` |
| Mochi Matcha Red Bean | `mochi_matcha_redbean.svg` |

**Cara paling mudah:** buka Admin → Kelola Produk → Edit produk → pilih file foto pada kolom Gambar → Simpan Produk. Sistem menyimpan file upload ke `public/uploads/` dan memperbarui nama file pada database.

## Pembaruan: Promo & perbaikan keranjang

- **Admin → Kelola Promo** (`?route=kelola_promo`, menu samping): buat/edit/nonaktifkan/hapus promo
  (kode promo opsional, diskon persen atau nominal, minimum belanja, maksimum potongan, periode, gambar).
- **Pelanggan**: promo yang sedang aktif tampil di halaman Promo, Keranjang, dan Checkout.
  Promo bisa dipilih dari daftar atau diketik kodenya. Diskon dihitung ulang di server saat pesanan dibuat
  dan tercatat pada pesanan (`diskon`, `promo_id`, `nama_promo`).
- **Database**: tabel `promo` dan kolom diskon di `pesanan` dibuat/disesuaikan **otomatis** saat halaman Promo,
  Keranjang, atau Kelola Promo pertama kali dibuka. Skema lama dari `db_mochi_erp.sql`
  (`tipe_diskon`, `berlaku_hingga`) ikut dikonversi tanpa menghapus data. Akun database perlu izin CREATE/ALTER.
  Import manual (opsional): `database/migration_add_testimonials_promos.sql`.
- **Perbaikan**: tombol Hapus di keranjang kini benar-benar menghapus item; tombol − / + jumlah ikut berfungsi.


## Hak Akses (RBAC)
| Peran | Akses |
|---|---|
| owner | Semua fitur; eksklusif: Keuangan & Jurnal, Kelola Promo, Pengguna |
| staff | Produk, Kategori, Stok, Mutasi Stok, Pesanan, Profil sendiri. Ditolak ke Keuangan, Promo, Pengguna |
| pelanggan | Katalog, testimoni, promo, wishlist, keranjang/checkout, pesanan & akun sendiri |

Kolom `pengguna.peran` = ENUM('owner','staff','pelanggan','kasir') (`kasir` disiapkan untuk tahap berikutnya). Database lama: jalankan `database/migration_rbac_owner_staff.sql` sekali. Pengecekan peran dilakukan di menu (`header.php`), router (`public/index.php`), dan tiap controller (`require_owner()` / `require_internal()` di `config/app.php`).

## Katalog, Detail Produk & Ulasan
- Katalog (`?route=catalog`) mendukung filter kategori, pencarian nama, dan sorting (`kategori`, `q`, `sort`) yang bisa dikombinasikan; terbuka untuk semua pengunjung.
- Detail produk: `?route=catalog&action=detail&id=ID` (guest, pelanggan, staff, owner). Guest diarahkan ke login saat menekan Keranjang/Wishlist; staff/owner melihat mode pratinjau.
- Daya tahan & saran penyajian diisi di **Kelola Produk** (owner/staff).
- Database lama: jalankan `database/migration_katalog_detail_ulasan.sql` sekali.
