<?php
$title = "User Management";

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold m-0">User</h2>
    <a href="<?= BASE_URL ?>/user/store" class="btn btn-primary btn-sm">+ Add user</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/user" method="get">
            <div class="input-group mb-3">
                <input type="text" class="form-control" name="search" placeholder="Search by name"
                    value="<?= $_GET['search'] ?? '' ?>">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </div>
        </form>

        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Username</th>
                    <th>Id Guru</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($users as $g): ?>
                    <tr>
                        <td><?= $g['username'] ?></td>
                        <td><?= $g['id_guru'] ?? "-" ?></td>
                        <td><?= $g['role'] ?></td>

                        <td>
                            <a href="<?= BASE_URL ?>/user/edit/<?= $g['id_user'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="<?= BASE_URL ?>/user/delete/<?= $g['id_user'] ?>" class="btn btn-sm btn-danger">Delete</a>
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
<?php
$content = ob_get_clean();
include __DIR__ . "/../layouts/main.php";
?>