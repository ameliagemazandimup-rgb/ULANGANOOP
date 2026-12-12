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
    <title>Edit Kunjungan - KlinikAmelia</title>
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
        h5 { margin: 0 0 4px 0; font-size: 16px; }
        h6 { margin: 0 0 12px 0; font-size: 14px; }
        .text-muted { color: #6c757d; }
        .card { background: #fff; border: 1px solid #dee2e6; border-radius: 6px; padding: 20px; margin-top: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .row { display: flex; flex-wrap: wrap; margin: 0 -10px; }
        .col-md-6 { width: 50%; padding: 0 10px; margin-bottom: 14px; }
        .col-md-4 { width: 33.333%; padding: 0 10px; margin-bottom: 14px; }
        .form-label { display: block; font-weight: 600; margin-bottom: 5px; }
        .form-control, .form-select { width: 100%; padding: 7px 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 12px; }
        hr { border: 0; border-top: 1px solid #dee2e6; margin: 15px 0; }
        .btn { display: inline-block; padding: 7px 14px; border-radius: 4px; text-decoration: none; font-weight: 500; border: none; cursor: pointer; font-size: 12px; }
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
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Edit Kunjungan</h5>
        <span class="text-muted">Perbarui informasi kunjungan pasien</span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="index.php?module=kunjungan&action=update&id=<?= (int) $kunjungan['idkunjungan']; ?>" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pasien</label>
                        <select name="idpasien" class="form-select" required>
                            <option value="">-- Pilih Pasien --</option>
                            <?php while ($row = mysqli_fetch_assoc($dataPasien)) : ?>
                                <option value="<?= (int) $row['idpasien']; ?>" <?= (int) $kunjungan['idpasien'] === (int) $row['idpasien'] ? 'selected' : ''; ?>>
                                    <?= e($row['namapasien']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Kunjungan</label>
                        <input type="date" name="tanggalkunjungan" class="form-control" value="<?= e($kunjungan['tanggalkunjungan']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Keluhan</label>
                        <textarea name="keluhan" class="form-control" rows="3"><?= e($kunjungan['keluhan']); ?></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Diagnosis</label>
                        <textarea name="diagnosis" class="form-control" rows="3"><?= e($kunjungan['diagnosis']); ?></textarea>
                    </div>
                </div>
                <hr>
                <h6 class="fw-bold mb-3">Informasi Pembayaran</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Total Kunjungan</label>
                        <input type="number" name="totalkunjungan" class="form-control" min="0" value="<?= e($kunjungan['totalkunjungan']); ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jumlah Bayar</label>
                        <input type="number" name="jumlahbayar" class="form-control" min="0" value="<?= e($kunjungan['jumlahbayar']); ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kembalian</label>
                        <input type="number" name="kembalian" class="form-control" min="0" value="<?= e($kunjungan['kembalian']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Pembayaran</label>
                        <select name="statuspembayaran" class="form-select" required>
                            <option value="Belum Bayar" <?= $kunjungan['statuspembayaran'] === 'Belum Bayar' ? 'selected' : ''; ?>>Belum Bayar</option>
                            <option value="Lunas" <?= $kunjungan['statuspembayaran'] === 'Lunas' ? 'selected' : ''; ?>>Lunas</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Kunjungan</label>
                        <select name="statuskunjungan" class="form-select" required>
                            <option value="Proses" <?= $kunjungan['statuskunjungan'] === 'Proses' ? 'selected' : ''; ?>>Proses</option>
                            <option value="Selesai" <?= $kunjungan['statuskunjungan'] === 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-warning">Perbarui</button>
                <a href="index.php?module=kunjungan&action=index" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
<script src="https://jsdelivr.net"></script>
</body>
</html>
