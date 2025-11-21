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
            $paramTypes = "";

            if (!empty($search)) {
                $sql .= " AND username LIKE ?";
                $params[] = "%$search%";
                $paramTypes .= "s";
            }

            if ($sort === "username_asc") {
                $sql .= " ORDER BY username ASC";
            } elseif ($sort === "username_desc") {
                $sql .= " ORDER BY username DESC";
            } 

            $sql .= " LIMIT ?, ?";
            $params[] = $offset;
            $params[] = $limit;
            $paramTypes .= "ii";

            $stmt = $this->conn->prepare($sql);

            $stmt->bind_param($paramTypes, ...$params);

            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function fetchAllAvailable()
    {
        $result = $this->conn->query("SELECT * FROM tb_user WHERE is_deleted = 0");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotal()
    {
        try {
            $result = $this->conn->query("SELECT count(*) FROM tb_user WHERE is_deleted = 0");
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

    public function insert($username, $password)
    {
        try {
            $stmt = $this->conn->prepare(query: "INSERT INTO tb_user (username, password) VALUES (?, ?)");
            $stmt->bind_param("iiiii", $username, $password);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }
    
    public function update($idUser, $username, $password)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_user SET username = ?, password = ? WHERE id_user = ?");
            $stmt->bind_param("iiiiii", $username, $password, $idUser);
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
}