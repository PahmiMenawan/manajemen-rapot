<?php

class Siswa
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

            $sql = "SELECT * FROM tb_siswa WHERE is_deleted = 0";
            $params = [];
            $paramTypes = "";

            if (!empty($search)) {
                $sql .= " AND nama_siswa LIKE ?";
                $params[] = "%$search%";
                $paramTypes .= "s";
            }

            if ($sort === "nama_siswa_asc") {
                $sql .= " ORDER BY nama_siswa ASC";
            } elseif ($sort === "nama_siswa_desc") {
                $sql .= " ORDER BY nama_siswa DESC";
            } elseif ($sort === "nis_asc") {
                $sql .= " ORDER BY nis ASC";
            } elseif ($sort === "nis_desc") {
                $sql .= " ORDER BY nis DESC";
            } elseif ($sort === "gender_asc") {
                $sql .= " ORDER BY gender ASC";
            } elseif ($sort === "gender_desc") {
                $sql .= " ORDER BY gender DESC";
            } elseif ($sort === "email_asc") {
                $sql .= " ORDER BY email ASC";
            } elseif ($sort === "email_desc") {
                $sql .= " ORDER BY email DESC";
            } elseif ($sort === "kelas_asc") {
                $sql .= " ORDER BY id_kelas ASC";
            } elseif ($sort === "kelas_asc") {
                $sql .= " ORDER BY id_kelas DESC";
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
        $result = $this->conn->query("SELECT * FROM tb_siswa WHERE is_deleted = 0");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function fetchByKelas($idKelas)
    {
        $stmt = $this->conn->prepare("SELECT * FROM tb_siswa WHERE is_deleted = 0 AND id_kelas = ?");
        $stmt->bind_param("i", $idKelas);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function totalByKelas($idKelas)
    {
        $stmt = $this->conn->prepare("SELECT count(*) FROM tb_siswa WHERE is_deleted = 0 AND id_kelas = ?");
        $stmt->bind_param("i", $idKelas);
        $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotal()
    {
        try {
            $result = $this->conn->query("SELECT count(*) FROM tb_siswa WHERE is_deleted = 0");
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function find($idSiswa)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM tb_siswa WHERE id_siswa = ? AND is_deleted = 0");
            $stmt->bind_param("i", $idSiswa);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function insert($nis, $namaSiswa, $gender, $tanggalLahir, $email, $noHp, $foto, $idKelas)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO tb_siswa (nis, nama_siswa, gender, tanggal_lahir, email, no_hp, foto, id_kelas) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssisi", $nis, $namaSiswa, $gender, $tanggalLahir, $email, $noHp, $foto, $idKelas);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function update($idSiswa, $nis, $namaSiswa, $gender, $tanggalLahir, $email, $noHp, $foto, $idKelas)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_siswa SET nis = ?, nama_siswa = ?, gender = ?, tanggal_lahir = ?, email = ?, no_hp = ?, foto = ?, id_kelas = ? WHERE id_siswa = ?");
            $stmt->bind_param("issssisii", $nis, $namaSiswa, $gender, $tanggalLahir, $email, $noHp, $foto, $idKelas, $idSiswa);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function delete($idSiswa)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_siswa SET is_deleted = 1 WHERE id_siswa = ?");
            $stmt->bind_param("i", $idSiswa);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }
}
