<?php
$title = "Manajemen Mapel";
ob_start();
?>
<form action="<?= BASE_URL ?>/mapel/insert" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Nama mapel : </label>
        <input type="text" name="nama_mapel" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kode Mapel : </label>
        <input type="text" name="kode_mapel" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Tambah Data</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . "/../layouts/main.php";
?>