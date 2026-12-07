# Lab10Web - PHP OOP, Framework Modular, dan Autentikasi

Praktikum 10 dan 11 Pemrograman Web: PHP OOP, class library (Form dan Database), struktur aplikasi modular, front controller, routing whitelist, URL rewrite `.htaccess`, serta autentikasi (registrasi, login, logout, session, dan hak akses role).

- **Nama: M.Ridwan Al Mahri**
- **NIM: 312510157**
- **Kelas: I251B**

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

<img width="1919" height="431" alt="image" src="https://github.com/user-attachments/assets/02499676-93a2-4a60-afa8-0c7c822dbbb6" />

**Latihan 1: class Mahasiswa** - `http://localhost/lab10_php_oop/latihan1_mahasiswa.php`

Tiga object dibuat dengan data berbeda. Setelah program studi Andi diubah, Budi dan Citra tidak berubah, membuktikan object bersifat independen.

<img width="1912" height="617" alt="image" src="https://github.com/user-attachments/assets/e10bfebf-64ab-4fc8-b557-be53d2ef25b8" />

### 2. Class Form

**Kode class Form** - `class/Form.php`

<img width="1919" height="426" alt="image" src="https://github.com/user-attachments/assets/50c62238-4952-47f3-bc45-c0bde180e814" />

**Penggunaan Form** - `http://localhost/lab10_php_oop/form_input.php`

Semua tipe input tampil: text, password, date, radio, select, checkbox, dan textarea.

<img width="1919" height="422" alt="image" src="https://github.com/user-attachments/assets/2291b477-852c-4405-bf5f-490191cdd232" />

**Hasil pengiriman data (checkbox lebih dari satu nilai)**

<img width="1919" height="219" alt="image" src="https://github.com/user-attachments/assets/efd801fe-ef60-4432-80a2-9320d586df32" />

### 3. Class Database

**Koneksi Database** - `http://localhost/lab10_php_oop/test_koneksi.php`

<img width="1919" height="139" alt="image" src="https://github.com/user-attachments/assets/04d012fe-764f-49fb-b1b3-759f664ec3a6" />

**Insert user dengan prepared statement** - `http://localhost/lab10_php_oop/form_user.php`

<img width="1919" height="304" alt="image" src="https://github.com/user-attachments/assets/b9e5ff21-3293-4977-8c46-be1e1d1d625e" />

### 4. Struktur Direktori, Template, dan Routing

**Struktur direktori project di VS Code**

<img width="998" height="892" alt="image" src="https://github.com/user-attachments/assets/d2e85c9f-3413-4ed5-9df3-b16c56f3417f" />

**Template (header, sidebar, footer)**

<img width="1919" height="102" alt="image" src="https://github.com/user-attachments/assets/8f902747-c2b6-4419-8713-1054705720a4" />

**Routing** - `index.php` dengan whitelist route

<img width="1662" height="328" alt="image" src="https://github.com/user-attachments/assets/40e7ee7a-ab42-4cb9-b725-059555815ac5" />

**URL rewrite** - `http://localhost/lab10_php_oop/artikel/index` terbuka tanpa `index.php`

<img width="1918" height="885" alt="image" src="https://github.com/user-attachments/assets/635e591d-365f-4ef6-a97d-9d694a003f25" />

### 5. Hasil Pengujian CRUD Artikel

**Daftar artikel (Read)**

<img width="1919" height="897" alt="image" src="https://github.com/user-attachments/assets/63781944-a53e-4551-a535-b815f7694ee8" />

**Tambah artikel (Create)**

<img width="1918" height="878" alt="image" src="https://github.com/user-attachments/assets/c8104355-83ed-45ed-b674-2505abdd8380" />

**Validasi server-side: pesan kesalahan tampil dan data input tidak hilang**

<img width="1918" height="880" alt="image" src="https://github.com/user-attachments/assets/9278a28f-1999-47b4-9a25-879a555a1d74" />

**Ubah artikel (Update)**

<img width="1919" height="880" alt="image" src="https://github.com/user-attachments/assets/f96a05d9-961a-4f98-b838-414df08b5c11" />

**Hapus artikel (Delete)**

<img width="1919" height="879" alt="image" src="https://github.com/user-attachments/assets/25899343-0e42-42c6-8571-b5e487156b29" />


### 6. Latihan Pengayaan

**A. Class Produk** - `http://localhost/lab10_php_oop/produk.php`

<img width="1918" height="539" alt="image" src="https://github.com/user-attachments/assets/3b6040a2-9574-45ee-b5f7-9dca3b84b127" />


### 7. Praktikum 11: Autentikasi

**Struktur direktori Praktikum 11 (Auth.php, module/auth, module/dashboard)**

![Struktur Praktikum 11](screenshots/24-struktur-praktikum11.png)

**Registrasi** - `http://localhost/lab10_php_oop/auth/register`

<img width="1919" height="884" alt="image" src="https://github.com/user-attachments/assets/8e22f779-62a4-44bc-9d44-641a33b28106" />

**Validasi registrasi (password kurang dari 8 karakter, email sudah terdaftar)**

<img width="1918" height="887" alt="image" src="https://github.com/user-attachments/assets/6a6fc32a-f80f-41f7-9799-1a8e0fdc9ad5" />

**Password tersimpan sebagai hash di tabel users (phpMyAdmin)**

<img width="1345" height="130" alt="image" src="https://github.com/user-attachments/assets/08fc7633-f21f-42ca-872f-c08157159342" />

**Login gagal (pesan umum)**

<img width="1919" height="878" alt="image" src="https://github.com/user-attachments/assets/058c4dc3-34f4-4f4f-9a28-e2cea433f037" />

**Login berhasil dan dashboard**

<img width="1919" height="882" alt="image" src="https://github.com/user-attachments/assets/3f996fa0-aa93-448a-bccc-b5832083bf6e" />

**Halaman profil**

<img width="1919" height="880" alt="image" src="https://github.com/user-attachments/assets/904c0128-46a7-461e-a674-62b72192ecdf" />


**Pengujian role: user biasa ditolak (403)**

<img width="1919" height="873" alt="image" src="https://github.com/user-attachments/assets/84acbf17-b3c0-4bed-9483-3fa711df4727" />

### 8. Halaman 404

Route yang tidak terdaftar, contoh `http://localhost/lab10_php_oop/admin/rahasia`, menampilkan 404 dengan template tetap tampil.

<img width="1919" height="873" alt="image" src="https://github.com/user-attachments/assets/b6521c14-00ce-4aa2-ab90-3c19784d557c" />

## Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| Semua halaman menampilkan "Not Found" dari Apache | Nama folder project salah (`lab10_php.oop`, memakai titik). Folder diganti namanya menjadi `lab10_php_oop` agar sesuai dengan path di `.htaccess` dan link aplikasi. |
| `headers already sent` saat redirect dari dalam modul | `session_start()` diletakkan paling awal di `index.php` dan ditambahkan `ob_start()` agar `header()` masih bisa dipakai setelah template dimuat. |
| (tulis kendala lain yang Anda alami) | (tulis solusi yang Anda lakukan) |

<img width="1906" height="891" alt="image" src="https://github.com/user-attachments/assets/bc93f3e8-d97f-4747-a2b4-859219e5ef87" />
