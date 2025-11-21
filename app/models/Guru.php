<?php

class Guru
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

            $sql = "SELECT * FROM tb_guru WHERE is_deleted = 0";
            $params = [];
            $paramTypes = "";

            if (!empty($search)) {
                $sql .= " AND nama_guru LIKE ?";
                $params[] = "%$search%";
                $paramTypes .= "s";
            }

            if ($sort === "nama_guru_asc") {
                $sql .= " ORDER BY nama_guru ASC";
            } elseif ($sort === "nama_guru_desc") {
                $sql .= " ORDER BY nama_guru DESC";
            } elseif ($sort === "gender_asc") {
                $sql .= " ORDER BY gender ASC";
            } elseif ($sort === "gender_desc") {
                $sql .= " ORDER BY gender DESC";
            } elseif ($sort === "kelas_asc") {
                $sql .= " ORDER BY id_kelas ASC";
            } elseif ($sort === "kelas_desc") {
                $sql .= " ORDER BY id_kelas DESC";
            } elseif ($sort === "email_asc") {
                $sql .= " ORDER BY email ASC";
            } elseif ($sort === "email_desc") {
                $sql .= " ORDER BY email DESC";
            } elseif ($sort === "nip_asc") {
                $sql .= " ORDER BY nip ASC";
            } elseif ($sort === "nip_desc") {
                $sql .= " ORDER BY nip DESC";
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
        $result = $this->conn->query("SELECT * FROM tb_guru WHERE is_deleted = 0");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotal()
    {
        try {
            $result = $this->conn->query("SELECT count(*) FROM tb_guru WHERE is_deleted = 0");
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function find($idGuru)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM tb_guru WHERE id_guru = ? AND is_deleted = 0");
            $stmt->bind_param("i", $idGuru);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function insert($nip, $namaGuru, $password, $gender, $foto, $email, $idKelas)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO tb_guru (nip, nama_guru, password, gender, foto, email, id_kelas) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssssi", $nip, $namaGuru, $password, $gender, $foto, $email, $idKelas);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function update($idGuru, $nip, $namaGuru, $password, $gender, $foto, $email, $idKelas)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_guru SET nip = ?, nama_guru = ?, password = ?, gender = ?, foto = ?, email = ?, id_kelas = ? WHERE id_guru = ?");
            $stmt->bind_param("issssssii",  $nip, $namaGuru, $password, $gender, $foto, $email, $idKelas, $idGuru);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function delete($idGuru)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_guru SET is_deleted = 1 WHERE id_guru = ?");
            $stmt->bind_param("i", $idGuru);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }
}
