<nav class="navbar navbar-light bg-light shadow-sm mb-4">
    <div class="container-fluid">
        <a class="btn btn-primary" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
            Menu
        </a>
        <span class="navbar-brand mb-0 h1">Manajemen Raport</span>

        <div class="d-flex align-items-center">
            <span class="me-3">
                <?= $_SESSION['username'] ?? "User"; ?>
            </span>
            <a href="<?= BASE_URL ?>/auth" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
        <div class="offcanvas bg-dark offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title text-white" id="offcanvasExampleLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="nav nav-pills flex-column mb-auto">
                    <?php if ($_SESSION['role'] === "ADMIN"): ?>
                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>/" class="nav-link text-white">
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL ?>/siswa" class="nav-link text-white">
                                Data Siswa
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL ?>/guru" class="nav-link text-white">
                                Data Guru
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL ?>/kelas" class="nav-link text-white">
                                Data Kelas
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL ?>/mapel" class="nav-link text-white">
                                Data Mapel
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL ?>/penilaian" class="nav-link text-white">
                                Penilaian
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL ?>/user" class="nav-link text-white">
                                User Management
                            </a>
                        </li>
                    <?php elseif ($_SESSION['role'] === "GURU"): ?>
                        <li>
                            <a href="<?= BASE_URL ?>/penilaian" class="nav-link text-white">
                                Penilaian
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL ?>/penilaian/store" class="nav-link text-white">
                                Tambah Penilaian
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</nav>