<?php
namespace App\Controllers;
use App\Models\User;

class AuthController
{
    private User $userModel;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
    }

    public function login(): void
    {
        if (isset($_SESSION['iduser'])) {
            header('Location: index.php?module=dashboard');
            exit;
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                setFlash('danger', 'Token keamanan tidak valid. Silakan coba kembali.');
                header('Location: index.php?module=auth&action=login');
                exit;
            }
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($username === '' || $password === '') {
                setFlash('danger', 'Username dan password wajib diisi.');
                header('Location: index.php?module=auth&action=login');
                exit;
            }
            $user = $this->userModel->getByUsername($username);
            if (!$user || !password_verify($password, $user['password'])) {
                setFlash('danger', 'Username atau password salah.');
                header('Location: index.php?module=auth&action=login');
                exit;
            }
            session_regenerate_id(true);
            $_SESSION['iduser']   = (int) $user['iduser'];
            $_SESSION['namauser'] = $user['namauser'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['foto']     = $user['foto'] ?? null;

            setFlash('success', 'Login berhasil. Selamat datang!');
            header('Location: index.php?module=dashboard');
            exit;
        }
        require VIEW_PATH . '/Auth/login.php';
    }

    public function logout(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Token keamanan tidak valid.');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: index.php?module=auth&action=login');
        exit;
    }
}
