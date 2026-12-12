<?php
namespace App\Models;
use mysqli;
use Throwable;
use RuntimeException;

class Kunjungan
{
    private mysqli $conn;
    private string $table = 'kunjungan';

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function getAll(): array
    {
        $sql = "SELECT k.*, u.namauser, p.namapasien, d.namadokter, d.spesialis, jd.haripraktik, jd.jam_mulai, jd.jam_selesai FROM kunjungan k LEFT JOIN user u ON k.iduser = u.iduser LEFT JOIN pasien p ON k.idpasien = p.idpasien LEFT JOIN dokter d ON k.iddokter = d.iddokter LEFT JOIN jadwaldokter jd ON k.idjadwal = jd.idjadwal ORDER BY k.tanggalkunjungan DESC, k.idkunjungan DESC";
        $result = $this->conn->query($sql);
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $idkunjungan): ?array
    {
        if ($idkunjungan <= 0) {
            return null;
        }
        $sql = "SELECT k.*, u.namauser, p.namapasien, p.nohp AS nohp_pasien, p.alamat AS alamat_pasien, d.namadokter, d.spesialis, jd.haripraktik, jd.jam_mulai, jd.jam_selesai FROM kunjungan k LEFT JOIN user u ON k.iduser = u.iduser LEFT JOIN pasien p ON k.idpasien = p.idpasien LEFT JOIN dokter d ON k.iddokter = d.iddokter LEFT JOIN jadwaldokter jd ON k.idjadwal = jd.idjadwal WHERE k.idkunjungan = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $idkunjungan);
        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }

    public function getApprovedRegistrations(): array
    {
        $sql = "SELECT pc.idpendaftaran, pc.idpasien, pc.idjadwal, pc.tanggalperiksa, pc.keluhan, pc.status, pc.tanggalpengajuan, p.namapasien, p.nohp, d.iddokter, d.namadokter, d.spesialis, jd.haripraktik, jd.jam_mulai, jd.jam_selesai FROM pendaftarancheckup pc INNER JOIN pasien p ON pc.idpasien = p.idpasien INNER JOIN jadwaldokter jd ON pc.idjadwal = jd.idjadwal INNER JOIN dokter d ON jd.iddokter = d.iddokter WHERE pc.status = 'Disetujui' AND pc.idkunjungan IS NULL ORDER BY pc.tanggalperiksa ASC, pc.tanggalpengajuan ASC";
        $result = $this->conn->query($sql);
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getApprovedRegistrationById(int $idpendaftaran): ?array
    {
        if ($idpendaftaran <= 0) {
            return null;
        }
        $sql = "SELECT pc.idpendaftaran, pc.idpasien, pc.idjadwal, pc.tanggalperiksa, pc.keluhan, pc.status, p.namapasien, p.nohp, d.iddokter, d.namadokter, d.spesialis, jd.haripraktik, jd.jam_mulai, jd.jam_selesai FROM pendaftarancheckup pc INNER JOIN pasien p ON pc.idpasien = p.idpasien INNER JOIN jadwaldokter jd ON pc.idjadwal = jd.idjadwal INNER JOIN dokter d ON jd.iddokter = d.iddokter WHERE pc.idpendaftaran = ? AND pc.status = 'Disetujui' AND pc.idkunjungan IS NULL";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $idpendaftaran);
        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }

    public function createFromRegistration(int $idpendaftaran, int $iduser, string $diagnosis = ''): int|false
    {
        if ($idpendaftaran <= 0 || $iduser <= 0) {
            return false;
        }
        try {
            $this->conn->begin_transaction();
            $sql = "SELECT pc.idpendaftaran, pc.idpasien, pc.idjadwal, pc.tanggalperiksa, pc.keluhan, pc.status, pc.idkunjungan, jd.iddokter FROM pendaftarancheckup pc INNER JOIN jadwaldokter jd ON pc.idjadwal = jd.idjadwal WHERE pc.idpendaftaran = ? FOR UPDATE";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException('Gagal menyiapkan data pendaftaran.');
            }
            $stmt->bind_param('i', $idpendaftaran);
            if (!$stmt->execute()) {
                throw new RuntimeException('Gagal mengambil data pendaftaran.');
            }
            $pendaftaran = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$pendaftaran || $pendaftaran['status'] !== 'Disetujui' || $pendaftaran['idkunjungan'] !== null) {
                throw new RuntimeException('Pendaftaran tidak tersedia atau sudah diproses menjadi kunjungan.');
            }

            $sql = "INSERT INTO kunjungan (iduser, idpasien, iddokter, idjadwal, tanggalkunjungan, keluhan, diagnosis, totalkunjungan, jumlahbayar, kembalian, statuspembayaran, statuskunjungan) VALUES (?, ?, ?, ?, ?, ?, ?, 0, 0, 0, 'Belum Bayar', 'Proses')";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException('Gagal menyiapkan data kunjungan.');
            }
            $idpasien = (int) $pendaftaran['idpasien'];
            $iddokter = (int) $pendaftaran['iddokter'];
            $idjadwal = (int) $pendaftaran['idjadwal'];
            $tanggal = $pendaftaran['tanggalperiksa'];
            $keluhan = $pendaftaran['keluhan'];

            $stmt->bind_param('iiiisss', $iduser, $idpasien, $iddokter, $idjadwal, $tanggal, $keluhan, $diagnosis);
            if (!$stmt->execute()) {
                throw new RuntimeException('Gagal menyimpan data kunjungan.');
            }
            $idkunjungan = (int) $this->conn->insert_id;
            $stmt->close();

            if ($idkunjungan <= 0) {
                throw new RuntimeException('ID kunjungan tidak berhasil dibuat.');
            }

            $sql = "UPDATE pendaftarancheckup SET idkunjungan = ? WHERE idpendaftaran = ? AND status = 'Disetujui' AND idkunjungan IS NULL";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException('Gagal menyiapkan hubungan pendaftaran.');
            }
            $stmt->bind_param('ii', $idkunjungan, $idpendaftaran);
            if (!$stmt->execute() || $stmt->affected_rows !== 1) {
                throw new RuntimeException('Pendaftaran gagal dihubungkan dengan kunjungan.');
            }
            $stmt->close();

            $this->conn->commit();
            return $idkunjungan;
        } catch (Throwable $e) {
            try {
                $this->conn->rollback();
            } catch (Throwable $rollbackError) {
                error_log('Kunjungan::createFromRegistration rollback - ' . $rollbackError->getMessage());
            }
            error_log('Kunjungan::createFromRegistration - ' . $e->getMessage());
            return false;
        }
    }

    public function update(int $idkunjungan, string $diagnosis, string $statuskunjungan): bool
    {
        $statusValid = ['Proses', 'Selesai'];
        if ($idkunjungan <= 0 || !in_array($statuskunjungan, $statusValid, true)) {
            return false;
        }
        $sql = "UPDATE kunjungan SET diagnosis = ?, statuskunjungan = ? WHERE idkunjungan = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ssi', $diagnosis, $statuskunjungan, $idkunjungan);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function updateTotalDanPembayaran(int $idkunjungan, int $total, int $jumlahbayar): bool
    {
        $kembalian = max(0, $jumlahbayar - $total);
        $status = ($total > 0 && $jumlahbayar >= $total) ? 'Lunas' : 'Belum Bayar';
        $sql = "UPDATE kunjungan SET totalkunjungan = ?, jumlahbayar = ?, kembalian = ?, statuspembayaran = ? WHERE idkunjungan = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('iiisi', $total, $jumlahbayar, $kembalian, $status, $idkunjungan);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function delete(int $idkunjungan): bool
    {
        if ($idkunjungan <= 0) {
            return false;
        }
        try {
            $this->conn->begin_transaction();
            $stmt = $this->conn->prepare("SELECT idkunjungan FROM kunjungan WHERE idkunjungan = ? FOR UPDATE");
            $stmt->bind_param('i', $idkunjungan);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$data) {
                throw new RuntimeException('Data kunjungan tidak ditemukan.');
            }

            $stmt = $this->conn->prepare("SELECT COUNT(*) AS jumlah FROM detilkunjungan WHERE idkunjungan = ?");
            $stmt->bind_param('i', $idkunjungan);
            $stmt->execute();
            $jumlahDetail = (int) $stmt->get_result()->fetch_assoc()['jumlah'];
            $stmt->close();
            if ($jumlahDetail > 0) {
                throw new RuntimeException('Kunjungan tidak dapat dihapus karena sudah memiliki detail obat.');
            }

            $stmt = $this->conn->prepare("UPDATE pendaftarancheckup SET idkunjungan = NULL WHERE idkunjungan = ?");
            $stmt->bind_param('i', $idkunjungan);
            $stmt->execute();
            $stmt->close();

            $stmt = $this->conn->prepare("DELETE FROM kunjungan WHERE idkunjungan = ?");
            $stmt->bind_param('i', $idkunjungan);
            if (!$stmt->execute() || $stmt->affected_rows !== 1) {
                $stmt->close();
                throw new RuntimeException('Data kunjungan gagal dihapus.');
            }
            $stmt->close();

            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            try {
                $this->conn->rollback();
} catch (Throwable $rollbackError) {
}
error_log('Kunjungan::delete - ' . $e->getMessage());
return false;
}
}
}
