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

***1*** ```http://localhost/lab10_php_oop/produk.php```
<img width="1919" height="597" alt="image" src="https://github.com/user-attachments/assets/17ea6418-0fe4-4e38-9e13-c91f663814b3" />

***3***```http://localhost/lab10_php_oop/artikel/index```
<img width="1919" height="896" alt="image" src="https://github.com/user-attachments/assets/05925247-7aa6-4fb8-b48a-8aa16d631448" />

***4***```http://localhost/lab10_php_oop/artikel/tambah```
<img width="1919" height="901" alt="image" src="https://github.com/user-attachments/assets/96faba86-9d06-41e6-96af-50209caf8ac9" />

***5***```http://localhost/lab10_php_oop/artikel/ubah?id=1```
<img width="1919" height="891" alt="image" src="https://github.com/user-attachments/assets/e1c31a5b-a0ae-493f-b925-c8c07434e96a" />

***6***```http://localhost/lab10_php_oop/kategori/index```
<img width="1918" height="890" alt="image" src="https://github.com/user-attachments/assets/b94566e5-8bc8-47b0-a600-cc5cf56ba7a2" />

***7***```http://localhost/lab10_php_oop/kategori/tambah```
<img width="1919" height="892" alt="image" src="https://github.com/user-attachments/assets/522a7d71-ef24-4ddb-afdb-718e77e3fc27" />

***8***```http://localhost/lab10_php_oop/kategori/ubah?id=1```
<img width="1913" height="891" alt="image" src="https://github.com/user-attachments/assets/897aeb0f-3f31-4a51-86e5-5062b4d574cf" />

***9***```http://localhost/lab10_php_oop/admin/rahasia```
<img width="1906" height="891" alt="image" src="https://github.com/user-attachments/assets/bc93f3e8-d97f-4747-a2b4-859219e5ef87" />

