<?php
class AuthController
{
    private $user;

    public function __construct()
    {
        session_start();
        $this->user = new User();
    }
    public function index()
    {
        require __DIR__ . "\\..\\views\\auth\\login.php";
    }

    public function login()
    {
        session_start();
        $username = $_POST['username'];
        $password = $_POST['password'];
        $user = $this->user->findByUser($username);

        if (!$user || !password_verify($password, $user['password'])) {
            set_flash("error", "Incorrect username and password!");
            header("Location:" . BASE_URL . "/auth");
            exit;
        }
        if ($user) {
            $_SESSION['id_user']   = $user['id_user'];
            $_SESSION['username']   = $user['username'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['id_guru']   = $user['id_guru'];
            $_SESSION['id_kelas']  = $user['id_kelas'];
        }

        if($user['role'] === 'GURU'){
            header("Location: " . BASE_URL . "/penilaian");
            exit;
        }
        header("Location: " . BASE_URL . "/");
        exit;
    }

    public function logout()
    {
        session_start();
        session_destroy();
        header("Location: " . BASE_URL . "/auth");
    }
}
