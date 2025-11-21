<?php

class Penilaian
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

            $sql = "SELECT * FROM tb_penilaian WHERE is_deleted = 0";
            $params = [];
            $paramTypes = "";

            if (!empty($search)) {
                $sql .= " AND id_siswa LIKE ?";
                $params[] = "%$search%";
                $paramTypes .= "s";
            }

            if ($sort === "id_siswa_asc") {
                $sql .= " ORDER BY id_siswa ASC";
            } elseif ($sort === "id_siswa_desc") {
                $sql .= " ORDER BY id_siswa DESC";
            } elseif ($sort === "nilai_tugas_asc") {
                $sql .= " ORDER BY nilai_tugas ASC";
            } elseif ($sort === "nilai_tugas_desc") {
                $sql .= " ORDER BY nilai_tugas DESC";
            } elseif ($sort === "niai_uts_asc") {
                $sql .= " ORDER BY niai_uts ASC";
            } elseif ($sort === "niai_uts_desc") {
                $sql .= " ORDER BY niai_uts DESC";
            } elseif ($sort === "nilai_uas_asc") {
                $sql .= " ORDER BY nilai_uas ASC";
            } elseif ($sort === "nilai_uas_desc") {
                $sql .= " ORDER BY nilai_uas DESC";
            } elseif ($sort === "nilai_akhir_asc") {
                $sql .= " ORDER BY id_nilai_akhir ASC";
            } elseif ($sort === "nilai_akhir_asc") {
                $sql .= " ORDER BY id_nilai_akhir DESC";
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
        $result = $this->conn->query("SELECT * FROM tb_penilaian WHERE is_deleted = 0");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotal()
    {
        try {
            $result = $this->conn->query("SELECT count(*) FROM tb_penilaian WHERE is_deleted = 0");
            return $result->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function find($idPenilaian)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM tb_penilaian WHERE id_penilaian = ? AND is_deleted = 0");
            $stmt->bind_param("i", $idPenilaian);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function insert($idSiswa, $nilaiTugas, $nilaiUts, $nilaiUas, $nilaiAkhir)
    {
        try {
            $stmt = $this->conn->prepare(query: "INSERT INTO tb_penilaian (id_siswa, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiii", $idSiswa, $nilaiTugas, $nilaiUts, $nilaiUas, $nilaiAkhir);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }
    
    public function update($idPenilaian, $idSiswa, $nilaiTugas, $nilaiUts, $nilaiUas, $nilaiAkhir)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_penilaian SET id_siswa = ?, nilai_tugas = ?, nilai_uts = ?, nilai_uas = ?, nilai_akhir = ? WHERE id_penilaian = ?");
            $stmt->bind_param("iiiiii", $idSiswa, $nilaiTugas, $nilaiUts, $nilaiUas, $nilaiAkhir, $idPenilaian);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function delete($idPenilaian)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_penilaian SET is_deleted = 1 WHERE id_penilaian = ?");
            $stmt->bind_param("i", $idPenilaian);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }
}