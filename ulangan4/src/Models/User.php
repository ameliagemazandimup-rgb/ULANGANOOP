<?php
namespace App\Models;
use mysqli;

class User
{
    private mysqli $conn;
    private string $table = "user";

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function getAll(): array
    {
        $sql = "SELECT iduser, namauser, username, nohp, alamat, foto FROM {$this->table} ORDER BY iduser DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $iduser): ?array
    {
        $sql = "SELECT iduser, namauser, username, nohp, alamat, foto FROM {$this->table} WHERE iduser = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $iduser);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }

    public function getByUsername(string $username): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }

    public function usernameExists(string $username, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $sql = "SELECT iduser FROM {$this->table} WHERE username = ? AND iduser != ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $username, $excludeId);
        } else {
            $sql = "SELECT iduser FROM {$this->table} WHERE username = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $username);
        }
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function create(string $namauser, string $username, string $password, ?string $nohp = null, ?string $alamat = null, ?string $foto = null): bool
    {
        $sql = "INSERT INTO {$this->table} (namauser, username, password, nohp, alamat, foto) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $namauser, $username, $password, $nohp, $alamat, $foto);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function update(int $iduser, string $namauser, string $username, ?string $nohp, ?string $alamat, ?string $foto): bool
    {
        $sql = "UPDATE {$this->table} SET namauser = ?, username = ?, nohp = ?, alamat = ?, foto = ? WHERE iduser = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssi", $namauser, $username, $nohp, $alamat, $foto, $iduser);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function updatePassword(int $iduser, string $password): bool
    {
        $sql = "UPDATE {$this->table} SET password = ? WHERE iduser = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $password, $iduser);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function delete(int $iduser): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE iduser = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $iduser);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getStatistics(): array
    {
        $sql = "SELECT COUNT(*) AS total_user, MAX(iduser) AS user_terbaru FROM {$this->table}";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc() ?: ['total_user' => 0, 'user_terbaru' => null];
    }
}
