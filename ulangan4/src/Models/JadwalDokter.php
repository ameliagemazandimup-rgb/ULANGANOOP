<?php
namespace App\Models;
use mysqli;

class JadwalDokter
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function getAll(): array
    {
        $sql = "SELECT jd.idjadwal, jd.iddokter, jd.haripraktik, jd.jam_mulai, jd.jam_selesai, d.namadokter, d.spesialis, d.foto FROM jadwaldokter jd INNER JOIN dokter d ON jd.iddokter = d.iddokter ORDER BY FIELD(jd.haripraktik, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jd.jam_mulai ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getStatistics(): array
    {
        $sql = "SELECT COUNT(*) AS total_jadwal, COUNT(DISTINCT iddokter) AS total_dokter, COUNT(DISTINCT haripraktik) AS total_hari FROM jadwaldokter";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc() ?: ['total_jadwal' => 0, 'total_dokter' => 0, 'total_hari' => 0];
    }

    public function getById(int $idjadwal): ?array
    {
        $sql = "SELECT jd.idjadwal, jd.iddokter, jd.haripraktik, jd.jam_mulai, jd.jam_selesai, d.namadokter, d.spesialis, d.foto FROM jadwaldokter jd INNER JOIN dokter d ON jd.iddokter = d.iddokter WHERE jd.idjadwal = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idjadwal);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }

    public function createMany(int $iddokter, array $daftarJadwal): bool
    {
        if ($iddokter <= 0 || empty($daftarJadwal)) {
            return false;
        }
        foreach ($daftarJadwal as $index => $jadwal) {
            if (!is_array($jadwal) || !isset($jadwal['hari'], $jadwal['mulai'], $jadwal['selesai']) || !is_string($jadwal['hari']) || !is_string($jadwal['mulai']) || !is_string($jadwal['selesai'])) {
                throw new \InvalidArgumentException('Data jadwal nomor ' . ($index + 1) . ' tidak valid.');
            }
        }
        $stmtCek = null;
        $stmtInsert = null;
        $this->conn->begin_transaction();
        try {
            $sqlCek = "SELECT idjadwal FROM jadwaldokter WHERE iddokter = ? AND haripraktik = ? AND jam_mulai < ? AND jam_selesai > ? LIMIT 1";
            $stmtCek = $this->conn->prepare($sqlCek);

            $sqlInsert = "INSERT INTO jadwaldokter (iddokter, haripraktik, jam_mulai, jam_selesai) VALUES (?, ?, ?, ?)";
            $stmtInsert = $this->conn->prepare($sqlInsert);

            foreach ($daftarJadwal as $index => $jadwal) {
                $hari = $jadwal['hari'];
                $mulai = $jadwal['mulai'];
                $selesai = $jadwal['selesai'];

                $stmtCek->bind_param("isss", $iddokter, $hari, $selesai, $mulai);
                $stmtCek->execute();
                $bentrok = $stmtCek->get_result()->fetch_assoc();
                if ($bentrok) {
                    throw new \RuntimeException('Jadwal nomor ' . ($index + 1) . ' bentrok dengan jadwal praktik lainnya.');
                }

                $stmtInsert->bind_param("isss", $iddokter, $hari, $mulai, $selesai);
                $stmtInsert->execute();
            }
            $this->conn->commit();
            return true;
        } catch (\Throwable $e) {
            $this->conn->rollback();
            throw $e;
        } finally {
            if ($stmtCek instanceof \mysqli_stmt) {
                $stmtCek->close();
            }
            if ($stmtInsert instanceof \mysqli_stmt) {
                $stmtInsert->close();
            }
        }
    }

    public function update(int $idjadwal, int $iddokter, string $haripraktik, string $jam_mulai, string $jam_selesai): bool
    {
        $sqlCek = "SELECT idjadwal FROM jadwaldokter WHERE iddokter = ? AND haripraktik = ? AND jam_mulai < ? AND jam_selesai > ? AND idjadwal != ? LIMIT 1";
        $stmtCek = $this->conn->prepare($sqlCek);
        $stmtCek->bind_param("isssi", $iddokter, $haripraktik, $jam_selesai, $jam_mulai, $idjadwal);
        $stmtCek->execute();
        $bentrok = $stmtCek->get_result()->fetch_assoc();
        $stmtCek->close();
        if ($bentrok) {
            throw new \RuntimeException('Jadwal bentrok dengan jadwal praktik lainnya.');
        }

        $sql = "UPDATE jadwaldokter SET iddokter = ?, haripraktik = ?, jam_mulai = ?, jam_selesai = ? WHERE idjadwal = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isssi", $iddokter, $haripraktik, $jam_mulai, $jam_selesai, $idjadwal);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function delete(int $idjadwal): bool
    {
        $sql = "DELETE FROM jadwaldokter WHERE idjadwal = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idjadwal);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getByDokter(int $iddokter): array
    {
        $sql = "SELECT jd.idjadwal, jd.iddokter, jd.haripraktik, jd.jam_mulai, jd.jam_selesai, d.namadokter, d.spesialis FROM jadwaldokter jd INNER JOIN dokter d ON jd.iddokter = d.iddokter WHERE jd.iddokter = ? ORDER BY FIELD(jd.haripraktik, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jd.jam_mulai ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $iddokter);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
}
