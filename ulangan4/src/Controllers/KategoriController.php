<?php
namespace App\Controllers;
use App\Models\Kategori;

class KategoriController
{
    private Kategori $kategoriModel;

    public function __construct(Kategori $kategoriModel)
    {
        $this->kategoriModel = $kategoriModel;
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

    public function index(): void
    {
        $this->checkLogin();
        $dataKategori = $this->kategoriModel->getAll();
        $statistik = $this->kategoriModel->getStatistics();
        require VIEW_PATH . 'Kategori/index.php';
    }

    public function store(): void
    {
        $this->checkPost();
        $namakategori = trim($_POST['namakategori'] ?? '');
        if ($namakategori === '') $this->flashRedirect('Nama kategori wajib diisi.', 'danger', 'index.php?module=kategori&action=index');
        if ($this->kategoriModel->create($namakategori)) {
            $this->flashRedirect('Data kategori berhasil ditambahkan.', 'success', 'index.php?module=kategori&action=index');
        }
        $this->flashRedirect('Data kategori gagal ditambahkan.', 'danger', 'index.php?module=kategori&action=index');
    }

    public function show(): void
    {
        $this->checkLogin();
        $idkategori = (int) ($_GET['id'] ?? 0);
        $kategori = $this->kategoriModel->getById($idkategori);
        if (!$kategori) $this->flashRedirect('Data kategori tidak ditemukan.', 'danger', 'index.php?module=kategori&action=index');
        $dataObat = $this->kategoriModel->getObatByKategori($idkategori);
        require VIEW_PATH . 'Kategori/show.php';
    }

    public function edit(): void
    {
        $this->checkLogin();
        $idkategori = (int) ($_GET['id'] ?? 0);
        $kategori = $this->kategoriModel->getById($idkategori);
        if (!$kategori) $this->flashRedirect('Data kategori tidak ditemukan.', 'danger', 'index.php?module=kategori&action=index');
        $dataKategori = $this->kategoriModel->getAll();
        $statistik = $this->kategoriModel->getStatistics();
        require VIEW_PATH . 'Kategori/edit.php';
    }

    public function update(): void
    {
        $this->checkPost();
        $idkategori = (int) ($_POST['idkategori'] ?? 0);
        $namakategori = trim($_POST['namakategori'] ?? '');
        if ($namakategori === '') $this->flashRedirect('Nama kategori wajib diisi.', 'danger', "index.php?module=kategori&action=edit&id={$idkategori}");
        if ($this->kategoriModel->update($idkategori, $namakategori)) {
            $this->flashRedirect('Data kategori berhasil diperbarui.', 'success', "index.php?module=kategori&action=show&id={$idkategori}");
        }
        $this->flashRedirect('Data kategori gagal diperbarui.', 'danger', "index.php?module=kategori&action=edit&id={$idkategori}");
    }

    public function delete(): void
    {
        $this->checkPost();
        $idkategori = (int) ($_POST['idkategori'] ?? 0);
        try {
            $this->kategoriModel->delete($idkategori);
            $this->flashRedirect('Data kategori berhasil dihapus.', 'success', 'index.php?module=kategori&action=index');
        } catch (\Throwable $e) {
            $this->flashRedirect('Kategori tidak dapat dihapus karena masih digunakan oleh data obat.', 'danger', 'index.php?module=kategori&action=index');
        }
    }
}
