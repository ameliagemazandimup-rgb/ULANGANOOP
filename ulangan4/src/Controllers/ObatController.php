<?php
namespace App\Controllers;
use App\Models\Obat;

class ObatController
{
    private Obat $obatModel;
    private string $uploadDir;

    public function __construct(Obat $obatModel)
    {
        $this->obatModel = $obatModel;
        $this->uploadDir = BASE_PATH . '/assets/images/obat/';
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
        $dataObat = $this->obatModel->getAll();
        $statistik = $this->obatModel->getStatistics();
        require VIEW_PATH . 'Obat/index.php';
    }

    public function create(): void
    {
        $this->checkLogin();
        $dataMerk = $this->obatModel->getAllMerk();
        $dataKategori = $this->obatModel->getAllKategori();
        require VIEW_PATH . 'Obat/create.php';
    }

    public function store(): void
    {
        $this->checkPost();
        $idmerk = (int) ($_POST['idmerk'] ?? 0);
        $idkategori = (int) ($_POST['idkategori'] ?? 0);
        $namaobat = trim($_POST['namaobat'] ?? '');
        $harga = (int) ($_POST['harga'] ?? 0);
        $tanggalstok = trim($_POST['tanggalstok'] ?? '');
        $stok = (int) ($_POST['stok'] ?? 0);

        if ($idmerk <= 0 || $idkategori <= 0 || $namaobat === '') {
            $this->flashRedirect('Merk, kategori, dan nama obat wajib diisi.', 'danger', 'index.php?module=obat&action=create');
        }

        $foto = null;
        try {
            $foto = $this->uploadFoto();
            $this->obatModel->create($idmerk, $idkategori, $namaobat, $harga, $tanggalstok !== '' ? $tanggalstok : null, $stok, $foto);
            $this->flashRedirect('Data obat berhasil ditambahkan.', 'success', 'index.php?module=obat&action=index');
        } catch (\Throwable $e) {
            $this->hapusFoto($foto);
            $this->flashRedirect('Data obat gagal ditambahkan.', 'danger', 'index.php?module=obat&action=create');
        }
    }

    public function show(): void
    {
        $this->checkLogin();
        $idobat = (int) ($_GET['id'] ?? 0);
        $obat = $this->obatModel->getById($idobat);
        if (!$obat) $this->flashRedirect('Data obat tidak ditemukan.', 'danger', 'index.php?module=obat&action=index');
        require VIEW_PATH . 'Obat/show.php';
    }

    public function edit(): void
    {
        $this->checkLogin();
        $idobat = (int) ($_GET['id'] ?? 0);
        $obat = $this->obatModel->getById($idobat);
        if (!$obat) $this->flashRedirect('Data obat tidak ditemukan.', 'danger', 'index.php?module=obat&action=index');
        $dataMerk = $this->obatModel->getAllMerk();
        $dataKategori = $this->obatModel->getAllKategori();
        require VIEW_PATH . 'Obat/edit.php';
    }

    public function update(): void
    {
        $this->checkPost();
        $idobat = (int) ($_POST['idobat'] ?? 0);
        $obat = $this->obatModel->getById($idobat);
        if (!$obat) $this->flashRedirect('Data obat tidak ditemukan.', 'danger', 'index.php?module=obat&action=index');

        $idmerk = (int) ($_POST['idmerk'] ?? 0);
        $idkategori = (int) ($_POST['idkategori'] ?? 0);
        $namaobat = trim($_POST['namaobat'] ?? '');
        $harga = (int) ($_POST['harga'] ?? 0);
        $tanggalstok = trim($_POST['tanggalstok'] ?? '');
        $stok = (int) ($_POST['stok'] ?? 0);
        $urlEdit = "index.php?module=obat&action=edit&id={$idobat}";

        $fotoBaru = null;
        try {
            $fotoBaru = $this->uploadFoto();
            $foto = $fotoBaru ?? $obat['foto'];
            $this->obatModel->update($idobat, $idmerk, $idkategori, $namaobat, $harga, $tanggalstok !== '' ? $tanggalstok : null, $stok, $foto);
            if ($fotoBaru !== null) $this->hapusFoto($obat['foto']);
            $this->flashRedirect('Data obat berhasil diperbarui.', 'success', "index.php?module=obat&action=show&id={$idobat}");
        } catch (\Throwable $e) {
            if ($fotoBaru) $this->hapusFoto($fotoBaru);
            $this->flashRedirect('Data obat gagal diperbarui.', 'danger', $urlEdit);
        }
    }

    public function delete(): void
    {
        $this->checkPost();
        $idobat = (int) ($_POST['idobat'] ?? 0);
        $obat = $this->obatModel->getById($idobat);
        if (!$obat) $this->flashRedirect('Data obat tidak ditemukan.', 'danger', 'index.php?module=obat&action=index');

        try {
            $this->obatModel->delete($idobat);
            $this->hapusFoto($obat['foto']);
            $this->flashRedirect('Data obat berhasil dihapus.', 'success', 'index.php?module=obat&action=index');
        } catch (\Throwable $e) {
            $this->flashRedirect('Obat tidak dapat dihapus karena masih digunakan pada transaksi.', 'danger', 'index.php?module=obat&action=index');
        }
    }
}
