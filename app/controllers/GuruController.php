<?php
class GuruController
{
    private $guru;

    public function __construct()
    {
        AuthRole::allow(['ADMIN']);
        $this->guru = new Guru();
    }

    public function index()
    {
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search      = $_GET['search'] ?? null;
        $limit       = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        $sort        = $_GET['sort'] ?? null;

        $count       = $this->guru->getTotal();
        $totalPages  = ceil($count['count(*)'] / $limit);

        if ($currentPage < 1 || $currentPage > $totalPages) {
            $currentPage = 1;
        }

        $gurus = $this->guru->getAll($currentPage, $limit, $search, $sort);

        require __DIR__ . "\\..\\views\\guru\\index.php";
    }
    public function store()
    {
        $kelasModel = new Kelas();
        $kelas = $kelasModel->fetchAllAvailable();
        require __DIR__ . "\\..\\views\\guru\\add_guru.php";
    }

    public function insert()
    {
        $nip          = filter_var($_POST['nip'], FILTER_VALIDATE_INT);
        $namaguru    = trim($_POST['nama_guru']);
        $gender = trim($_POST['gender']);
        $email        = trim($_POST['email']);
        $idKelas      = filter_var($_POST['id_kelas'], FILTER_VALIDATE_INT);

        if (!$nip || $namaguru === "" || $gender === "" || $email === "" || $idKelas === "") {
            set_flash("error", "Semua field wajib diisi!");
            header("Location: " . BASE_URL . "/guru");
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
            header("Location: " . BASE_URL . "/guru");
            exit;
        }

        if (!in_array($foto['type'], $mimeAllowed)) {
            set_flash("error", "Foto harus jpg atau png");
            header("Location: " . BASE_URL . "/guru");
            exit;
        }

        $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $newFileName = uniqid("guru_", true) . "." . $ext;

        $uploadPath = __DIR__ . "\\..\\..\\public\\uploads\\guru\\" . $newFileName;

        $filePathDb = "/uploads/guru/" . $newFileName;

        if (!move_uploaded_file($foto['tmp_name'], $uploadPath)) {
            set_flash("error", "Gagal menyimpan foto!");
            header("Location: " . BASE_URL . "/guru");
            exit;
        }

        $namaguru = htmlspecialchars($namaguru, ENT_QUOTES, 'UTF-8');

        $result = $this->guru->insert($nip, $namaguru, $gender, $filePathDb, $email, $idKelas);

        if ($result === TRUE) {
            set_flash("success", "guru berhasil ditambahkan");
            header("Location: " . BASE_URL . "/guru");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/guru");
        exit;
    }

    public function edit($idGuru)
    {
        $kelasModel = new Kelas();
        $kelas = $kelasModel->fetchAllAvailable();
        $guru = $this->guru->find($idGuru);
        require __DIR__ . "\\..\\views\\guru\\edit_guru.php";
    }
    public function update()
    {
        $id = filter_var($_POST['id_guru'], FILTER_VALIDATE_INT);
        $nip          = filter_var($_POST['nip'], FILTER_VALIDATE_INT);
        $namaguru    = trim($_POST['nama_guru']);
        $gender = trim($_POST['gender']);
        $email        = trim($_POST['email']);
        $idKelas      = filter_var($_POST['id_kelas'], FILTER_VALIDATE_INT);

        if (!$id || !$nip || !$namaguru || !$gender || !$email || !$idKelas) {
            set_flash("error", "Data tidak valid");
            header("Location: " . BASE_URL . "/guru");
            exit;
        }

        $foto = $_FILES['pas_foto'];
        $filePathDb = $_POST['foto_lama'];

        if ($foto['error'] === 0) {

            $mimeAllowed = ["image/jpeg", "image/png"];
            if (!in_array($foto['type'], $mimeAllowed)) {
                set_flash("error", "Foto harus jpg/png");
                header("Location: " . BASE_URL . "/guru");
                exit;
            }

            $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
            $newFileName = uniqid("guru_", true) . "." . $ext;

            $uploadPath = __DIR__ . "\\..\\..\\public\\uploads\\guru\\" . $newFileName;
            $filePathDb = "/uploads/guru/" . $newFileName;

            move_uploaded_file($foto['tmp_name'], $uploadPath);
        }

        $namaguru = htmlspecialchars($namaguru, ENT_QUOTES, 'UTF-8');

        $result = $this->guru->update($id, $nip, $namaguru, $gender, $filePathDb, $email, $idKelas);

        if ($result === TRUE) {
            set_flash("success", "guru berhasil diperbarui");
            header("Location: " . BASE_URL . "/guru");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/guru");
        exit;
    }
    public function delete($idguru)
    {
        $result = $this->guru->delete($idguru);

        if ($result === TRUE) {
            set_flash("success", "guru berhasil dihapus");
            header("Location: " . BASE_URL . "/guru");
            exit;
        }

        set_flash("error", "Failed: " . $result->getMessage());
        header("Location: " . BASE_URL . "/guru");
        exit;
    }
}
