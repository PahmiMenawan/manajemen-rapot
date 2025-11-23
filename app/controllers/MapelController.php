<?php

class MapelController
{
    private $mapel;

    public function __construct()
    {
        AuthRole::allow(['ADMIN']);
        $this->mapel = new Mapel();
    }

    public function index()
    {
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search      = $_GET['search'] ?? null;
        $limit       = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        $sort        = $_GET['sort'] ?? null;

        $count       = $this->mapel->getTotal();
        $totalPages  = ceil($count['count(*)'] / $limit);

        if ($currentPage < 1 || $currentPage > $totalPages) {
            $currentPage = 1;
        }

        $mapels = $this->mapel->getAll($currentPage, $limit, $search, $sort);

        require __DIR__ . "\\..\\views\\mapel\\index.php";
    }

    public function store()
    {
        require __DIR__ . "\\..\\views\\mapel\\add_mapel.php";
    }

    public function insert()
    {
        $namaMapel = trim($_POST['nama_mapel']);
        $kodeMapel = trim($_POST['kode_mapel']);

        if ($namaMapel === "" || $kodeMapel === "") {
            set_flash("error", "Semua field wajib diisi!");
            header("Location: " . BASE_URL . "/mapel");
            exit;
        }

        $result = $this->mapel->insert($namaMapel, $kodeMapel);

        if ($result === TRUE) {
            set_flash("success", "Mapel berhasil ditambahkan");
            header("Location: " . BASE_URL . "/mapel");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/mapel");
        exit;
    }

    public function edit($idMapel)
    {
        $mapel = $this->mapel->find($idMapel);
        if (!$mapel) {
            set_flash("error", "Mapel tidak ditemukan!");
            header("Location: " . BASE_URL . "/mapel");
            exit;
        }

        require __DIR__ . "\\..\\views\\mapel\\edit_mapel.php";
    }

    public function update()
    {
        $idMapel  = filter_var($_POST['id_mapel'], FILTER_VALIDATE_INT);
        $namaMapel = trim($_POST['nama_mapel']);
        $kodeMapel = trim($_POST['kode_mapel']);

        if (!$idMapel || $namaMapel === "" || $kodeMapel === "") {
            set_flash("error", "Data tidak valid!");
            header("Location: " . BASE_URL . "/mapel");
            exit;
        }

        $result = $this->mapel->update($idMapel, $namaMapel, $kodeMapel);

        if ($result === TRUE) {
            set_flash("success", "Mapel berhasil diperbarui");
            header("Location: " . BASE_URL . "/mapel");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/mapel");
        exit;
    }

    public function delete($idMapel)
    {
        $result = $this->mapel->delete($idMapel);

        if ($result === TRUE) {
            set_flash("success", "Mapel berhasil dihapus");
            header("Location: " . BASE_URL . "/mapel");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/mapel");
        exit;
    }
}
