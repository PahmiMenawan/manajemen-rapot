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
public function getAllDetailed($page = 1, $limit = 5, $search = null, $sort = null, $idGuru = null)
{
    try {
        $offset = ($page - 1) * $limit;

        $sql = "
            SELECT 
                p.*,
                s.nama_siswa,
                m.nama_mapel,
                k.nama_kelas
            FROM tb_penilaian p
            JOIN tb_siswa s ON p.id_siswa = s.id_siswa
            JOIN tb_mapel m ON p.id_mapel = m.id_mapel
            JOIN tb_kelas k ON s.id_kelas = k.id_kelas
            WHERE p.is_deleted = 0
        ";

        $params = [];
        $paramTypes = "";

        // SEARCH
        if (!empty($search)) {
            $sql .= " AND s.nama_siswa LIKE ? ";
            $params[] = "%$search%";
            $paramTypes .= "s";
        }

        // FILTER GURU 
        if ($idGuru !== null) {
            $sql .= " AND p.id_guru = ? ";
            $params[] = $idGuru;
            $paramTypes .= "i";
        }

        // SORT
        if ($sort === "nama_siswa_asc") $sql .= " ORDER BY s.nama_siswa ASC";
        else if ($sort === "nama_siswa_desc") $sql .= " ORDER BY s.nama_siswa DESC";
        else if ($sort === "nama_mapel_asc") $sql .= " ORDER BY m.nama_mapel ASC";
        else if ($sort === "nama_mapel_desc") $sql .= " ORDER BY m.nama_mapel DESC";
        else if ($sort === "nilai_akhir_asc") $sql .= " ORDER BY p.nilai_akhir ASC";
        else if ($sort === "nilai_akhir_desc") $sql .= " ORDER BY p.nilai_akhir DESC";
        else $sql .= " ORDER BY p.id_penilaian DESC";  // default

        // PAGINATION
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
    public function cekDuplikat($idSiswa, $idMapel)
    {
        $stmt = $this->conn->prepare("
        SELECT id_penilaian 
        FROM tb_penilaian 
        WHERE id_siswa = ? AND id_mapel = ? AND is_deleted = 0
        LIMIT 1
    ");
        $stmt->bind_param("ii", $idSiswa, $idMapel);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc(); // ada → duplikat
    }


    public function insert($idSiswa, $idGuru, $idMapel, $nilaiTugas, $nilaiUts, $nilaiUas, $nilaiAkhir)
    {
        try {
            $stmt = $this->conn->prepare(query: "INSERT INTO tb_penilaian (id_siswa, id_guru, id_mapel, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiiiii", $idSiswa, $idGuru, $idMapel, $nilaiTugas, $nilaiUts, $nilaiUas, $nilaiAkhir);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            return $e;
        }
    }

    public function update($idPenilaian, $idSiswa, $idGuru, $idMapel, $nilaiTugas, $nilaiUts, $nilaiUas, $nilaiAkhir)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tb_penilaian SET id_siswa = ?, id_guru = ?, id_mapel = ?, nilai_tugas = ?, nilai_uts = ?, nilai_uas = ?, nilai_akhir = ? WHERE id_penilaian = ?");
            $stmt->bind_param("iiiiiiii", $idSiswa, $idGuru, $idMapel, $nilaiTugas, $nilaiUts, $nilaiUas, $nilaiAkhir, $idPenilaian);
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
