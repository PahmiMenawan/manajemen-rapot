<?php
$title = "Manajemen Kelas";
ob_start();
?>
<form action="<?= BASE_URL ?>/kelas/insert" method="post">
    <div class="mb-3">
        <label class="form-label">Nama Kelas : </label>
        <input type="text" name="nama_kelas" class="form-control" value="<?= $kelas['nama_kelas'] ?>" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Tambah Data</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . "/../layouts/main.php";
?>