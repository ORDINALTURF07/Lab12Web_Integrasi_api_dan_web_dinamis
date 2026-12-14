<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal. Periksa config.php dan service MySQL.");
        }
    }

    /** Eksekusi prepared statement. $types contoh: "ssi" */
    public function query($sql, $types = "", $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt;
    }

    private function fetchAll($sql, $types = "", $params = [])
    {
        $stmt = $this->query($sql, $types, $params);
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    private function fetchOne($sql, $types = "", $params = [])
    {
        $rows = $this->fetchAll($sql, $types, $params);
        return $rows[0] ?? null;
    }

    private function execute($sql, $types = "", $params = [])
    {
        $stmt = $this->query($sql, $types, $params);
        $id = $stmt->insert_id;
        $stmt->close();
        return $id ?: true;
    }

    /* ---------------- USERS ---------------- */
    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email, role FROM users ORDER BY id DESC");
    }

    public function deleteUser($id)
    {
        return $this->execute("DELETE FROM users WHERE id = ?", "i", [$id]);
    }

    /* ---------------- KATEGORI ---------------- */
    public function getAllKategori()
    {
        return $this->fetchAll(
            "SELECT k.id, k.nama, COUNT(a.id) AS jumlah_artikel
             FROM kategori k LEFT JOIN artikel a ON a.kategori_id = k.id
             GROUP BY k.id, k.nama ORDER BY k.nama"
        );
    }

    public function getKategoriById($id)
    {
        return $this->fetchOne("SELECT id, nama FROM kategori WHERE id = ?", "i", [$id]);
    }

    public function insertKategori($nama)
    {
        return $this->execute("INSERT INTO kategori (nama) VALUES (?)", "s", [$nama]);
    }

    public function updateKategori($id, $nama)
    {
        return $this->execute("UPDATE kategori SET nama = ? WHERE id = ?", "si", [$nama, $id]);
    }

    public function deleteKategori($id)
    {
        return $this->execute("DELETE FROM kategori WHERE id = ?", "i", [$id]);
    }

    /* ---------------- ARTIKEL ---------------- */
    public function getAllArtikel()
    {
        return $this->fetchAll(
            "SELECT a.id, a.judul, a.status, a.tag, a.created_at, k.nama AS kategori
             FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
             ORDER BY a.id DESC"
        );
    }

    public function getArtikelById($id)
    {
        return $this->fetchOne(
            "SELECT id, judul, kategori_id, status, tag, isi FROM artikel WHERE id = ?",
            "i", [$id]
        );
    }

    public function insertArtikel($judul, $kategoriId, $status, $tag, $isi)
    {
        return $this->execute(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            "sisss", [$judul, $kategoriId ?: null, $status, $tag, $isi]
        );
    }

    public function updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi)
    {
        return $this->execute(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            "sisssi", [$judul, $kategoriId ?: null, $status, $tag, $isi, $id]
        );
    }

    public function deleteArtikel($id)
    {
        return $this->execute("DELETE FROM artikel WHERE id = ?", "i", [$id]);
    }

    public function close()
    {
        $this->conn->close();
    }

    /* ---------------- AUTENTIKASI ---------------- */

public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users WHERE email = ? LIMIT 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc() ?: null;
}

public function registerUser($nama, $email, $passwordHash)
{
    $role = "user";

    $stmt = $this->conn->prepare(
        "INSERT INTO users (nama, email, password_hash, role)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $nama,
        $email,
        $passwordHash,
        $role
    );

    return $stmt->execute();
}

    /* ---------------- API ARTIKEL (Praktikum 12) ---------------- */

    public function getAllArticles()
    {
        return $this->fetchAll(
            "SELECT id, judul, isi, status, tag, created_at
             FROM artikel ORDER BY id DESC"
        );
    }

    public function getArticle($id)
    {
        return $this->fetchOne(
            "SELECT id, judul, isi, status, tag, created_at FROM artikel WHERE id = ?",
            "i", [$id]
        );
    }

    public function createArticle($judul, $isi)
    {
        $stmt = $this->query("INSERT INTO artikel (judul, isi) VALUES (?, ?)", "ss", [$judul, $isi]);
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->query("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?", "ssi", [$judul, $isi, $id]);
        $stmt->close();
        return true;
    }

    /** Mengembalikan jumlah baris yang terhapus. */
    public function deleteArticle($id)
    {
        $stmt = $this->query("DELETE FROM artikel WHERE id = ?", "i", [$id]);
        $rows = $stmt->affected_rows;
        $stmt->close();
        return $rows;
    }
}
