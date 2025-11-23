<?php

class UserController
{
    private $user;

    public function __construct()
    {
        AuthRole::allow(['ADMIN']);
        $this->user = new User();
    }

    public function index()
    {
        $currentPage = $_GET['page'] ?? 1;
        $search      = $_GET['search'] ?? null;
        $limit       = $_GET['limit'] ?? 5;
        $sort        = $_GET['sort'] ?? null;

        $count      = $this->user->getTotal();
        $totalPages = ceil($count['COUNT(*)'] / $limit);

        if ($currentPage < 1 || $currentPage > $totalPages) {
            $currentPage = 1;
        }

        $users = $this->user->getAll($currentPage, $limit, $search, $sort);

        require __DIR__ . "\\..\\views\\user\\index.php";
    }

    public function store()
    {
        $guruModel = new Guru();
        $gurus = $guruModel->fetchAllAvailable();

        require __DIR__ . "\\..\\views\\user\\add_user.php";
    }

    public function insert()
    {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $role     = $_POST['role'];
        $idGuru   = $_POST['id_guru'] ?? null;

        if ($role === "ADMIN") {
            $idGuru = null;
        }


        if ($username === "" || $password === "") {
            set_flash("error", "Semua field wajib diisi!");
            header("Location: " . BASE_URL . "/user");
            exit;
        }

        if ($role === "GURU") {
            if ($this->user->cekGuruSudahAda($idGuru)) {
                set_flash("error", "Guru tersebut sudah memiliki akun!");
                header("Location: " . BASE_URL . "/user/store");
                exit;
            }
        }
        $result = $this->user->insert($username, $password, $role, $idGuru);

        if ($result === TRUE) {
            set_flash("success", "Akun berhasil ditambahkan");
        } else {
            set_flash("error", "Failed: " . $result->getMessage());
        }

        header("Location: " . BASE_URL . "/user");
        exit;
    }

    public function edit($idUser)
    {
        $user = $this->user->find($idUser);

        $guruModel = new Guru();
        $gurus = $guruModel->fetchAllAvailable();

        require __DIR__ . "\\..\\views\\user\\edit_user.php";
    }

    public function update()
    {
        $idUser   = $_POST['id_user'];
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $role     = $_POST['role'];
        $idGuru   = $_POST['id_guru'] ?? null;

        $oldUser = $this->user->find($idUser);

        if ($password === "" || $password === null) {
            $finalPassword = $oldUser['password'];
        } else {
            $finalPassword = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($role === "ADMIN") {
            $idGuru = null;
        }

        if ($role === "GURU") {
            if ($this->user->cekGuruSudahAda($idGuru, $idUser)   ) {
                set_flash("error", "Guru tersebut sudah memiliki akun lain!");
                header("Location: " . BASE_URL . "/user/edit/$idUser");
                exit;
            }
        }

        $result = $this->user->update($idUser, $username, $finalPassword, $role, $idGuru);

        if ($result === TRUE) {
            set_flash("success", "Akun berhasil diperbarui");
        } else {
            set_flash("error", "Failed: " . $result->getMessage());
        }

        header("Location: " . BASE_URL . "/user");
        exit;
    }

    public function delete($idUser)
    {
        $result = $this->user->delete($idUser);

        if ($result === TRUE) {
            set_flash("success", "User berhasil dihapus");
        } else {
            set_flash("error", "Failed: " . $result->getMessage());
        }

        header("Location: " . BASE_URL . "/user");
        exit;
    }
}
