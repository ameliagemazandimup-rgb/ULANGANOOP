<?php require_once VIEW_PATH . 'component/header.php'; ?>
<?php require_once VIEW_PATH . 'component/landing/navbar.php'; ?>

<div class="container-fluid px-4 my-4">
    <div class="p-5 mb-5 text-white rounded-4" style="background: linear-gradient(135deg, #0d6efd, #0a58ca);">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3">Selamat Datang di Klinik Amelia</span>
                <h1 class="display-5 fw-bold mb-3">Kesehatan Anda,<br>Prioritas Kami</h1>
                <p class="mb-4">Klinik Amelia menyediakan layanan pemeriksaan kesehatan dengan dukungan tenaga medis profesional dan pelayanan yang ramah.</p>
                <a href="index.php?module=landing&action=daftardokter" class="btn btn-light text-primary fw-bold px-4 py-2 me-2">Lihat Dokter</a>
                <a href="index.php?module=landing&action=daftarobat" class="btn btn-outline-light fw-bold px-4 py-2">Daftar Obat</a>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <i class="bi bi-hospital" style="font-size: 120px;"></i>
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <h3 class="fw-bold">Layanan Klinik</h3>
        <p class="text-muted">Berbagai layanan untuk mendukung kesehatan Anda.</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100 rounded-4">
                <i class="bi bi-people-fill text-primary fs-1 mb-3"></i>
                <h5 class="fw-bold">Pemeriksaan Kesehatan</h5>
                <p class="text-muted small">Layanan pemeriksaan kesehatan oleh dokter sesuai jadwal praktik.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100 rounded-4">
                <i class="bi bi-calendar2-check-fill text-primary fs-1 mb-3"></i>
                <h5 class="fw-bold">Pendaftaran Checkup</h5>
                <p class="text-muted small">Kemudahan mengajukan pendaftaran pemeriksaan kesehatan di Klinik Amelia.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100 rounded-4">
                <i class="bi bi-capsule-pill text-primary fs-1 mb-3"></i>
                <h5 class="fw-bold">Informasi Obat</h5>
                <p class="text-muted small">Informasi berbagai jenis obat yang tersedia di Klinik Amelia.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once VIEW_PATH . 'component/landing/footer.php'; ?>
<?php require_once VIEW_PATH . 'component/footerjs.php'; ?>
