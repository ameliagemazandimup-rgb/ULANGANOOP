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
    <title>Edit Pasien - KlinikAmelia</title>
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
        .text-muted { color: #6c757d; }
        .card { background: #fff; border: 1px solid #dee2e6; border-radius: 6px; padding: 20px; margin-top: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .row { display: flex; flex-wrap: wrap; margin: 0 -10px; }
        .col-md-6 { width: 50%; padding: 0 10px; margin-bottom: 14px; }
        .form-label { display: block; font-weight: 600; margin-bottom: 5px; }
        .form-control, .form-select { width: 100%; padding: 7px 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 12px; }
        .foto-pasien { width: 110px; height: 110px; object-fit: cover; border-radius: 7px; display: block; margin-bottom: 8px; }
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
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Edit Pasien</h5>
        <span class="text-muted">Perbarui informasi pasien</span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="index.php?module=pasien&action=update&id=<?= (int) $pasien['idpasien']; ?>" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pasien</label>
                        <input type="text" name="namapasien" class="form-control" maxlength="100" value="<?= e($pasien['namapasien']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" maxlength="100" value="<?= e($pasien['username']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Usia</label>
                        <input type="number" name="usia" class="form-control" min="1" value="<?= e($pasien['usia']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Alergi Obat</label>
                        <input type="text" name="alergi" class="form-control" maxlength="255" placeholder="Contoh: Mual, Gatal, Bengkak, Sesak Napas" value="<?= e($pasien['alergi']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jeniskelamin" class="form-select" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" <?= $pasien['jeniskelamin'] === 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $pasien['jeniskelamin'] === 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"><?= e($pasien['alamat']); ?></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="nohp" class="form-control" maxlength="15" value="<?= e($pasien['nohp']); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label d-block">Foto Saat Ini</label>
                        <img src="assets/images/pasien/<?= e($pasien['foto']); ?>" class="foto-pasien mb-2" alt="Foto pasien">
                        <label class="form-label d-block mt-2">Ganti Foto Pasien</label>
                        <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.</small>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-warning">Perbarui</button>
                <a href="index.php?module=pasien&action=index" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
<script src="https://jsdelivr.net"></script>
</body>
</html>
