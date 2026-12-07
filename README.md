<<<<<<< HEAD
# Lab10Web - PHP OOP, Framework Modular, dan Autentikasi

Praktikum 10 dan 11 Pemrograman Web: PHP OOP, class library (Form dan Database), struktur aplikasi modular, front controller, routing whitelist, URL rewrite `.htaccess`, serta autentikasi (registrasi, login, logout, session, dan hak akses role).

- **Nama:** M.Ridwan Al Mahri
- **NIM:** 312510157
- **Kelas:** I251B

## Deskripsi Project

Aplikasi ini menerapkan konsep OOP pada PHP. Class `Form` menghasilkan elemen form secara dinamis, dan class `Database` mengelola koneksi serta operasi data dengan prepared statement. Aplikasi disusun secara modular dengan direktori `class`, `module`, dan `template`. Semua request masuk lewat `index.php` (front controller), dicocokkan dengan whitelist route, lalu `.htaccess` membuat URL tidak perlu menuliskan `index.php`.

Contoh CRUD yang dibuat: modul **artikel** (judul, kategori, status, tag, isi) dan modul **kategori**.

Praktikum 11 menambahkan class `Auth`, modul `auth` (register, login, logout), `dashboard`, `profil`, dan `admin`, serta memperluas `Database`. Halaman tambah, ubah, dan hapus data hanya bisa diakses setelah login, dan route `admin/kelola` hanya untuk role admin.

## Kebutuhan Perangkat

- XAMPP atau Laragon (PHP 7.4+, Apache dengan `mod_rewrite`, MySQL/MariaDB)
- Browser
- Visual Studio Code
- Git

## Instalasi

1. Salin folder `lab10_php_oop` ke `C:\xampp\htdocs\` (XAMPP) atau `C:\laragon\www\` (Laragon). Nama folder harus persis `lab10_php_oop`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Aktifkan `mod_rewrite` dan `.htaccess` di `C:\xampp\apache\conf\httpd.conf`:
   - Pastikan baris `LoadModule rewrite_module modules/mod_rewrite.so` tidak diawali tanda `#`.
   - Pada blok `<Directory "C:/xampp/htdocs">` ubah `AllowOverride None` menjadi `AllowOverride All`.
   - Restart Apache.
4. Siapkan database (lihat bagian berikutnya).
5. Buka `http://localhost/lab10_php_oop/artikel/index`.

## Konfigurasi Database

1. Buka phpMyAdmin (`http://localhost/phpmyadmin`).
2. Import `database.sql` untuk instalasi baru. File ini membuat database `latihan_oop` beserta tabel `users`, `kategori`, dan `artikel`, lengkap dengan data contoh.
3. Jika database `latihan_oop` versi lama sudah ada dan datanya ingin dipertahankan, import `database_update.sql` satu kali saja.
4. Untuk Praktikum 11, jalankan `database_praktikum11.sql` satu kali. File ini menambahkan kolom `password_hash` dan `role` pada tabel `users`. Akun uji lama (tanpa hash) dihapus.
5. Sesuaikan `config.php` bila perlu:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

## Struktur Folder

=======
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
>>>>>>> 5f0bdaa823cc7b22c3929a3dda0733a85b41c71d
```
lab10_php_oop/
├── .htaccess
├── config.php
<<<<<<< HEAD
├── index.php                 (front controller dan router)
├── database.sql
├── database_update.sql
├── database_praktikum11.sql
├── mobil.php                 (class Mobil)
├── latihan1_mahasiswa.php    (Latihan 1)
├── produk.php                (Latihan Pengayaan A)
├── form_input.php            (Form dinamis, Latihan 2)
├── test_koneksi.php          (uji koneksi Database)
├── form_user.php             (integrasi Form dan Database)
├── JAWABAN_PERTANYAAN.md
├── JAWABAN_PRAKTIKUM_11.md
├── LANGKAH_PENGERJAAN.md
├── class/
│   ├── Form.php
│   ├── Database.php
│   └── Auth.php              (Praktikum 11)
├── module/
│   ├── artikel/              (index, tambah, ubah, hapus, _opsi)
│   ├── kategori/             (index, tambah, ubah)
│   ├── auth/                 (register, login, logout)
│   ├── dashboard/            (index)
│   ├── profil/               (index)
│   └── admin/                (kelola)
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Daftar Route

| URL | Fungsi |
|---|---|
| `/lab10_php_oop/artikel/index` | Daftar artikel |
| `/lab10_php_oop/artikel/tambah` | Tambah artikel |
| `/lab10_php_oop/artikel/ubah?id=N` | Ubah artikel |
| `/lab10_php_oop/artikel/hapus` (POST) | Hapus artikel |
| `/lab10_php_oop/kategori/index` | Daftar kategori |
| `/lab10_php_oop/kategori/tambah` | Tambah kategori |
| `/lab10_php_oop/kategori/ubah?id=N` | Ubah kategori |
| `/lab10_php_oop/auth/register` | Registrasi pengguna |
| `/lab10_php_oop/auth/login` | Login |
| `/lab10_php_oop/auth/logout` | Logout |
| `/lab10_php_oop/dashboard/index` | Dashboard (wajib login) |
| `/lab10_php_oop/profil/index` | Profil (wajib login) |
| `/lab10_php_oop/admin/kelola` | Kelola pengguna (khusus admin) |
| route lain | Halaman 404 |

Route yang wajib login: `dashboard/index`, `profil/index`, `artikel/tambah`, `artikel/ubah`, `artikel/hapus`, `kategori/tambah`, `kategori/ubah`.

## Skema Tabel users (Praktikum 11)

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT AUTO_INCREMENT | Primary key |
| nama | VARCHAR(100) | Nama pengguna |
| email | VARCHAR(120) | UNIQUE |
| password_hash | VARCHAR(255) | Hasil `password_hash()` |
| role | VARCHAR(20) | Default `user` |

## Akun Uji

| Email | Role | Password |
|---|---|---|
| admin@example.com | admin | (dibuat sendiri saat registrasi, tidak dicantumkan) |
| (akun user biasa) | user | (dibuat sendiri saat registrasi, tidak dicantumkan) |

Role admin diatur lewat phpMyAdmin: `UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';` Form registrasi tidak menyediakan pilihan role.

## Alur Kerja Aplikasi

```
Browser
   | Request: /artikel/tambah
   v
Apache + .htaccess
   v
index.php (Front Controller / Router)
   +--> Memuat class library
   +--> Memilih route artikel/tambah (whitelist)
   +--> template/header.php
   +--> module/artikel/tambah.php
   |        +--> Form.php
   |        +--> Database.php
   +--> template/footer.php
   v
Response HTML ke Browser
```

## Langkah Pengujian dan Hasil

### 1. Class dan Object

**Class Mobil** - `http://localhost/lab10_php_oop/mobil.php`

![Class Mobil](screenshots/01-class-mobil.png)

**Latihan 1: class Mahasiswa** - `http://localhost/lab10_php_oop/latihan1_mahasiswa.php`

Tiga object dibuat dengan data berbeda. Setelah program studi Andi diubah, Budi dan Citra tidak berubah, membuktikan object bersifat independen.

![Class Mahasiswa](screenshots/02-latihan1-mahasiswa.png)

### 2. Class Form

**Kode class Form** - `class/Form.php`

![Kode class Form](screenshots/03-class-form-kode.png)

**Penggunaan Form** - `http://localhost/lab10_php_oop/form_input.php`

Semua tipe input tampil: text, password, date, radio, select, checkbox, dan textarea.

![Penggunaan Form](screenshots/04-penggunaan-form.png)

**Hasil pengiriman data (checkbox lebih dari satu nilai)**

![Hasil POST Form](screenshots/05-form-hasil-post.png)

### 3. Class Database

**Koneksi Database** - `http://localhost/lab10_php_oop/test_koneksi.php`

![Koneksi database berhasil](screenshots/06-koneksi-database.png)

**Insert user dengan prepared statement** - `http://localhost/lab10_php_oop/form_user.php`

![Form user dan pesan berhasil](screenshots/07-form-user.png)

**Data tersimpan di tabel users (phpMyAdmin)**

![Tabel users](screenshots/08-tabel-users.png)

### 4. Struktur Direktori, Template, dan Routing

**Struktur direktori project di VS Code**

![Struktur direktori](screenshots/09-struktur-direktori.png)

**Template (header, sidebar, footer)**

![Template](screenshots/10-template.png)

**Routing** - `index.php` dengan whitelist route

![Kode router](screenshots/11-routing-kode.png)

**URL rewrite** - `http://localhost/lab10_php_oop/artikel/index` terbuka tanpa `index.php`

![URL rewrite](screenshots/12-url-rewrite.png)

### 5. Hasil Pengujian CRUD Artikel

**Daftar artikel (Read)**

![Daftar artikel](screenshots/13-artikel-index.png)

**Tambah artikel (Create)**

![Tambah artikel](screenshots/14-artikel-tambah.png)

**Validasi server-side: pesan kesalahan tampil dan data input tidak hilang**

![Validasi artikel](screenshots/15-artikel-validasi.png)

**Ubah artikel (Update)**

![Ubah artikel](screenshots/16-artikel-ubah.png)

**Hapus artikel (Delete)**

![Hapus artikel](screenshots/17-artikel-hapus.png)

**Uji tanda kutip dan karakter khusus (prepared statement)**

![Karakter khusus](screenshots/18-artikel-karakter-khusus.png)

### 6. Latihan Pengayaan

**A. Class Produk** - `http://localhost/lab10_php_oop/produk.php`

![Class Produk](screenshots/19-class-produk.png)

**D. Modul kategori** - daftar, tambah, dan ubah

![Daftar kategori](screenshots/20-kategori-index.png)

![Tambah dan ubah kategori](screenshots/21-kategori-tambah-ubah.png)

**Menu kategori pada sidebar**

![Sidebar kategori](screenshots/22-sidebar-kategori.png)

### 7. Praktikum 11: Autentikasi

**Struktur direktori Praktikum 11 (Auth.php, module/auth, module/dashboard)**

![Struktur Praktikum 11](screenshots/24-struktur-praktikum11.png)

**Registrasi** - `http://localhost/lab10_php_oop/auth/register`

![Form registrasi](screenshots/25-registrasi.png)

**Validasi registrasi (password kurang dari 8 karakter, email sudah terdaftar)**

![Validasi registrasi](screenshots/26-registrasi-validasi.png)

**Password tersimpan sebagai hash di tabel users (phpMyAdmin)**

![Hash password](screenshots/27-hash-password.png)

**Login gagal (pesan umum)**

![Login gagal](screenshots/28-login-gagal.png)

**Login berhasil dan dashboard**

![Dashboard](screenshots/29-dashboard.png)

**Sidebar setelah login**

![Sidebar login](screenshots/30-sidebar-login.png)

**Halaman profil**

![Profil](screenshots/31-profil.png)

**Logout**

![Logout](screenshots/32-logout.png)

**Akses dashboard tanpa login (dialihkan ke halaman login)**

![Akses tanpa login](screenshots/33-akses-tanpa-login.png)

**Pengujian role: admin membuka kelola pengguna**

![Admin kelola](screenshots/34-admin-kelola.png)

**Pengujian role: user biasa ditolak (403)**

![Role 403](screenshots/35-role-403.png)

### 8. Halaman 404

Route yang tidak terdaftar, contoh `http://localhost/lab10_php_oop/admin/rahasia`, menampilkan 404 dengan template tetap tampil.

![Halaman 404](screenshots/23-halaman-404.png)

## Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| Semua halaman menampilkan "Not Found" dari Apache | Nama folder project salah (`lab10_php.oop`, memakai titik). Folder diganti namanya menjadi `lab10_php_oop` agar sesuai dengan path di `.htaccess` dan link aplikasi. |
| `headers already sent` saat redirect dari dalam modul | `session_start()` diletakkan paling awal di `index.php` dan ditambahkan `ob_start()` agar `header()` masih bisa dipakai setelah template dimuat. |
| (tulis kendala lain yang Anda alami) | (tulis solusi yang Anda lakukan) |

## Jawaban Pertanyaan Pemahaman

Jawaban pertanyaan pemahaman Praktikum 10 ada di [JAWABAN_PERTANYAAN.md](JAWABAN_PERTANYAAN.md) dan Praktikum 11 di [JAWABAN_PRAKTIKUM_11.md](JAWABAN_PRAKTIKUM_11.md). Urutan pengerjaan lengkap ada di [LANGKAH_PENGERJAAN.md](LANGKAH_PENGERJAAN.md).
=======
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

>>>>>>> 5f0bdaa823cc7b22c3929a3dda0733a85b41c71d
