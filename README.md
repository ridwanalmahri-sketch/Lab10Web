# Lab10Web - PHP OOP dan Framework Modular

## Deskripsi
Aplikasi PHP OOP dengan class library (Form, Database), struktur modular
(class, module, template), front controller `index.php`, routing whitelist,
dan URL rewrite `.htaccess`. Contoh CRUD: modul **artikel**.

## Kebutuhan
- XAMPP/Laragon (PHP 7.4+, Apache dengan mod_rewrite, MySQL/MariaDB)
- Browser, Visual Studio Code

## Instalasi
1. Salin folder `lab10_php_oop` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, lalu import `database.sql` (instalasi baru). Jika database `latihan_oop` versi lama sudah ada dan datanya ingin dipertahankan, jalankan `database_update.sql` satu kali.
4. Sesuaikan `config.php` bila perlu.
5. Buka `http://localhost/lab10_php_oop/artikel/index`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php
├── database.sql
├── database_update.sql   (untuk database lama)
├── mobil.php, latihan1_mahasiswa.php, produk.php
├── form_input.php, form_user.php, test_koneksi.php
├── JAWABAN_PERTANYAAN.md
├── class/    (Form.php, Database.php)
├── module/artikel/  (index, tambah, ubah, hapus, _opsi)
├── module/kategori/ (index, tambah, ubah)
└── template/ (header, sidebar, footer)
```

## Daftar Route
| URL | Fungsi |
|---|---|
| /lab10_php_oop/artikel/index | Daftar artikel |
| /lab10_php_oop/artikel/tambah | Tambah artikel |
| /lab10_php_oop/artikel/ubah?id=N | Ubah artikel |
| /lab10_php_oop/artikel/hapus (POST) | Hapus artikel |
| /lab10_php_oop/kategori/index | Daftar kategori |
| /lab10_php_oop/kategori/tambah | Tambah kategori |
| /lab10_php_oop/kategori/ubah?id=N | Ubah kategori |
| selain itu | 404 |

## Pengujian
1. Buka daftar artikel, pastikan data tampil.
2. Tambah artikel (coba juga dengan tanda kutip ' dan ").
3. Ubah dan hapus artikel.
4. Buka /lab10_php_oop/admin/rahasia, harus muncul 404.
5. Buka /lab10_php_oop/produk.php (class Produk).
6. Tambah artikel dengan semua field (judul, kategori, status, tag, isi). Kosongkan judul lalu kirim: pesan kesalahan muncul dan data lain tidak hilang.
7. Uji kategori: tambah, ubah, dan coba nama kategori yang sama (harus ditolak).

## Kendala dan Solusi
| Kendala | Solusi |
|---|---|
| Muncul "Not Found" dari Apache pada semua halaman | Nama folder salah (`lab10_php.oop`). Diganti menjadi `lab10_php_oop` sesuai path di `.htaccess` dan link. |
| (isi kendala lain yang Anda alami sendiri) | (isi solusinya) |
