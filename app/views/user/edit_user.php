<?php
$title = "User Management";

ob_start();
?>


<form action="<?= BASE_URL ?>/user/update" method="post">
    <input type="hidden" name="id_user" value="<?= $user['id_user'] ?>">
    <div class="mb-3">
        <label class="form-label">Username : </label>
        <input type="text" name="username" class="form-control" value="<?= $user['username'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Password : </label>
        <input type="text" name="password" class="form-control">
    </div>

    <div id="group-guru" style="display:none;">
        <label>Guru</label>
        <select name="id_guru" class="form-select">
            <?php foreach ($gurus as $guru): ?>
                <option value="<?= $guru['id_guru'] ?>"
                    <?= $guru['id_guru'] == $user['id_guru'] ? 'selected' : '' ?>>
                    <?= $guru['nama_guru'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Role</label><br>

        <label>
            <input type="radio" name="role" value="ADMIN"
                <?= $user['role'] === "ADMIN" ? "checked" : "" ?>>

            Admin
        </label>

        <label class="ms-3">
            <input type="radio" name="role" value="GURU"
                <?= $user['role'] === "GURU" ? "checked" : "" ?>>
            Guru
        </label>
    </div>


    <button type="submit" class="btn btn-primary w-100">Tambah Data</button>
</form>
<script>
    document.querySelectorAll("input[name='role']").forEach(r => {
        r.addEventListener("change", function() {
            if (this.value === "GURU") {
                document.getElementById("group-guru").style.display = "block";
            } else {
                document.getElementById("group-guru").style.display = "none";
            }
        });
    });
</script>
<?php
$content = ob_get_clean();
include __DIR__ . "/../layouts/main.php";
?>