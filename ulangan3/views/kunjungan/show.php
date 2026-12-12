<?php
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kunjungan - KlinikAmelia</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body { font-size: 12px; background-color: #f5f6fa; margin: 0; color: #212529; }
        .navbar { background-color: #0d6efd; color: #fff; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .navbar-brand { color: #fff; font-weight: bold; font-size: 15px; text-decoration: none; }
        .navbar-nav { list-style: none; display: flex; gap: 15px; margin: 0; padding: 0; }
        .nav-link { color: rgba(255,255,255,0.85); text-decoration: none; font-weight: 500; }
        .nav-link.active, .nav-link:hover { color: #fff; font-weight: bold; }
        .navbar-toggler { display: none; }
        .container-fluid { padding: 20px; width: 100%; }
        .d-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        h5 { margin: 0 0 4px 0; font-size: 16px; }
        .text-muted { color: #6c757d; }
        .card { background: #fff; border: 1px solid #dee2e6; border-radius: 6px; margin-bottom: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .card-header { padding: 10px 16px; font-weight: bold; color: #fff; }
        .bg-primary { background-color: #0d6efd; }
        .bg-success { background-color: #198754; }
        .card-body { padding: 16px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #dee2e6; padding: 8px 12px; text-align: left; }
        .table th { width: 200px; background-color: #f8f9fa; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .bg-danger { background-color: #dc3545; color: #fff; }
        .bg-warning { background-color: #ffc107; color: #000; }
        .btn { display: inline-block; padding: 7px 14px; border-radius: 4px; text-decoration: none; font-weight: 500; border: none; cursor: pointer; }
        .btn-warning { background-color: #ffc107; color: #000; }
        .btn-secondary { background-color: #6c757d; color: #fff; margin-left: 5px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div style="display:flex; align-items:center; gap:20px;">
        <a class="navbar-brand fw-bold" href="index.php?module=pasien&action=index">
            <i class="bi bi-hospital"></i> KlinikAmelia
        </a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="index.php?module=pasien&action=index">Data Pasien</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="index.php?module=kunjungan&action=index">Data Kunjungan</a>
            </li>
        </ul>
    </div>
    <span class="navbar-text text-white">Aplikasi KlinikAmelia Paket 3</span>
</nav>

<div class="container-fluid my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">Detail Kunjungan</h5>
            <span class="text-muted">Informasi lengkap riwayat kunjungan pasien</span>
        </div>
        <a href="index.php?module=kunjungan&action=index" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header bg-primary text-white fw-bold">Informasi Kunjungan</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th class="table-light">ID Kunjungan</th>
                        <td><?= (int) $kunjungan['idkunjungan']; ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Nama Pasien</th>
                        <td><?= e($kunjungan['namapasien']); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Tanggal Kunjungan</th>
                        <td><?= e($kunjungan['tanggalkunjungan']); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Keluhan</th>
                        <td><?= nl2br(e($kunjungan['keluhan'])); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Diagnosis</th>
                        <td><?= nl2br(e($kunjungan['diagnosis'])); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Status Kunjungan</th>
                        <td>
                            <?php if ($kunjungan['statuskunjungan'] === 'Selesai') : ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php else : ?>
                                <span class="badge bg-warning text-dark">Proses</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header bg-success text-white fw-bold">Informasi Pembayaran</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th class="table-light">Total Kunjungan</th>
                        <td>Rp <?= number_format((int) $kunjungan['totalkunjungan'], 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Jumlah Bayar</th>
                        <td>Rp <?= number_format((int) $kunjungan['jumlahbayar'], 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Kembalian</th>
                        <td>Rp <?= number_format((int) $kunjungan['kembalian'], 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Status Pembayaran</th>
                        <td>
                            <?php if ($kunjungan['statuspembayaran'] === 'Lunas') : ?>
                                <span class="badge bg-success">Lunas</span>
                            <?php else : ?>
                                <span class="badge bg-danger">Belum Bayar</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <a href="index.php?module=kunjungan&action=edit&id=<?= (int) $kunjungan['idkunjungan']; ?>" class="btn btn-warning">Edit Kunjungan</a>
    <a href="index.php?module=kunjungan&action=index" class="btn btn-secondary">Kembali</a>
</div>
<script src="https://jsdelivr.net"></script>
</body>
</html>
