<?php
namespace App\Controllers;
use mysqli;

class DashboardController
{
    private mysqli $koneksi;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function index()
    {
        if (!isset($_SESSION['iduser'])) {
            header('Location: index.php?module=auth&action=login');
            exit;
        }
        $iduser = (int) $_SESSION['iduser'];
        $stmt = $this->koneksi->prepare("SELECT iduser, namauser, username, foto FROM user WHERE iduser = ?");
        $stmt->bind_param("i", $iduser);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$user) {
            session_destroy();
            header('Location: index.php?module=auth&action=login');
            exit;
        }
        $namauser = $user['namauser'];
        $foto = $user['foto'];

        $statistik = [];
        $tabel = ['pasien' => 'pasien', 'dokter' => 'dokter', 'obat' => 'obat', 'kunjungan' => 'kunjungan', 'pendaftaran' => 'pendaftarancheckup'];
        foreach ($tabel as $key => $namaTabel) {
            $result = $this->koneksi->query("SELECT COUNT(*) AS total FROM {$namaTabel}");
            $statistik[$key] = (int) $result->fetch_assoc()['total'];
        }

        $result = $this->koneksi->query("SELECT k.idkunjungan, k.tanggalkunjungan, k.statuskunjungan, p.namapasien, d.namadokter FROM kunjungan k LEFT JOIN pasien p ON k.idpasien = p.idpasien LEFT JOIN dokter d ON k.iddokter = d.iddokter ORDER BY k.tanggalkunjungan DESC, k.idkunjungan DESC LIMIT 10");
        $kunjunganTerakhir = $result->fetch_all(MYSQLI_ASSOC);

        $result = $this->koneksi->query("SELECT pc.idpendaftaran, pc.tanggalpengajuan, pc.tanggalperiksa, pc.status, p.namapasien FROM pendaftarancheckup pc LEFT JOIN pasien p ON pc.idpasien = p.idpasien ORDER BY pc.tanggalpengajuan DESC, pc.idpendaftaran DESC LIMIT 10");
        $pendaftaranTerakhir = $result->fetch_all(MYSQLI_ASSOC);

        $result = $this->koneksi->query("SELECT j.idjadwal, j.haripraktik, j.jam_mulai, j.jam_selesai, d.namadokter, d.spesialis FROM jadwaldokter j LEFT JOIN dokter d ON j.iddokter = d.iddokter ORDER BY FIELD(j.haripraktik, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), j.jam_mulai LIMIT 10");
        $jadwalDokter = $result->fetch_all(MYSQLI_ASSOC);

        $result = $this->koneksi->query("SELECT o.idobat, o.namaobat, o.stok, o.harga, m.namamerk, k.namakategori FROM obat o LEFT JOIN merk m ON o.idmerk = m.idmerk LEFT JOIN kategori k ON o.idkategori = k.idkategori ORDER BY o.namaobat ASC LIMIT 10");
        $daftarObat = $result->fetch_all(MYSQLI_ASSOC);

        $result = $this->koneksi->query("SELECT o.idobat, o.namaobat, o.stok, m.namamerk FROM obat o LEFT JOIN merk m ON o.idmerk = m.idmerk ORDER BY o.stok ASC, o.namaobat ASC LIMIT 10");
        $obatStokMenipis = $result->fetch_all(MYSQLI_ASSOC);

        $judul = 'Dashboard';
        $zona = 'user';
        require __DIR__ . '/../../views/Dashboard/dashboarduser.php';
    }
}
