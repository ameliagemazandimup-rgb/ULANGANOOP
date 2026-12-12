<?php
namespace App\Controllers;
use mysqli;
use RuntimeException;

class LandingController
{
    private mysqli $koneksi;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function home(): void
    {
        $judul = 'Beranda';
        $zona = 'public';
        $dokter = $this->ambilDokter(4);
        $obat = $this->ambilObat(4);
        require __DIR__ . '/../../views/Landing/home.php';
    }

    public function daftardokter(): void
    {
        $judul = 'Daftar Dokter';
        $zona = 'public';
        $dokter = $this->ambilDokter();
        require __DIR__ . '/../../views/Landing/daftardokter.php';
    }

    public function detildokter(): void
    {
        $judul = 'Detil Dokter';
        $zona = 'public';
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(404);
            echo '<h1>404 - Dokter tidak ditemukan</h1>';
            return;
        }
        $sql = "SELECT * FROM dokter WHERE iddokter = ?";
        $stmt = $this->koneksi->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $dokter = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$dokter) {
            http_response_code(404);
            echo '<h1>404 - Dokter tidak ditemukan</h1>';
            return;
        }

        $sqlJadwal = "SELECT * FROM jadwaldokter WHERE iddokter = ? ORDER BY FIELD(haripraktik, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam_mulai ASC";
        $stmtJ = $this->koneksi->prepare($sqlJadwal);
        $stmtJ->bind_param('i', $id);
        $stmtJ->execute();
        $jadwal = $stmtJ->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmtJ->close();

        require __DIR__ . '/../../views/Landing/detildokter.php';
    }

    public function daftarobat(): void
    {
        $judul = 'Daftar Obat';
        $zona = 'public';
        $obat = $this->ambilObat();
        require __DIR__ . '/../../views/Landing/daftarobat.php';
    }

    public function detilobat(): void
    {
        $judul = 'Detil Obat';
        $zona = 'public';
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(404);
            echo '<h1>404 - Obat tidak ditemukan</h1>';
            return;
        }
        $sql = "SELECT obat.*, merk.namamerk, kategori.namakategori FROM obat LEFT JOIN merk ON obat.idmerk = merk.idmerk LEFT JOIN kategori ON obat.idkategori = kategori.idkategori WHERE obat.idobat = ?";
        $stmt = $this->koneksi->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $obat = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$obat) {
            http_response_code(404);
            echo '<h1>404 - Obat tidak ditemukan</h1>';
            return;
        }
        require __DIR__ . '/../../views/Landing/detilobat.php';
    }

    public function kontak(): void
    {
        $judul = 'Kontak';
        $zona = 'public';
        require __DIR__ . '/../../views/Landing/kontak.php';
    }

    public function tentang(): void
    {
        $judul = 'Tentang Klinik';
        $zona = 'public';
        require __DIR__ . '/../../views/Landing/tentang.php';
    }

    private function ambilDokter(?int $limit = null): array
    {
        if ($limit !== null) {
            $sql = "SELECT * FROM dokter ORDER BY namadokter ASC LIMIT ?";
            $stmt = $this->koneksi->prepare($sql);
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $data;
        }
        $sql = "SELECT * FROM dokter ORDER BY namadokter ASC";
        $result = $this->koneksi->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    private function ambilObat(?int $limit = null): array
    {
        $sql = "SELECT obat.*, merk.namamerk, kategori.namakategori FROM obat LEFT JOIN merk ON obat.idmerk = merk.idmerk LEFT JOIN kategori ON obat.idkategori = kategori.idkategori ORDER BY obat.namaobat ASC";
        if ($limit !== null) {
            $sql .= " LIMIT ?";
            $stmt = $this->koneksi->prepare($sql);
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $data;
        }
        $result = $this->koneksi->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
