<?php
namespace App\Models;
use mysqli;

class DetilKunjungan
{
    private mysqli $conn;
    private string $table = 'detilkunjungan';

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    public function getAll(): array
    {
        $sql = "SELECT dk.*, o.namaobat, p.namapasien FROM {$this->table} dk INNER JOIN obat o ON dk.idobat = o.idobat INNER JOIN kunjungan k ON dk.idkunjungan = k.idkunjungan INNER JOIN pasien p ON k.idpasien = p.idpasien ORDER BY dk.iddetilkunjungan DESC";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getByKunjungan(int $idkunjungan): array
    {
        if ($idkunjungan <= 0) {
            return [];
        }
        $sql = "SELECT dk.iddetilkunjungan, dk.idkunjungan, dk.idobat, dk.jumlah, dk.harga, dk.subtotal, dk.aturanpakai, o.namaobat, o.foto, o.stok AS stoktersisa FROM {$this->table} dk INNER JOIN obat o ON dk.idobat = o.idobat WHERE dk.idkunjungan = ? ORDER BY dk.iddetilkunjungan ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $idkunjungan);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }

    public function getById(int $iddetilkunjungan): ?array
    {
        if ($iddetilkunjungan <= 0) {
            return null;
        }
        $sql = "SELECT dk.iddetilkunjungan, dk.idkunjungan, dk.idobat, dk.jumlah, dk.harga, dk.subtotal, dk.aturanpakai, o.namaobat, o.foto, o.stok AS stoktersisa FROM {$this->table} dk INNER JOIN obat o ON dk.idobat = o.idobat WHERE dk.iddetilkunjungan = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $iddetilkunjungan);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }

    public function create(int $idkunjungan, int $idobat, int $jumlah, int $harga, int $subtotal, string $aturanpakai): int|false
    {
        $aturanpakai = trim($aturanpakai);
        if ($idkunjungan <= 0 || $idobat <= 0 || $jumlah <= 0 || $harga < 0 || $subtotal < 0 || $aturanpakai === '') {
            return false;
        }
        $sql = "INSERT INTO {$this->table} (idkunjungan, idobat, jumlah, harga, subtotal, aturanpakai) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('iiiiis', $idkunjungan, $idobat, $jumlah, $harga, $subtotal, $aturanpakai);
        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }
        $iddetilkunjungan = $stmt->insert_id;
        $stmt->close();
        return $iddetilkunjungan > 0 ? $iddetilkunjungan : false;
    }

    public function update(int $iddetilkunjungan, int $idkunjungan, int $idobat, int $jumlah, int $harga, int $subtotal, string $aturanpakai): bool
    {
        $sql = "UPDATE {$this->table} SET idkunjungan = ?, idobat = ?, jumlah = ?, harga = ?, subtotal = ?, aturanpakai = ? WHERE iddetilkunjungan = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('iiiiisi', $idkunjungan, $idobat, $jumlah, $harga, $subtotal, $aturanpakai, $iddetilkunjungan);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function delete(int $iddetilkunjungan): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE iddetilkunjungan = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $iddetilkunjungan);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function kurangiStok(int $idobat, int $jumlah): bool
    {
        $sql = "UPDATE obat SET stok = stok - ? WHERE idobat = ? AND stok >= ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('iii', $jumlah, $idobat, $jumlah);
        $stmt->execute();
        $ok = $stmt->affected_rows > 0;
        $stmt->close();
        return $ok;
    }

    public function tambahStok(int $idobat, int $jumlah): bool
    {
        $sql = "UPDATE obat SET stok = stok + ? WHERE idobat = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $jumlah, $idobat);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getTotalByKunjungan(int $idkunjungan): int
    {
        if ($idkunjungan <= 0) {
            return 0;
        }
        $sql = "SELECT COALESCE(SUM(subtotal), 0) AS total FROM {$this->table} WHERE idkunjungan = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $idkunjungan);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return (int) ($data['total'] ?? 0);
    }
}