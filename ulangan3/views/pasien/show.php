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
    <title>Detail Pasien - KlinikAmelia</title>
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
        .card { background: #fff; border: 1px solid #dee2e6; border-radius: 6px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .text-center { text-align: center; margin-bottom: 20px; }
        .foto-pasien { width: 140px; height: 140px; object-fit: cover; border-radius: 8px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .table th, .table td { border: 1px solid #dee2e6; padding: 8px 12px; text-align: left; }
        .table th { width: 200px; background-color: #f8f9fa; }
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
                <a class="nav-link active" href="index.php?module=pasien&action=index">Data Pasien</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?module=kunjungan&action=index">Data Kunjungan</a>
            </li>
        </ul>
    </div>
    <span class="navbar-text text-white">Aplikasi KlinikAmelia Paket 3</span>
</nav>

<div class="container-fluid my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">Detail Pasien</h5>
            <span class="text-muted">Informasi lengkap pasien</span>
        </div>
        <a href="index.php?module=pasien&action=index" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="text-center mb-4">
                <img src="assets/images/pasien/<?= e($pasien['foto']); ?>" class="foto-pasien" alt="Foto pasien">
                <h5 class="fw-bold mt-2 mb-1"><?= e($pasien['namapasien']); ?></h5>
                <span class="text-muted">ID Pasien: <?= (int) $pasien['idpasien']; ?></span>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th class="table-light">Nama Pasien</th>
                        <td><?= e($pasien['namapasien']); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Username</th>
                        <td><?= e($pasien['username']); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Usia</th>
                        <td><?= e($pasien['usia']); ?> tahun</td>
                    </tr>
                    <tr>
                        <th class="table-light">Alergi Obat</th>
                        <td><?= e($pasien['alergi']); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Jenis Kelamin</th>
                        <td><?= e($pasien['jeniskelamin']); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Alamat</th>
                        <td><?= nl2br(e($pasien['alamat'])); ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Nomor HP</th>
                        <td><?= e($pasien['nohp']); ?></td>
                    </tr>
                </table>
            </div>

            <a href="index.php?module=pasien&action=edit&id=<?= (int) $pasien['idpasien']; ?>" class="btn btn-warning">Edit Pasien</a>
            <a href="index.php?module=pasien&action=index" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
<script src="https://jsdelivr.net"></script>
</body>
</html>
