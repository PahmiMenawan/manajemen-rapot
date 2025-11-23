<?php
$title = "Manajemen Penilaian";

ob_start();
?>
<form action="<?= BASE_URL ?>/penilaian/update" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <input type="hidden" name="id_penilaian" value="<?= $penilaian['id_penilaian'] ?>">
        <input type="hidden" name="id_siswa" value="<?= $penilaian['id_siswa'] ?>">
        <input type="hidden" name="id_mapel" value="<?= $penilaian['id_mapel'] ?>">

        <div class="mb-3">
            <label class="form-label">Nilai Tugas : </label>
            <input type="number" name="nilai_tugas" class="form-control" value="<?= $penilaian['nilai_tugas'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nilai UTS : </label>
            <input type="number" name="nilai_uts" class="form-control" value="<?= $penilaian['nilai_uts'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nilai UAS : </label>
            <input type="number" name="nilai_uas" class="form-control" value="<?= $penilaian['nilai_uas'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Edit Data</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . "/../layouts/main.php";
?>