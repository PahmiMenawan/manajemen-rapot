<?php
$title = "Manajemen Penilaian";

ob_start();
?>
<form action="<?= BASE_URL ?>/penilaian/insert" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Siswa : </label>
        <select class="form-select" name="id_siswa" id="" required>
            <option value="" hidden>Nama Siswa</option>
            <?php foreach ($siswa as $s): ?>
                <option value="<?= $s['id_siswa'] ?>"><?= $s['nama_siswa'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Nilai Untuk Mapel : </label>
        <select class="form-select" name="id_mapel" id="" required>
            <option value="" hidden>Nama Mapel</option>
            <?php foreach ($mapel as $m): ?>
                <option value="<?= $m['id_mapel'] ?>"><?= $m['kode_mapel'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php if ($_SESSION['role'] === "ADMIN"): ?>
        <div class="mb-3">
            <label class="form-label">Id Guru : </label>
            <input type="number" name="id_guru" class="form-control" required>
        </div>
    <?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Nilai Tugas : </label>
        <input type="number" name="nilai_tugas" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nilai UTS : </label>
        <input type="number" name="nilai_uts" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nilai UAS : </label>
        <input type="number" name="nilai_uas" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Tambah Data</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . "/../layouts/main.php";
?>