<?php
namespace App\Controllers;
use App\Models\Pasien;

class PasienController
{
    private Pasien $pasienModel;
    private string $uploadDir;

    public function __construct(Pasien $pasienModel)
    {
        $this->pasienModel = $pasienModel;
        $this->uploadDir = BASE_PATH . '/assets/images/pasien/';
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
        $dataPasien = $this->pasienModel->getAll();
        $statistik = $this->pasienModel->getStatistics();
        require VIEW_PATH . 'Pasien/index.php';
    }

    public function create(): void
    {
        $this->checkLogin();
        require VIEW_PATH . 'Pasien/create.php';
    }

    public function store(): void
    {
        $this->checkPost();
        $namapasien = trim($_POST['namapasien'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        if ($namapasien === '') $this->flashRedirect('Nama pasien wajib diisi.', 'danger', 'index.php?module=pasien&action=create');

        $foto = null;
        try {
            $foto = $this->uploadFoto();
            $this->pasienModel->create($namapasien, $nohp !== '' ? $nohp : null, $alamat !== '' ? $alamat : null, $foto);
            $this->flashRedirect('Data pasien berhasil ditambahkan.', 'success', 'index.php?module=pasien&action=index');
        } catch (\Throwable $e) {
            $this->hapusFoto($foto);
            $this->flashRedirect('Data pasien gagal ditambahkan.', 'danger', 'index.php?module=pasien&action=create');
        }
    }

    public function show(): void
    {
        $this->checkLogin();
        $idpasien = (int) ($_GET['id'] ?? 0);
        $pasien = $this->pasienModel->getById($idpasien);
        if (!$pasien) $this->flashRedirect('Data pasien tidak ditemukan.', 'danger', 'index.php?module=pasien&action=index');
        $kunjungan = $this->pasienModel->getRiwayatKunjungan($idpasien);
        $pendaftaran = $this->pasienModel->getRiwayatPendaftaran($idpasien);
        require VIEW_PATH . 'Pasien/show.php';
    }

    public function edit(): void
    {
        $this->checkLogin();
        $idpasien = (int) ($_GET['id'] ?? 0);
        $pasien = $this->pasienModel->getById($idpasien);
        if (!$pasien) $this->flashRedirect('Data pasien tidak ditemukan.', 'danger', 'index.php?module=pasien&action=index');
        require VIEW_PATH . 'Pasien/edit.php';
    }

    public function update(): void
    {
        $this->checkPost();
        $idpasien = (int) ($_POST['idpasien'] ?? 0);
        $pasien = $this->pasienModel->getById($idpasien);
        if (!$pasien) $this->flashRedirect('Data pasien tidak ditemukan.', 'danger', 'index.php?module=pasien&action=index');

        $namapasien = trim($_POST['namapasien'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $urlEdit = "index.php?module=pasien&action=edit&id={$idpasien}";
        if ($namapasien === '') $this->flashRedirect('Nama pasien wajib diisi.', 'danger', $urlEdit);

        $fotoBaru = null;
        try {
            $fotoBaru = $this->uploadFoto();
            $foto = $fotoBaru ?? $pasien['foto'];
            $this->pasienModel->update($idpasien, $namapasien, $nohp !== '' ? $nohp : null, $alamat !== '' ? $alamat : null, $foto);
            if ($fotoBaru !== null) $this->hapusFoto($pasien['foto']);
            $this->flashRedirect('Data pasien berhasil diperbarui.', 'success', "index.php?module=pasien&action=show&id={$idpasien}");
        } catch (\Throwable $e) {
            if ($fotoBaru) $this->hapusFoto($fotoBaru);
            $this->flashRedirect('Data pasien gagal diperbarui.', 'danger', $urlEdit);
        }
    }

    public function delete(): void
    {
        $this->checkPost();
        $idpasien = (int) ($_POST['idpasien'] ?? 0);
        $pasien = $this->pasienModel->getById($idpasien);
        if (!$pasien) $this->flashRedirect('Data pasien tidak ditemukan.', 'danger', 'index.php?module=pasien&action=index');

        try {
            $this->pasienModel->delete($idpasien);
            $this->hapusFoto($pasien['foto']);
            $this->flashRedirect('Data pasien berhasil dihapus.', 'success', 'index.php?module=pasien&action=index');
        } catch (\Throwable $e) {
            $this->flashRedirect('Pasien tidak dapat dihapus karena masih memiliki riwayat kunjungan/pendaftaran.', 'danger', 'index.php?module=pasien&action=index');
        }
    }
}
