<?php
$title = "Manajemen Mapel";
ob_start();
?>

<form action="<?= BASE_URL ?>/mapel/update" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id_mapel" class="form-control" value="<?= $mapel['id_mapel'] ?>" required>
    <div class="mb-3">
        <label class="form-label">Nama mapel : </label>
        <input type="text" name="nama_mapel" class="form-control" value="<?= $mapel['nama_mapel'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kode Mapel : </label>
        <input type="text" name="kode_mapel" class="form-control" value="<?= $mapel['kode_mapel'] ?>" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Edit Data</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . "/../layouts/main.php";
?>