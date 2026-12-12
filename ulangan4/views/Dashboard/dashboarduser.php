<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul ?? 'Dashboard') ?> - <?= APP_NAME ?></title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        body { background-color: #f4f7fb; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background-color: #0b5ed7; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.85); text-decoration: none; padding: 10px 16px; display: block; border-radius: 8px; margin-bottom: 4px; font-size: 0.95rem; }
        .sidebar a:hover, .sidebar a.active { background-color: rgba(255,255,255,0.2); color: #fff; font-weight: 600; }
        .card-stat { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
        .table-card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar p-3">
            <div class="d-flex align-items-center mb-4 px-2 pt-2">
                <i class="bi bi-hospital fs-4 me-2"></i>
                <span class="fs-5 fw-bold"><?= APP_NAME ?></span>
            </div>

            <div class="text-uppercase small text-white-50 px-2 mb-1">Menu Utama</div>
            <a href="index.php?module=dashboard&action=index" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="index.php?module=pendaftarancheckup&action=index"><i class="bi bi-calendar-check me-2"></i> Pendaftaran Checkup</a>
            <a href="index.php?module=kunjungan&action=index"><i class="bi bi-clipboard2-pulse me-2"></i> Kunjungan</a>

            <div class="text-uppercase small text-white-50 px-2 mt-3 mb-1">Data Master</div>
            <a href="index.php?module=pasien&action=index"><i class="bi bi-people me-2"></i> Data Pasien</a>
            <a href="index.php?module=dokter&action=index"><i class="bi bi-person-badge me-2"></i> Data Dokter</a>
            <a href="index.php?module=jadwaldokter&action=index"><i class="bi bi-clock me-2"></i> Jadwal Dokter</a>
            <a href="index.php?module=obat&action=index"><i class="bi bi-capsule me-2"></i> Data Obat</a>
            <a href="index.php?module=merk&action=index"><i class="bi bi-tags me-2"></i> Merk Obat</a>
            <a href="index.php?module=kategori&action=index"><i class="bi bi-grid me-2"></i> Kategori Obat</a>
            <a href="index.php?module=user&action=index"><i class="bi bi-person-gear me-2"></i> Data User</a>

            <div class="text-uppercase small text-white-50 px-2 mt-3 mb-1">Laporan</div>
            <a href="index.php?module=laporan&action=laporanharian"><i class="bi bi-file-earmark-text me-2"></i> Laporan Harian</a>
            <a href="index.php?module=laporan&action=laporanbulanan"><i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan Bulanan</a>
            <a href="index.php?module=laporan&action=laporanobat"><i class="bi bi-box-seam me-2"></i> Laporan Obat</a>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-3 shadow-sm mb-4">
                <div>
                    <h4 class="mb-0 fw-bold text-primary">Dashboard Klinik</h4>
                    <small class="text-muted">Selamat datang kembali, <strong><?= htmlspecialchars($namauser) ?></strong></small>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="index.php?module=landing&action=home" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-house"></i> Beranda Web
                    </a>
                    <form action="index.php?module=auth&action=logout" method="POST" class="m-0">
                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl">
                    <div class="card card-stat p-3">
                        <div class="text-muted small">Total Pasien</div>
                        <div class="fs-3 fw-bold text-primary"><?= $statistik['pasien'] ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl">
                    <div class="card card-stat p-3">
                        <div class="text-muted small">Total Dokter</div>
                        <div class="fs-3 fw-bold text-success"><?= $statistik['dokter'] ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl">
                    <div class="card card-stat p-3">
                        <div class="text-muted small">Total Obat</div>
                        <div class="fs-3 fw-bold text-info"><?= $statistik['obat'] ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl">
                    <div class="card card-stat p-3">
                        <div class="text-muted small">Kunjungan</div>
                        <div class="fs-3 fw-bold text-warning"><?= $statistik['kunjungan'] ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl">
                    <div class="card card-stat p-3">
                        <div class="text-muted small">Pendaftaran Checkup</div>
                        <div class="fs-3 fw-bold text-danger"><?= $statistik['pendaftaran'] ?></div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="card table-card p-3 h-100">
                        <h6 class="fw-bold mb-3"><i class="bi bi-calendar-check text-primary me-2"></i>Pendaftaran Checkup Terakhir</h6>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Pasien</th>
                                        <th>Tgl Periksa</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($pendaftaranTerakhir)): ?>
                                        <tr><td colspan="3" class="text-center text-muted">Belum ada data pendaftaran.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($pendaftaranTerakhir as $row): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['namapasien'] ?? '-') ?></td>
                                                <td><?= htmlspecialchars($row['tanggalperiksa']) ?></td>
                                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['status']) ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card table-card p-3 h-100">
                        <h6 class="fw-bold mb-3"><i class="bi bi-clipboard2-pulse text-success me-2"></i>Kunjungan Terakhir</h6>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Pasien</th>
                                        <th>Dokter</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($kunjunganTerakhir)): ?>
                                        <tr><td colspan="4" class="text-center text-muted">Belum ada data kunjungan.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($kunjunganTerakhir as $row): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['namapasien'] ?? '-') ?></td>
                                                <td><?= htmlspecialchars($row['namadokter'] ?? '-') ?></td>
                                                <td><?= htmlspecialchars($row['tanggalkunjungan']) ?></td>
                                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['statuskunjungan']) ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
Jadwal Praktik Dokter
<?php if (empty($jadwalDokter)): ?><?php else: ?><?php endif; ?>

Dokter	Spesialis	Hari	Jam
Belum ada jadwal dokter.
<?= htmlspecialchars($row['namadokter'] ?? '-') ?>
	<?= htmlspecialchars($row['spesialis'] ?? '-') ?>	<?= htmlspecialchars($row['haripraktik']) ?>	<?= htmlspecialchars($row['jam_mulai']) ?> - <?= htmlspecialchars($row['jam_selesai']) ?>

Obat Stok Menipis
<?php if (empty($obatStokMenipis)): ?><?php else: ?><?php endif; ?>

Nama Obat	Merk	Stok
Belum ada data obat.
<?= htmlspecialchars($row['namaobat']) ?>
	<?= htmlspecialchars($row['namamerk'] ?? '-') ?>	<?= (int) $row['stok'] ?>
