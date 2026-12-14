<?php
/**
 * Class Database - mengelola koneksi dan operasi data (MySQLi).
 * Semua operasi yang menerima input memakai prepared statement.
 */
class Database
{
    protected $conn;

    /** Nomor error terakhir (1062 = data duplikat). */
    public $lastErrno = 0;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // ---------- users (Latihan 3) ----------
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email, role FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ---------- autentikasi (Praktikum 11) ----------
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
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // ---------- barang (CRUD utama) ----------
    public function getAllBarang()
    {
        $result = $this->conn->query(
            "SELECT id, kode, nama, kategori, harga, stok FROM barang ORDER BY id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarang($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, kode, nama, kategori, harga, stok FROM barang WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertBarang($kode, $nama, $kategori, $harga, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO barang (kode, nama, kategori, harga, stok) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssii", $kode, $nama, $kategori, $harga, $stok);
        $ok = $stmt->execute();
        $this->lastErrno = $stmt->errno;
        return $ok;
    }

    public function updateBarang($id, $kode, $nama, $kategori, $harga, $stok)
    {
        $stmt = $this->conn->prepare(
            "UPDATE barang SET kode = ?, nama = ?, kategori = ?, harga = ?, stok = ? WHERE id = ?"
        );
        $stmt->bind_param("sssiii", $kode, $nama, $kategori, $harga, $stok, $id);
        $ok = $stmt->execute();
        $this->lastErrno = $stmt->errno;
        return $ok;
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM barang WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }

    private function apiPrepare($sql)
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            // MYSQLI_REPORT_OFF: prepare() mengembalikan false, bukan exception
            throw new RuntimeException($this->conn->error);
        }
        return $stmt;
    }

    private function apiCastBarang(array $row): array
    {
        $row['id']    = (int) $row['id'];
        $row['harga'] = (float) $row['harga'];
        $row['stok']  = (int) $row['stok'];
        return $row;
    }

    public function apiGetAllBarang(): array
    {
        $result = $this->conn->query(
            "SELECT id, kode, nama, kategori, harga, stok FROM barang ORDER BY id DESC"
        );
        if (!$result) {
            throw new RuntimeException($this->conn->error);
        }
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $this->apiCastBarang($row);
        }
        return $data;
    }

    public function apiGetBarangById(int $id): ?array
    {
        $stmt = $this->apiPrepare(
            "SELECT id, kode, nama, kategori, harga, stok FROM barang WHERE id = ?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? $this->apiCastBarang($row) : null;
    }

    public function apiCreateBarang(string $kode, string $nama, string $kategori, float $harga, int $stok)
    {
        $this->lastErrno = 0;
        $stmt = $this->apiPrepare(
            "INSERT INTO barang (kode, nama, kategori, harga, stok) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('sssdi', $kode, $nama, $kategori, $harga, $stok);
        $ok = $stmt->execute();
        $this->lastErrno = $stmt->errno;
        $id = $stmt->insert_id;
        $stmt->close();
        return $ok ? $id : false;
    }

    public function apiUpdateBarang(int $id, string $kode, string $nama, string $kategori, float $harga, int $stok): bool
    {
        $this->lastErrno = 0;
        $stmt = $this->apiPrepare(
            "UPDATE barang SET kode = ?, nama = ?, kategori = ?, harga = ?, stok = ? WHERE id = ?"
        );
        $stmt->bind_param('sssdii', $kode, $nama, $kategori, $harga, $stok, $id);
        $ok = $stmt->execute();
        $this->lastErrno = $stmt->errno;
        $stmt->close();
        return $ok;
    }

    public function apiDeleteBarang(int $id): int
    {
        $stmt = $this->apiPrepare("DELETE FROM barang WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }
}
