<?php 
$title = "Dashboard";

ob_start(); 
?>

<h1 class="mb-4">Dashboard</h1>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Siswa</h5>
                <p class="display-6"><?= $totalSiswa['count(*)'] ?? 0 ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Guru</h5>
                <p class="display-6"><?= $totalGuru['count(*)'] ?? 0 ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Kelas</h5>
                <p class="display-6"><?= $totalKelas['count(*)'] ?? 0 ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Mapel</h5>
                <p class="display-6"><?= $totalMapel['count(*)'] ?? 0 ?></p>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
include __DIR__ . "\\layouts\\main.php";
?>
