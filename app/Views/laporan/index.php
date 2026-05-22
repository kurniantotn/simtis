<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - SIMTIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f5f6fa; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; border-left: 4px solid transparent; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; border-left-color: #3498db; color: white; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-0">
            <div class="text-center py-4 border-bottom border-secondary">
                <h5><i class="fas fa-school"></i> SIMTIS</h5>
            </div>
            <div class="mt-2">
                <a href="<?= base_url('dashboard') ?>"><i class="fas fa-home"></i> Dashboard</a>
                <a href="<?= base_url('user') ?>"><i class="fas fa-users"></i> Data User</a>
                <a href="<?= base_url('role') ?>"><i class="fas fa-user-tag"></i> Pengaturan Role</a>
                <a href="<?= base_url('kecamatan') ?>"><i class="fas fa-map-marker-alt"></i> Data Kecamatan</a>
                <a href="<?= base_url('truck') ?>"><i class="fas fa-truck"></i> Data Truk</a>
                <a href="<?= base_url('sopir') ?>"><i class="fas fa-id-card"></i> Data Sopir</a>
                <a href="<?= base_url('tps') ?>"><i class="fas fa-trash-alt"></i> Data TPS</a>
                <a href="<?= base_url('timbangan') ?>"><i class="fas fa-weight-hanging"></i> Timbangan</a>
                <a href="<?= base_url('laporan') ?>" class="active"><i class="fas fa-file-alt"></i> Laporan</a>
                <a href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-10" style="padding: 20px;">
            <h4><i class="fas fa-file-alt"></i> Laporan</h4>
            
            <div class="row mt-4">
                <!-- Laporan Harian -->
                <div class="col-md-4">
                    <div class="card border-primary mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-calendar-day"></i> Laporan Harian</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('laporan/harian') ?>" method="GET">
                                <div class="mb-3">
                                    <label class="form-label">Pilih Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                                    <a href="<?= base_url('laporan/csvHarian?tanggal=' . date('Y-m-d')) ?>" class="btn btn-success"><i class="fas fa-file-csv"></i> Export CSV</a>
                                    <a href="<?= base_url('laporan/pdfHarian?tanggal=' . date('Y-m-d')) ?>" class="btn btn-danger"><i class="fas fa-file-pdf"></i> Export PDF</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Laporan Bulanan -->
                <div class="col-md-4">
                    <div class="card border-success mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Laporan Bulanan</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('laporan/bulanan') ?>" method="GET">
                                <div class="mb-3">
                                    <label class="form-label">Pilih Bulan</label>
                                    <select name="bulan" class="form-control">
                                        <?php for($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?= sprintf('%02d', $i) ?>" <?= date('m') == sprintf('%02d', $i) ? 'selected' : '' ?>><?= bulanindo($i) ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pilih Tahun</label>
                                    <select name="tahun" class="form-control">
                                        <?php for($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                                        <option value="<?= $i ?>" <?= date('Y') == $i ? 'selected' : '' ?>><?= $i ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success">Tampilkan</button>
                                    <a href="<?= base_url('laporan/csvBulanan?bulan=' . date('m') . '&tahun=' . date('Y')) ?>" class="btn btn-success"><i class="fas fa-file-csv"></i> Export CSV</a>
                                    <a href="<?= base_url('laporan/pdfBulanan?bulan=' . date('m') . '&tahun=' . date('Y')) ?>" class="btn btn-danger"><i class="fas fa-file-pdf"></i> Export PDF</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Laporan Tahunan -->
                <div class="col-md-4">
                    <div class="card border-warning mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-calendar"></i> Laporan Tahunan</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('laporan/tahunan') ?>" method="GET">
                                <div class="mb-3">
                                    <label class="form-label">Pilih Tahun</label>
                                    <select name="tahun" class="form-control">
                                        <?php for($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                                        <option value="<?= $i ?>" <?= date('Y') == $i ? 'selected' : '' ?>><?= $i ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-warning">Tampilkan</button>
                                    <a href="<?= base_url('laporan/csvTahunan?tahun=' . date('Y')) ?>" class="btn btn-success"><i class="fas fa-file-csv"></i> Export CSV</a>
                                    <a href="<?= base_url('laporan/pdfTahunan?tahun=' . date('Y')) ?>" class="btn btn-danger"><i class="fas fa-file-pdf"></i> Export PDF</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6 class="mb-0">Total Transaksi Hari Ini</h6>
                            <h2 class="mb-0"><?= number_format($jumlah_hari_ini ?? 0) ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6 class="mb-0">Total Netto Bulan Ini</h6>
                            <h2 class="mb-0"><?= number_format($netto_bulan_ini ?? 0) ?> Kg</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <h6 class="mb-0">Total Pendapatan Tahun Ini</h6>
                            <h2 class="mb-0">Rp <?= number_format($total_tahun_ini ?? 0) ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Helper bulan indo
function bulanindo($bulan) {
    $nama = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $nama[(int)$bulan];
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>