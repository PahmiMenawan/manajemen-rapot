<?php
class AuthRole
{
    public static function allow($roles = [])
    {

        session_start();

        if (!isset($_SESSION['username'])) {
            header("Location: " . BASE_URL . "/auth");
            exit;
        }

        if (!in_array($_SESSION['role'], $roles)) {
            http_response_code(403);
            require "../app/views/errors/403.php";
            exit;
        }
    }
}
