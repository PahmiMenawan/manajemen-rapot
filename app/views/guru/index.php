<?php
$title = "Manajemen Guru";
ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold m-0">Guru</h2>
    <a href="<?= BASE_URL ?>/guru/store" class="btn btn-primary btn-sm">+ Add Guru</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/guru" method="get">
            <div class="input-group mb-3">
                <input type="text" class="form-control" name="search" placeholder="Search by name"
                    value="<?= $_GET['search'] ?? '' ?>">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </div>
        </form>
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Id Kelas</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($gurus as $g): ?>
                    <tr>
                        <td><?= $g['nip'] ?></td>
                        <td><?= $g['nama_guru'] ?></td>
                        <td><?= $g['gender'] ?></td>
                        <td><?= $g['email'] ?></td>
                        <td><?= $g['id_kelas'] ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/guru/edit/<?= $g['id_guru'] ?>" class="btn btn-sm btn-warning">
                                Edit
                            </a>
                            <a href="<?= BASE_URL ?>/guru/delete/<?= $g['id_guru'] ?>" class="btn btn-sm btn-danger">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <nav>

            <ul class="pagination">

                <li class="page-item <?= ($currentPage <= 1 ? 'disabled' : '') ?>">
                    <a class="page-link" href="?page=<?= $currentPage - 1 ?>">&laquo;</a>
                </li>

                <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                    <li class="page-item <?= ($i == $currentPage ? 'active' : '') ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($currentPage >= $totalPages ? 'disabled' : '') ?>">
                    <a class="page-link" href="?page=<?= $currentPage + 1 ?>">&raquo;</a>
                </li>

            </ul>
        </nav>
    </div>
</div>

</div>
<?php
$content = ob_get_clean();
include __DIR__ . "/../layouts/main.php";
?>