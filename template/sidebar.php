<nav>
<<<<<<< HEAD
<?php if (Auth::check()): ?>
    <a href="/lab10_php_oop/dashboard/index">Dashboard</a>
    <a href="/lab10_php_oop/profil/index">Profil</a>
    <hr>
=======
>>>>>>> 5f0bdaa823cc7b22c3929a3dda0733a85b41c71d
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
    <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
    <hr>
    <a href="/lab10_php_oop/kategori/index">Daftar Kategori</a>
    <a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>
<<<<<<< HEAD
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
        <hr>
        <a href="/lab10_php_oop/admin/kelola">Kelola Pengguna</a>
    <?php endif; ?>
    <hr>
    <a href="/lab10_php_oop/auth/logout">Logout</a>
<?php else: ?>
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
    <a href="/lab10_php_oop/kategori/index">Daftar Kategori</a>
    <hr>
    <a href="/lab10_php_oop/auth/login">Login</a>
    <a href="/lab10_php_oop/auth/register">Registrasi</a>
<?php endif; ?>
=======
>>>>>>> 5f0bdaa823cc7b22c3929a3dda0733a85b41c71d
</nav>
