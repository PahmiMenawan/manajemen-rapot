<?php

class User
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function getAll($page = 1, $limit = 5, $search = null, $sort = null)
    {
        try {
            $offset = ($page - 1) * $limit;

            $sql = "SELECT * FROM tb_user WHERE is_deleted = 0";
            $params = [];
            $types = "";

            if (!empty($search)) {
                $sql .= " AND username LIKE ?";
                $params[] = "%$search%";
                $types .= "s";
            }

            if ($sort === "username_asc") {
                $sql .= " ORDER BY username ASC";
            } elseif ($sort === "username_desc") {
                $sql .= " ORDER BY username DESC";
            }

            $sql .= " LIMIT ?, ?";
            $params[] = $offset;
            $params[] = $limit;
            $types .= "ii";

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param($types, ...$params);

            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function getTotal()
    {
        try {
            $result = $this->conn->query("SELECT COUNT(*) FROM tb_user WHERE is_deleted = 0");
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function find($idUser)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM tb_user WHERE id_user = ? AND is_deleted = 0");
            $stmt->bind_param("i", $idUser);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }
    public function cekGuruSudahAda($idGuru, $idUser = null)
    {
        if ($idUser) {
            $sql = "SELECT id_user FROM tb_user 
                WHERE id_guru = ? AND id_user != ? AND is_deleted = 0 
                LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $idGuru, $idUser);
        } else {
            $sql = "SELECT id_user FROM tb_user 
                WHERE id_guru = ? AND is_deleted = 0 
                LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $idGuru);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }


    public function insert($username, $password, $role, $idGuru)
    {
        try {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $this->conn->prepare("
                INSERT INTO tb_user (username, password, role, id_guru)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->bind_param("sssi", $username, $hashed, $role, $idGuru);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function update($idUser, $username, $password, $role, $idGuru)
    {
        try {
            $stmt = $this->conn->prepare("
                UPDATE tb_user
                SET username = ?, password = ?, role = ?, id_guru = ?
                WHERE id_user = ?
            ");

            $stmt->bind_param("sssii", $username, $password, $role, $idGuru, $idUser);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function delete($idUser)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_user SET is_deleted = 1 WHERE id_user = ?");
            $stmt->bind_param("i", $idUser);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function findByUser($username)
    {
        $stmt = $this->conn->prepare("SELECT 
            u.id_user,
            u.username,
            u.password,
            u.role,
            g.id_guru,
            g.id_kelas,
            k.nama_kelas
        FROM tb_user AS u
        LEFT JOIN tb_guru AS g ON u.id_guru = g.id_guru
        LEFT JOIN tb_kelas AS k ON g.id_kelas = k.id_kelas
        WHERE u.username = ?
        LIMIT 1;");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
