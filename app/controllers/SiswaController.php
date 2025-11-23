<?php

class SiswaController
{
    private $siswa;

    public function __construct()
    {
        AuthRole::allow(['ADMIN']);
        $this->siswa = new Siswa();
    }

    public function index()
    {
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search      = $_GET['search'] ?? null;
        $limit       = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        $sort        = $_GET['sort'] ?? null;

        $count       = $this->siswa->getTotal();
        $totalPages  = ceil($count['count(*)'] / $limit);

        if ($currentPage < 1 || $currentPage > $totalPages) {
            $currentPage = 1;
        }

        $siswas = $this->siswa->getAll($currentPage, $limit, $search, $sort);

        require __DIR__ . "\\..\\views\\siswa\\index.php";
    }

    public function store()
    {
        $kelasModel = new Kelas();
        $kelas = $kelasModel->fetchAllAvailable();
        require __DIR__ . "\\..\\views\\siswa\\add_siswa.php";
    }

    public function insert()
    {
        $nis          = filter_var($_POST['nis'], FILTER_VALIDATE_INT);
        $namaSiswa    = trim($_POST['nama_siswa']);
        $gender       = trim($_POST['gender']);
        $tanggalLahir = trim($_POST['tanggal_lahir']);
        $email        = trim($_POST['email']);
        $noHp         = trim($_POST['no_hp']);
        $idKelas      = filter_var($_POST['id_kelas'], FILTER_VALIDATE_INT);

        if (!$nis || $namaSiswa === "" || $gender === "" || $email === "" || $tanggalLahir === "") {
            set_flash("error", "Semua field wajib diisi!");
            header("Location: " . BASE_URL . "/siswa");
            exit;
        }

        // ===============================
        //  UPLOAD FOTO
        // ===============================

        $mimeAllowed = ["image/jpeg", "image/png"];
        $foto        = $_FILES['pas_foto'];

        if ($foto['error'] !== 0) {
            set_flash("error", message: "Upload foto gagal");
            // var_dump($foto['error']);
            header("Location: " . BASE_URL . "/siswa");
            exit;
        }

        if (!in_array($foto['type'], $mimeAllowed)) {
            set_flash("error", "Foto harus jpg atau png");
            header("Location: " . BASE_URL . "/siswa");
            exit;
        }

        $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $newFileName = uniqid("siswa_", true) . "." . $ext;

        $uploadPath = __DIR__ . "\\..\\..\\public\\uploads\\siswa\\" . $newFileName;

        $filePathDb = "/uploads/siswa/" . $newFileName;

        if (!move_uploaded_file($foto['tmp_name'], $uploadPath)) {
            set_flash("error", "Gagal menyimpan foto!");
            header("Location: " . BASE_URL . "/siswa");
            exit;
        }

        $namaSiswa = htmlspecialchars($namaSiswa, ENT_QUOTES, 'UTF-8');

        $result = $this->siswa->insert($nis, $namaSiswa, $gender, $tanggalLahir, $email, $noHp, $filePathDb, $idKelas);

        if ($result === TRUE) {
            set_flash("success", "Siswa berhasil ditambahkan");
            header("Location: " . BASE_URL . "/siswa");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/siswa");
        exit;
    }

    public function edit($idSiswa)
    {
        $kelasModel = new Kelas();
        $kelas = $kelasModel->fetchAllAvailable();
        $siswa = $this->siswa->find($idSiswa);
        require __DIR__ . "\\..\\views\\siswa\\edit_siswa.php";
    }

    public function update()
    {
        $id = filter_var($_POST['id_siswa'], FILTER_VALIDATE_INT);
        $nis = filter_var($_POST['nis'], FILTER_VALIDATE_INT);
        $namaSiswa = trim($_POST['nama_siswa']);
        $gender = trim($_POST['gender']);
        $tanggalLahir = trim($_POST['tanggal_lahir']);
        $email = trim($_POST['email']);
        $noHp = trim($_POST['no_hp']);
        $idKelas = filter_var($_POST['id_kelas'], FILTER_VALIDATE_INT);

        if (!$id || !$nis || $namaSiswa === "") {
            set_flash("error", "Data tidak valid");
            header("Location: " . BASE_URL . "/siswa");
            exit;
        }

        $foto = $_FILES['pas_foto'];
        $filePathDb = $_POST['foto_lama']; 

        if ($foto['error'] === 0) {

            $mimeAllowed = ["image/jpeg", "image/png"];
            if (!in_array($foto['type'], $mimeAllowed)) {
                set_flash("error", "Foto harus jpg/png");
                header("Location: " . BASE_URL . "/siswa");
                exit;
            }

            $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
            $newFileName = uniqid("siswa_", true) . "." . $ext;

            $uploadPath = __DIR__ . "\\..\\..\\public\\uploads\\siswa\\" . $newFileName;
            $filePathDb = "/uploads/siswa/" . $newFileName;

            move_uploaded_file($foto['tmp_name'], $uploadPath);
        }

        $namaSiswa = htmlspecialchars($namaSiswa, ENT_QUOTES, 'UTF-8');

        $result = $this->siswa->update($id, $nis, $namaSiswa, $gender, $tanggalLahir, $email, $noHp, $filePathDb, $idKelas);

        if ($result === TRUE) {
            set_flash("success", "Siswa berhasil diperbarui");
            header("Location: " . BASE_URL . "/siswa");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/siswa");
        exit;
    }


    public function delete($idSiswa)
    {
        $result = $this->siswa->delete($idSiswa);

        if ($result === TRUE) {
            set_flash("success", "Siswa berhasil dihapus");
            header("Location: " . BASE_URL . "/siswa");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/siswa");
        exit;
    }
}
