<?php
$title = "Manajemen Guru";
ob_start();
?>
<form action="<?= BASE_URL ?>/guru/insert" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">NIP : </label>
        <input type="number" name="nip" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nama guru : </label>
        <input type="text" name="nama_guru" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Gender : </label>
        <select class="form-select" name="gender" id="">
            <option value="LAKI-LAKI">LAKI-LAKI</option>
            <option value="PEREMPUAN">PEREMPUAN</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Pas Foto : </label>
        <input type="file" name="pas_foto" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email : </label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Kelas : </label>
        <select class="form-select" name="id_kelas" id="" required>
            <option value="" hidden>Pilih kelas</option>
            <?php foreach ($kelas as $k): ?>
                <option value="<?= $k['id_kelas'] ?>"><?= $k['nama_kelas'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary w-100">Tambah Data</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . "/../layouts/main.php";
?>