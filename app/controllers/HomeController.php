<?php
class HomeController
{
    public function __construct()
    {
        AuthRole::allow(['ADMIN']);
    }
    public function index()
    {
        $siswaModel = new Siswa();
        $guruModel = new Guru();
        $kelasModel = new Kelas();
        $mapelModel = new Mapel();

        $totalSiswa = $siswaModel->getTotal();
        $totalGuru = $guruModel->getTotal();
        $totalKelas = $kelasModel->getTotal();
        $totalMapel = $mapelModel->getTotal();
        require __DIR__ . "\\..\\views\\index.php";
    }
}
