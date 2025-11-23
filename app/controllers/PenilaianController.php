<?php

class PenilaianController
{
    private $penilaian;

    public function __construct()
    {
        AuthRole::allow(['ADMIN', 'GURU']);
        $this->penilaian = new Penilaian();
    }

    public function index()
    {
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search      = $_GET['search'] ?? null;
        $limit       = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        $sort        = $_GET['sort'] ?? null;

        if ($_SESSION['role'] === 'GURU') {
            $idGuru = $_SESSION['id_guru'];
        } else {
            $idGuru = null;
        }

        $count = $this->penilaian->getTotal();
        $totalPages = ceil($count['count(*)'] / $limit);

        if ($currentPage < 1 || $currentPage > $totalPages) {
            $currentPage = 1;
        }

        $penilaians = $this->penilaian->getAllDetailed(
            $currentPage,
            $limit,
            $search,
            $sort,
            $idGuru
        );

        require __DIR__ . "\\..\\views\\penilaian\\index.php";
    }

    public function store()
    {
        $idKelas = $_SESSION['id_kelas'];
        $siswaModel = new Siswa();
        $mapelModel = new Mapel();
        $siswa = $siswaModel->fetchByKelas($idKelas);
        $mapel = $mapelModel->fetchAllAvailable();
        require __DIR__ . "\\..\\views\\penilaian\\add_penilaian.php";
    }

    public function insert()
    {
        $idSiswa = filter_var($_POST['id_siswa'], FILTER_VALIDATE_INT);
        $idMapel = filter_var($_POST['id_mapel'], FILTER_VALIDATE_INT);
        $nilaiTugas = filter_var($_POST['nilai_tugas'], FILTER_VALIDATE_INT);
        $nilaiUts = filter_var($_POST['nilai_uts'], FILTER_VALIDATE_INT);
        $nilaiUas = filter_var($_POST['nilai_uas'], FILTER_VALIDATE_INT);
        if ($_SESSION['role'] === 'GURU') {
            $idGuru = $_SESSION['id_guru'];
        } else {
            $idGuru = filter_var($_POST['id_guru'], FILTER_VALIDATE_INT);
        }
        if ($nilaiTugas > 100 || $nilaiTugas < 0 || $nilaiUts > 100 || $nilaiUts < 0 || $nilaiUas > 100 || $nilaiUas < 0) {
            set_flash("error", "Data Tidak Valid!");
            header("Location: " . BASE_URL . "/penilaian");
            exit;
        }
        $nilaiAkhir = (($nilaiTugas * 0.1) + ($nilaiUts * 0.4) + ($nilaiUas * 0.5));

        if (!$idSiswa || $nilaiTugas === "" || $nilaiUts === "" || $nilaiAkhir === "") {
            set_flash("error", "Semua field wajib diisi!");
            header("Location: " . BASE_URL . "/penilaian");
            exit;
        }
        
        if ($this->penilaian->cekDuplikat($idSiswa, $idMapel)) {
            set_flash("error", "Data sudah tersedia!");
            header("Location: " . BASE_URL . "/penilaian");
            exit;
        }

        $result = $this->penilaian->insert($idSiswa, $idGuru, $idMapel, $nilaiTugas, $nilaiUts, $nilaiUas, $nilaiAkhir);

        if ($result === TRUE) {
            set_flash("success", "penilaian berhasil ditambahkan");
            header("Location: " . BASE_URL . "/penilaian");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/penilaian");
        exit;
    }

    public function edit($idPenilaian)
    {
        $siswaModel = new Siswa();
        $siswa = $siswaModel->fetchAllAvailable();
        $penilaian = $this->penilaian->find($idPenilaian);
        require __DIR__ . "\\..\\views\\penilaian\\edit_penilaian.php";
    }

    public function update()
    {
        $id          = filter_var($_POST['id_penilaian'], FILTER_VALIDATE_INT);
        $idSiswa          = filter_var($_POST['id_siswa'], FILTER_VALIDATE_INT);
        $idMapel          = filter_var($_POST['id_mapel'], FILTER_VALIDATE_INT);
        $nilaiTugas    = filter_var($_POST['nilai_tugas'], FILTER_VALIDATE_INT);
        $nilaiUts       = filter_var($_POST['nilai_uts'], FILTER_VALIDATE_INT);
        $nilaiUas = filter_var($_POST['nilai_uas'], FILTER_VALIDATE_INT);
        $idGuru = $_SESSION['id_guru'];

        if ($nilaiTugas > 100 || $nilaiTugas < 0 || $nilaiUts > 100 || $nilaiUts < 0 || $nilaiUas > 100 || $nilaiUas < 0) {
            set_flash("error", "Data Tidak Valid!");
            header("Location: " . BASE_URL . "/penilaian");
            exit;
        }

        $nilaiAkhir = (($nilaiTugas * 0.1) + ($nilaiUts * 0.4) + ($nilaiUas * 0.5));
        if (!$id || !$idSiswa || $nilaiTugas === "" || $nilaiUts === "" || $nilaiAkhir === "") {
            set_flash("error", "Data tidak valid");
            header("Location: " . BASE_URL . "/penilaian");
            exit;
        }

        $result = $this->penilaian->update($id, $idSiswa, $idGuru, $idMapel, $nilaiTugas, $nilaiUas, $nilaiUas, $nilaiAkhir);

        if ($result === TRUE) {
            set_flash("success", "penilaian berhasil diperbarui");
            header("Location: " . BASE_URL . "/penilaian");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/penilaian");
        exit;
    }


    public function delete($idpenilaian)
    {
        $result = $this->penilaian->delete($idpenilaian);

        if ($result === TRUE) {
            set_flash("success", "penilaian berhasil dihapus");
            header("Location: " . BASE_URL . "/penilaian");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/penilaian");
        exit;
    }
}
