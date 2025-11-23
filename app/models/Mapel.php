<?php

class Mapel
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

            $sql = "SELECT * FROM tb_mapel WHERE is_deleted = 0";
            $params = [];
            $paramTypes = "";

            if (!empty($search)) {
                $sql .= " AND nama_mapel LIKE ?";
                $params[] = "%$search%";
                $paramTypes .= "s";
            }

            if ($sort === "nama_mapel_asc") {
                $sql .= " ORDER BY nama_mapel ASC";
            } elseif ($sort === "nama_desc") {
                $sql .= " ORDER BY nama_mapel DESC";
            } elseif ($sort === "kode_mapel_asc") {
                $sql .= " ORDER BY kode_mapel ASC";
            } elseif ($sort === "kode_mapel_desc") {
                $sql .= " ORDER BY kode_mapel DESC";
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
        $result = $this->conn->query("SELECT * FROM tb_mapel WHERE is_deleted = 0");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function fetchBelumDinilaiOlehSiswa($idSiswa)
    {
        $sql = "
        SELECT m.*
        FROM tb_mapel m
        LEFT JOIN tb_penilaian p
            ON p.id_mapel = m.id_mapel
            AND p.id_siswa = ?
        WHERE m.is_deleted = 0
          AND p.id_mapel IS NULL;
    ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idSiswa);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }


    public function getTotal()
    {
        try {
            $result = $this->conn->query("SELECT count(*) FROM tb_mapel WHERE is_deleted = 0");
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function find($idMapel)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM tb_mapel WHERE id_mapel = ? AND is_deleted = 0");
            $stmt->bind_param("i", $idMapel);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function insert($nama_mapel, $kodeMapel)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO tb_mapel (nama_mapel, kode_mapel) VALUES (?, ?)");
            $stmt->bind_param("ss", $nama_mapel, $kodeMapel);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function update($idMapel, $nama_mapel, $kodeMapel)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_mapel SET nama_mapel = ?, kode_mapel = ? WHERE id_mapel = ?");
            $stmt->bind_param("ssi", $nama_mapel, $kodeMapel, $idMapel);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function delete($idMapel)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_mapel SET is_deleted = 1 WHERE id_mapel = ?");
            $stmt->bind_param("i", $idMapel);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }
}
