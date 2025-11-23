<?php

class KelasController
{
    private $kelas;

    public function __construct()
    {
        AuthRole::allow(['ADMIN']);
        $this->kelas = new Kelas();
    }

    public function index()
    {
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search      = $_GET['search'] ?? null;
        $limit       = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        $sort = $_GET['sort'] ?? null;

        $count       = $this->kelas->getTotal();
        $totalPages  = ceil($count['count(*)'] / $limit);

        if ($currentPage < 1 || $currentPage > $totalPages) {
            $currentPage = 1;
        }

        $kelas = $this->kelas->getAll($currentPage, $limit, $search, $sort);

        require __DIR__ . "\\..\\views\\kelas\\index.php";
    }

    public function store()
    {
        require __DIR__ . "\\..\\views\\kelas\\add_kelas.php";
    }

    public function insert()
    {
        $namaKelas = trim($_POST['nama_kelas']);

        if ($namaKelas === "") {
            set_flash("error", "Data tidak boleh kosong.");
            header("Location: " . BASE_URL . "/kelas");
            exit;
        }

        // Sanitasi
        $namaKelas = htmlspecialchars($namaKelas, ENT_QUOTES, 'UTF-8');

        $result = $this->kelas->insert($namaKelas);

        if ($result === TRUE) {
            set_flash("success", "Kelas berhasil ditambahkan");
            header("Location: " . BASE_URL . "/kelas");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/kelas");
        exit;
    }

    public function edit($idKelas)
    {
        $kelas = $this->kelas->find($idKelas);
        require __DIR__ . "\\..\\views\\kelas\\edit_kelas.php";
    }

    public function update()
    {
        $idKelas   = filter_var($_POST['id_kelas'], FILTER_VALIDATE_INT);
        $namaKelas = htmlspecialchars(trim($_POST['nama_kelas']), ENT_QUOTES, 'UTF-8');

        if ($namaKelas === "" || !$idKelas) {
            set_flash("error", "Data tidak valid");
            header("Location: " . BASE_URL . "/kelas");
            exit;
        }

        $result = $this->kelas->update($idKelas, $namaKelas);

        if ($result === TRUE) {
            set_flash("success", "Kelas berhasil diperbarui");
            header("Location: " . BASE_URL . "/kelas");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/kelas");
        exit;
    }

    public function delete($idKelas)
    {
        $result = $this->kelas->delete($idKelas);

        if ($result === TRUE) {
            set_flash("success", "Kelas berhasil dihapus");
            header("Location: " . BASE_URL . "/kelas");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/kelas");
        exit;
    }
}
