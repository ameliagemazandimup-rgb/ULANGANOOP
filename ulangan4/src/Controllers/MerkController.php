<?php
namespace App\Controllers;
use App\Models\Merk;

class MerkController
{
    private Merk $merkModel;

    public function __construct(Merk $merkModel)
    {
        $this->merkModel = $merkModel;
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
        $dataMerk = $this->merkModel->getAll();
        $statistik = $this->merkModel->getStatistics();
        require VIEW_PATH . 'Merk/index.php';
    }

    public function store(): void
    {
        $this->checkPost();
        $namamerk = trim($_POST['namamerk'] ?? '');
        if ($namamerk === '') $this->flashRedirect('Nama merk wajib diisi.', 'danger', 'index.php?module=merk&action=index');
        if ($this->merkModel->create($namamerk)) {
            $this->flashRedirect('Data merk berhasil ditambahkan.', 'success', 'index.php?module=merk&action=index');
        }
        $this->flashRedirect('Data merk gagal ditambahkan.', 'danger', 'index.php?module=merk&action=index');
    }

    public function show(): void
    {
        $this->checkLogin();
        $idmerk = (int) ($_GET['id'] ?? 0);
        $merk = $this->merkModel->getById($idmerk);
        if (!$merk) $this->flashRedirect('Data merk tidak ditemukan.', 'danger', 'index.php?module=merk&action=index');
        $dataObat = $this->merkModel->getObatByMerk($idmerk);
        require VIEW_PATH . 'Merk/show.php';
    }

    public function edit(): void
    {
        $this->checkLogin();
        $idmerk = (int) ($_GET['id'] ?? 0);
        $merk = $this->merkModel->getById($idmerk);
        if (!$merk) $this->flashRedirect('Data merk tidak ditemukan.', 'danger', 'index.php?module=merk&action=index');
        $dataMerk = $this->merkModel->getAll();
        $statistik = $this->merkModel->getStatistics();
        require VIEW_PATH . 'Merk/edit.php';
    }

    public function update(): void
    {
        $this->checkPost();
        $idmerk = (int) ($_POST['idmerk'] ?? 0);
        $namamerk = trim($_POST['namamerk'] ?? '');
        if ($namamerk === '') $this->flashRedirect('Nama merk wajib diisi.', 'danger', "index.php?module=merk&action=edit&id={$idmerk}");
        if ($this->merkModel->update($idmerk, $namamerk)) {
            $this->flashRedirect('Data merk berhasil diperbarui.', 'success', "index.php?module=merk&action=show&id={$idmerk}");
        }
        $this->flashRedirect('Data merk gagal diperbarui.', 'danger', "index.php?module=merk&action=edit&id={$idmerk}");
    }

    public function delete(): void
    {
        $this->checkPost();
        $idmerk = (int) ($_POST['idmerk'] ?? 0);
        try {
            $this->merkModel->delete($idmerk);
            $this->flashRedirect('Data merk berhasil dihapus.', 'success', 'index.php?module=merk&action=index');
        } catch (\Throwable $e) {
            $this->flashRedirect('Merk tidak dapat dihapus karena masih digunakan oleh data obat.', 'danger', 'index.php?module=merk&action=index');
        }
    }
}
