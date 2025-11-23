<?php
$title = "Manajemen Siswa";

ob_start();
?>

<form action="<?= BASE_URL ?>/siswa/update" method="post" enctype="multipart/form-data">

    <input type="hidden" name="id_siswa" value="<?= $siswa['id_siswa'] ?>">

    <div class="mb-3">
        <label class="form-label">NIS : </label>
        <input type="text" name="nis" class="form-control" value="<?= $siswa['nis'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Siswa : </label>
        <input type="text" name="nama_siswa" class="form-control" value="<?= $siswa['nama_siswa'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Gender : </label>
        <select class="form-select" name="gender">
            <option value="LAKI-LAKI" <?= $siswa['gender'] === "LAKI-LAKI" ? "selected" : "" ?>>LAKI-LAKI</option>
            <option value="PEREMPUAN" <?= $siswa['gender'] === "PEREMPUAN" ? "selected" : "" ?>>PEREMPUAN</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Lahir : </label>
        <input type="date" name="tanggal_lahir" class="form-control" value="<?= $siswa['tanggal_lahir'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email : </label>
        <input type="text" name="email" class="form-control" value="<?= $siswa['email'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nomor Hp : </label>
        <input type="number" name="no_hp" class="form-control" value="<?= $siswa['no_hp'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Pas Foto : </label>
        <input type="file" name="pas_foto" class="form-control">

        <div class="mt-2">
            <img src="<?= BASE_URL . $siswa['foto'] ?>" width="100" />
        </div>

        <input type="hidden" name="foto_lama" value="<?= $siswa['foto'] ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Kelas : </label>
        <select class="form-select" name="id_kelas" required>
            <?php foreach ($kelas as $k): ?>
                <option value="<?= $k['id_kelas'] ?>"
                    <?= $k['id_kelas'] == $siswa['id_kelas'] ? "selected" : "" ?>>
                    <?= $k['nama_kelas'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary w-100">Edit Data</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . "/../layouts/main.php";
?>