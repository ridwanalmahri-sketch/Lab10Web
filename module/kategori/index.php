<?php
$pesanFlash = $_SESSION["pesan"] ?? "";
unset($_SESSION["pesan"]);

try {
    $db = new Database();
    $daftar = $db->getAllKategori();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $daftar = [];
    $pesanFlash = "Gagal mengambil data dari database.";
}
?>
<h2>Daftar Kategori</h2>
<?php if ($pesanFlash !== ""): ?>
    <div class="pesan"><?= htmlspecialchars($pesanFlash, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<<<<<<< HEAD
<?php if (Auth::check()): ?>
<a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>
<?php endif; ?>
=======
<a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>
>>>>>>> 5f0bdaa823cc7b22c3929a3dda0733a85b41c71d
<br><br>
<table class="data">
    <tr><th>No</th><th>Nama Kategori</th><th>Aksi</th></tr>
    <?php if (count($daftar) === 0): ?>
        <tr><td colspan="3">Belum ada kategori.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
<<<<<<< HEAD
        <td><?php if (Auth::check()): ?><a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$row["id"] ?>">Ubah</a><?php else: ?>-<?php endif; ?></td>
=======
        <td><a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$row["id"] ?>">Ubah</a></td>
>>>>>>> 5f0bdaa823cc7b22c3929a3dda0733a85b41c71d
    </tr>
    <?php endforeach; ?>
</table>
