<?php
namespace App\Controllers;
use App\Models\Dokter;

class DokterController
{
    private Dokter $dokterModel;
    private string $uploadDir;

    public function __construct(Dokter $dokterModel)
    {
        $this->dokterModel = $dokterModel;
        $this->uploadDir = BASE_PATH . '/assets/images/dokter/';
    }

    private function checkLogin(): void { requireLogin(); }

    private function checkPost(): void
    {
        $this->checkLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Metode tidak diizinkan.'); }
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) { http_response_code(403); exit('Token keamanan tidak valid.'); }
    }

    private function redirect(string $url): void { header("Location: {$url}"); exit; }

    private function flashRedirect(string $message, string $type, string $url): void
    {
        setFlash($type, $message);
        $this->redirect($url);
    }

    private function uploadFoto(): ?string
    {
        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) return null;
        $file = $_FILES['foto'];
        if ($file['error'] !== UPLOAD_ERR_OK) throw new \RuntimeException('Upload foto gagal.');
        if ($file['size'] > 2 * 1024 * 1024) throw new \RuntimeException('Ukuran foto maksimal 2 MB.');
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) throw new \RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
        if (!is_dir($this->uploadDir)) mkdir($this->uploadDir, 0755, true);
        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $this->uploadDir . $filename)) throw new \RuntimeException('Foto gagal disimpan.');
        return $filename;
    }

    private function hapusFoto(?string $filename): void
    {
        if (!$filename) return;
        $path = $this->uploadDir . basename($filename);
        if (is_file($path)) unlink($path);
    }

    public function index(): void
    {
        $this->checkLogin();
        $dataDokter = $this->dokterModel->getAll();
        $statistik = $this->dokterModel->getStatistics();
        require VIEW_PATH . 'Dokter/index.php';
    }

    public function create(): void
    {
        $this->checkLogin();
        require VIEW_PATH . 'Dokter/create.php';
    }

    public function store(): void
    {
        $this->checkPost();
        $namadokter = trim($_POST['namadokter'] ?? '');
        $spesialis = trim($_POST['spesialis'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        if ($namadokter === '') $this->flashRedirect('Nama dokter wajib diisi.', 'danger', 'index.php?module=dokter&action=create');

        $foto = null;
        try {
            $foto = $this->uploadFoto();
            $this->dokterModel->create($namadokter, $spesialis !== '' ? $spesialis : null, $nohp !== '' ? $nohp : null, $alamat !== '' ? $alamat : null, $foto);
            $this->flashRedirect('Data dokter berhasil ditambahkan.', 'success', 'index.php?module=dokter&action=index');
        } catch (\Throwable $e) {
            $this->hapusFoto($foto);
            $this->flashRedirect('Data dokter gagal ditambahkan.', 'danger', 'index.php?module=dokter&action=create');
        }
    }

    public function show(): void
    {
        $this->checkLogin();
        $iddokter = (int) ($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) $this->flashRedirect('Data dokter tidak ditemukan.', 'danger', 'index.php?module=dokter&action=index');
        $jadwal = $this->dokterModel->getRiwayatJadwal($iddokter);
        $kunjungan = $this->dokterModel->getRiwayatKunjungan($iddokter);
        $pendaftaran = $this->dokterModel->getRiwayatPendaftaran($iddokter);
        require VIEW_PATH . 'Dokter/show.php';
    }

    public function edit(): void
    {
        $this->checkLogin();
        $iddokter = (int) ($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) $this->flashRedirect('Data dokter tidak ditemukan.', 'danger', 'index.php?module=dokter&action=index');
        require VIEW_PATH . 'Dokter/edit.php';
    }

    public function update(): void
    {
        $this->checkPost();
        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) $this->flashRedirect('Data dokter tidak ditemukan.', 'danger', 'index.php?module=dokter&action=index');

        $namadokter = trim($_POST['namadokter'] ?? '');
        $spesialis = trim($_POST['spesialis'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $urlEdit = "index.php?module=dokter&action=edit&id={$iddokter}";

        $fotoBaru = null;
        try {
            $fotoBaru = $this->uploadFoto();
            $foto = $fotoBaru ?? $dokter['foto'];
            $this->dokterModel->update($iddokter, $namadokter, $spesialis !== '' ? $spesialis : null, $nohp !== '' ? $nohp : null, $alamat !== '' ? $alamat : null, $foto);
            if ($fotoBaru !== null) $this->hapusFoto($dokter['foto']);
            $this->flashRedirect('Data dokter berhasil diperbarui.', 'success', "index.php?module=dokter&action=show&id={$iddokter}");
        } catch (\Throwable $e) {
            if ($fotoBaru) $this->hapusFoto($fotoBaru);
            $this->flashRedirect('Data dokter gagal diperbarui.', 'danger', $urlEdit);
        }
    }

    public function delete(): void
    {
        $this->checkPost();
        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) $this->flashRedirect('Data dokter tidak ditemukan.', 'danger', 'index.php?module=dokter&action=index');

        try {
            $this->dokterModel->delete($iddokter);
            $this->hapusFoto($dokter['foto']);
            $this->flashRedirect('Data dokter berhasil dihapus.', 'success', 'index.php?module=dokter&action=index');
        } catch (\Throwable $e) {
            $this->flashRedirect('Dokter tidak dapat dihapus karena masih memiliki jadwal atau riwayat.', 'danger', 'index.php?module=dokter&action=index');
        }
    }
}
