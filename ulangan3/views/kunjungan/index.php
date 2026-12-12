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
    <title>Data Kunjungan - KlinikAmelia</title>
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
        .card { background: #fff; border: 1px solid #dee2e6; border-radius: 6px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .btn { display: inline-block; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-weight: 500; border: none; cursor: pointer; }
        .btn-sm { padding: 4px 8px; font-size: 11px; }
        .btn-primary { background-color: #0d6efd; color: #fff; }
        .btn-info { background-color: #0dcaf0; color: #fff; }
        .btn-warning { background-color: #ffc107; color: #000; }
        .btn-danger { background-color: #dc3545; color: #fff; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .bg-success { background-color: #198754; color: #fff; }
        .bg-danger { background-color: #dc3545; color: #fff; }
        .bg-warning { background-color: #ffc107; color: #000; }
        .table-responsive { overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; margin-top: 5px; background: #fff; }
        .table th, .table td { border: 1px solid #dee2e6; padding: 8px 10px; text-align: left; vertical-align: middle; white-space: nowrap; }
        .table thead th { background-color: #cfe2ff; color: #052c65; font-weight: bold; }
        .table tbody tr:nth-child(even) { background-color: #f8f9fa; }
        .table tbody tr:hover { background-color: #e9ecef; }
        .text-center { text-align: center !important; }
        .gap-1 { display: flex; justify-content: center; gap: 4px; }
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
            <h5 class="fw-bold mb-1">Data Kunjungan</h5>
            <span class="text-muted">Daftar riwayat kunjungan pasien</span>
        </div>
        <a href="index.php?module=kunjungan&action=create" class="btn btn-primary">+ Tambah Kunjungan</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>Nama Pasien</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Keluhan</th>
                            <th>Diagnosis</th>
                            <th>Total Kunjungan</th>
                            <th>Jumlah Bayar</th>
                            <th>Kembalian</th>
                            <th>Status Pembayaran</th>
                            <th>Status Kunjungan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($dataKunjungan)) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= e($row['namapasien']); ?></td>
                                <td><?= e($row['tanggalkunjungan']); ?></td>
                                <td><?= e($row['keluhan']); ?></td>
                                <td><?= e($row['diagnosis']); ?></td>
                                <td>Rp <?= number_format((int) $row['totalkunjungan'], 0, ',', '.'); ?></td>
                                <td>Rp <?= number_format((int) $row['jumlahbayar'], 0, ',', '.'); ?></td>
                                <td>Rp <?= number_format((int) $row['kembalian'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($row['statuspembayaran'] === 'Lunas') : ?>
                                        <span class="badge bg-success">Lunas</span>
                                    <?php else : ?>
                                        <span class="badge bg-danger">Belum Bayar</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['statuskunjungan'] === 'Selesai') : ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php else : ?>
                                        <span class="badge bg-warning text-dark">Proses</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="gap-1">
                                        <a href="index.php?module=kunjungan&action=show&id=<?= (int) $row['idkunjungan']; ?>" class="btn btn-info btn-sm text-white">Detail</a>
                                        <a href="index.php?module=kunjungan&action=edit&id=<?= (int) $row['idkunjungan']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="index.php?module=kunjungan&action=delete&id=<?= (int) $row['idkunjungan']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kunjungan ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($dataKunjungan) === 0) : ?>
                            <tr>
                                <td colspan="11" class="text-center text-muted">Belum ada data kunjungan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://jsdelivr.net"></script>
</body>
</html>
