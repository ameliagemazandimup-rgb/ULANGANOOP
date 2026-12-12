<?php
namespace App\Controllers;
use App\Models\JadwalDokter;
use App\Models\Dokter;
use Throwable;
use RuntimeException;

class JadwalDokterController
{
    private JadwalDokter $jadwalModel;
    private Dokter $dokterModel;
    private array $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function __construct(JadwalDokter $jadwalModel, Dokter $dokterModel)
    {
        $this->jadwalModel = $jadwalModel;
        $this->dokterModel = $dokterModel;
    }

    private function redirect(string $action = 'index', int $id = 0): void
    {
        $url = 'index.php?module=jadwaldokter&action=' . $action . ($id > 0 ? '&id=' . $id : '');
        header('Location: ' . $url);
        exit;
    }

    private function validatePost(): void
    {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('405 - Metode tidak diizinkan.'); }
        verifyCsrfToken($_POST['csrf_token'] ?? '');
    }

    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require VIEW_PATH . 'JadwalDokter/' . $view . '.php';
    }

    public function index(): void
    {
        requireLogin();
        $this->render('index', [
            'title' => 'Data Jadwal Dokter',
            'jadwal' => $this->jadwalModel->getAll(),
            'statistik' => $this->jadwalModel->getStatistics()
        ]);
    }

    public function create(): void
    {
        requireLogin();
        $this->render('create', [
            'title' => 'Tambah Jadwal Dokter',
            'dokter' => $this->dokterModel->getAll(),
            'hari' => $this->hari
        ]);
    }

    public function store(): void
    {
        $this->validatePost();
        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        $hari = $_POST['haripraktik'] ?? [];
        $jamMulai = $_POST['jam_mulai'] ?? [];
        $jamSelesai = $_POST['jam_selesai'] ?? [];

        if ($iddokter <= 0 || empty($hari)) {
            setFlash('danger', 'Dokter dan jadwal wajib diisi.');
            $this->redirect('create');
        }

        $daftarJadwal = [];
        foreach ($hari as $i => $h) {
            $m = $jamMulai[$i] ?? '';
            $s = $jamSelesai[$i] ?? '';
            if ($s <= $m) {
                setFlash('danger', 'Jam selesai harus lebih besar daripada jam mulai.');
                $this->redirect('create');
            }
            $daftarJadwal[] = ['hari' => $h, 'mulai' => $m . ':00', 'selesai' => $s . ':00'];
        }

        try {
            $this->jadwalModel->createMany($iddokter, $daftarJadwal);
            setFlash('success', 'Jadwal praktik berhasil ditambahkan.');
            $this->redirect('index');
        } catch (Throwable $e) {
            setFlash('danger', $e->getMessage());
            $this->redirect('create');
        }
    }

    public function show(): void
    {
        requireLogin();
        $idjadwal = (int) ($_GET['id'] ?? 0);
        $jadwal = $this->jadwalModel->getById($idjadwal);
        if (!$jadwal) { setFlash('danger', 'Jadwal tidak ditemukan.'); $this->redirect('index'); }
        $this->render('show', ['title' => 'Detail Jadwal Dokter', 'jadwal' => $jadwal]);
    }

    public function edit(): void
    {
        requireLogin();
        $idjadwal = (int) ($_GET['id'] ?? 0);
        $jadwal = $this->jadwalModel->getById($idjadwal);
        if (!$jadwal) { setFlash('danger', 'Jadwal tidak ditemukan.'); $this->redirect('index'); }
        $this->render('edit', [
            'title' => 'Edit Jadwal Dokter',
            'jadwal' => $jadwal,
            'dokter' => $this->dokterModel->getAll(),
            'hari' => $this->hari
        ]);
    }

    public function update(): void
    {
        $this->validatePost();
        $idjadwal = (int) ($_POST['idjadwal'] ?? 0);
        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        $hari = $_POST['haripraktik'] ?? '';
        $mulai = $_POST['jam_mulai'] ?? '';
        $selesai = $_POST['jam_selesai'] ?? '';

        if ($selesai <= $mulai) {
            setFlash('danger', 'Jam selesai harus lebih besar dari jam mulai.');
            $this->redirect('edit', $idjadwal);
        }

        try {
            $this->jadwalModel->update($idjadwal, $iddokter, $hari, $mulai . ':00', $selesai . ':00');
            setFlash('success', 'Jadwal praktik berhasil diperbarui.');
            $this->redirect('index');
        } catch (Throwable $e) {
            setFlash('danger', $e->getMessage());
            $this->redirect('edit', $idjadwal);
        }
    }

    public function delete(): void
    {
        $this->validatePost();
        $idjadwal = (int) ($_POST['idjadwal'] ?? 0);
        try {
            $this->jadwalModel->delete($idjadwal);
            setFlash('success', 'Jadwal berhasil dihapus.');
        } catch (Throwable $e) {
            setFlash('danger', 'Jadwal tidak dapat dihapus karena masih digunakan.');
        }
        $this->redirect('index');
    }
}
