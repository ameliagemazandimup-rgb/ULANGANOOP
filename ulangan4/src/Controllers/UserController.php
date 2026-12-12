<?php
namespace App\Controllers;
use App\Models\User;

class UserController
{
    private User $userModel;
    private string $uploadDir;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
        $this->uploadDir = BASE_PATH . '/assets/images/user/';
    }

    private function checkLogin(): void { requireLogin(); }

    private function checkPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Token keamanan tidak valid.');
        }
    }

    private function redirect(string $url): void { header("Location: $url"); exit; }

    private function flashRedirect(string $message, string $type, string $url): void
    {
        setFlash($type, $message);
        $this->redirect($url);
    }

    private function validasiProfil(string $namauser, string $username, string $nohp): ?string
    {
        if ($namauser === '' || $username === '') return 'Nama dan username wajib diisi.';
        if (mb_strlen($namauser) > 100) return 'Nama maksimal 100 karakter.';
        if (mb_strlen($username) > 50) return 'Username maksimal 50 karakter.';
        if (!preg_match('/^[a-zA-Z0-9._-]+$/', $username)) return 'Username hanya boleh huruf, angka, titik, underscore, dan strip.';
        if ($nohp !== '' && mb_strlen($nohp) > 15) return 'Nomor HP maksimal 15 karakter.';
        return null;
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
        $dataUser = $this->userModel->getAll();
        $statistik = $this->userModel->getStatistics();
        require VIEW_PATH . '/User/index.php';
    }

    public function create(): void
    {
        $this->checkLogin();
        require VIEW_PATH . '/User/create.php';
    }

    public function store(): void
    {
        $this->checkLogin();
        $this->checkPost();
        $namauser = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');

        $error = $this->validasiProfil($namauser, $username, $nohp);
        if ($error !== null) $this->flashRedirect($error, 'danger', 'index.php?module=user&action=create');
        if ($password === '' || strlen($password) < 8) $this->flashRedirect('Password minimal 8 karakter.', 'danger', 'index.php?module=user&action=create');
        if ($password !== $konfirmasi) $this->flashRedirect('Konfirmasi password tidak sesuai.', 'danger', 'index.php?module=user&action=create');
        if ($this->userModel->usernameExists($username)) $this->flashRedirect('Username sudah digunakan.', 'danger', 'index.php?module=user&action=create');

        $foto = null;
        try {
            $foto = $this->uploadFoto();
            $hashPassword = password_hash($password, PASSWORD_DEFAULT);
            if (!$this->userModel->create($namauser, $username, $hashPassword, $nohp !== '' ? $nohp : null, $alamat !== '' ? $alamat : null, $foto)) {
                throw new \RuntimeException('Data user gagal disimpan.');
            }
            $this->flashRedirect('Pengguna berhasil ditambahkan.', 'success', 'index.php?module=user');
        } catch (\Throwable $e) {
            $this->hapusFoto($foto);
            $this->flashRedirect('Pengguna gagal ditambahkan.', 'danger', 'index.php?module=user&action=create');
        }
    }

    public function show(): void
    {
        $this->checkLogin();
        $iduser = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->getById($iduser);
        if (!$user) $this->flashRedirect('Data pengguna tidak ditemukan.', 'danger', 'index.php?module=user');
        require VIEW_PATH . '/User/show.php';
    }

    public function edit(): void
    {
        $this->checkLogin();
        $iduser = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->getById($iduser);
        if (!$user) $this->flashRedirect('Data pengguna tidak ditemukan.', 'danger', 'index.php?module=user');
        require VIEW_PATH . '/User/edit.php';
    }

    public function update(): void
    {
        $this->checkLogin();
        $this->checkPost();
        $iduser = (int) ($_POST['iduser'] ?? 0);
        $user = $this->userModel->getById($iduser);
        if (!$user) $this->flashRedirect('Data pengguna tidak ditemukan.', 'danger', 'index.php?module=user');

        $namauser = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $urlEdit = "index.php?module=user&action=edit&id=$iduser";

        $error = $this->validasiProfil($namauser, $username, $nohp);
        if ($error !== null) $this->flashRedirect($error, 'danger', $urlEdit);
        if ($this->userModel->usernameExists($username, $iduser)) $this->flashRedirect('Username sudah digunakan pengguna lain.', 'danger', $urlEdit);

        $fotoBaru = null;
        try {
            $fotoBaru = $this->uploadFoto();
            $foto = $fotoBaru ?? $user['foto'];
            if (!$this->userModel->update($iduser, $namauser, $username, $nohp !== '' ? $nohp : null, $alamat !== '' ? $alamat : null, $foto)) {
                throw new \RuntimeException('Data pengguna gagal diperbarui.');
            }
            if ($fotoBaru !== null) $this->hapusFoto($user['foto']);
            if ($iduser === (int) ($_SESSION['iduser'] ?? 0)) {
                $_SESSION['namauser'] = $namauser;
                $_SESSION['username'] = $username;
                $_SESSION['foto'] = $foto;
            }
            $this->flashRedirect('Data pengguna berhasil diperbarui.', 'success', "index.php?module=user&action=show&id=$iduser");
        } catch (\Throwable $e) {
            if ($fotoBaru) $this->hapusFoto($fotoBaru);
            $this->flashRedirect('Data pengguna gagal diperbarui.', 'danger', $urlEdit);
        }
    }

    public function updatePassword(): void
    {
        $this->checkLogin();
        $this->checkPost();
        $iduser = (int) ($_POST['iduser'] ?? 0);
        $user = $this->userModel->getById($iduser);
        if (!$user) $this->flashRedirect('Data pengguna tidak ditemukan.', 'danger', 'index.php?module=user');

        $password = $_POST['password'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';
        $urlEdit = "index.php?module=user&action=edit&id=$iduser";

        if (strlen($password) < 8) $this->flashRedirect('Password minimal 8 karakter.', 'danger', $urlEdit);
        if ($password !== $konfirmasi) $this->flashRedirect('Konfirmasi password tidak sesuai.', 'danger', $urlEdit);

        if ($this->userModel->updatePassword($iduser, password_hash($password, PASSWORD_DEFAULT))) {
            $this->flashRedirect('Password berhasil diperbarui.', 'success', $urlEdit);
        }
        $this->flashRedirect('Password gagal diperbarui.', 'danger', $urlEdit);
    }

    public function delete(): void
    {
        $this->checkLogin();
        $this->checkPost();
        $iduser = (int) ($_POST['iduser'] ?? 0);
        if ($iduser === (int) ($_SESSION['iduser'] ?? 0)) {
            $this->flashRedirect('Tidak dapat menghapus akun yang sedang digunakan.', 'danger', 'index.php?module=user');
        }
        $user = $this->userModel->getById($iduser);
        if (!$user) $this->flashRedirect('Data pengguna tidak ditemukan.', 'danger', 'index.php?module=user');

        try {
            $this->userModel->delete($iduser);
            $this->hapusFoto($user['foto']);
            $this->flashRedirect('Pengguna berhasil dihapus.', 'success', 'index.php?module=user');
        } catch (\Throwable $e) {
            $this->flashRedirect('Pengguna tidak dapat dihapus karena masih digunakan pada kunjungan.', 'danger', 'index.php?module=user');
        }
    }
}
