<?php
class Database
{
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $conn;

    public function __construct()
    {
        $this->getConfig();
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name);
        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    private function getConfig()
    {
        include __DIR__ . "/../config.php";
        $this->host     = $config['host'];
        $this->user     = $config['username'];
        $this->password = $config['password'];
        $this->db_name  = $config['db_name'];
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function get($table, $where = null)
    {
        $whereSql = $where ? " WHERE " . $where : "";
        $sql = "SELECT * FROM " . $table . $whereSql;
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_assoc() : null;
    }

    public function insert($table, $data)
    {
        if (!is_array($data) || empty($data)) {
            return false;
        }
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($data), '?');
        $types = str_repeat('s', count($data));
        $values = array_values($data);

        $sql = "INSERT INTO {$table} (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $placeholders) . ")";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param($types, ...$values);
        return $stmt->execute();
    }

    public function update($table, $data, $whereColumn, $whereValue)
    {
        if (!is_array($data) || empty($data)) {
            return false;
        }
        $setParts = [];
        $values = [];
        foreach ($data as $col => $val) {
            $setParts[] = "{$col} = ?";
            $values[] = $val;
        }
        $values[] = $whereValue;
        $types = str_repeat('s', count($values));

        $sql = "UPDATE {$table} SET " . implode(", ", $setParts) . " WHERE {$whereColumn} = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param($types, ...$values);
        return $stmt->execute();
    }

    public function delete($table, $whereColumn, $whereValue)
    {
        $sql = "DELETE FROM {$table} WHERE {$whereColumn} = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $whereValue);
        return $stmt->execute();
    }

    // =========================================================================
    // Helper CRUD Artikel (Prepared Statements)
    // =========================================================================
    public function getAllArtikel()
    {
        $sql = "SELECT id, judul, isi, penulis, created_at FROM artikel ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, isi, penulis, created_at FROM artikel WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    // =========================================================================
    // Method Praktikum 11: Autentikasi & Manajemen Pengguna
    // =========================================================================
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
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
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function getAllUsers()
    {
        $sql = "SELECT id, nama, email, role, created_at FROM users ORDER BY id ASC";
        $result = $this->conn->query($sql);
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function updateUserRole($id, $role)
    {
        if (!in_array($role, ['user', 'admin'], true)) {
            return false;
        }
        $stmt = $this->conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $role, $id);
        return $stmt->execute();
    }
}
