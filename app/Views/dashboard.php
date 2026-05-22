<?php $uri = service('uri'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIMTIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f5f6fa; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; border-left: 4px solid transparent; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; border-left-color: #3498db; color: white; }
        .stat-card { border-radius: 10px; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .chart-card { border-radius: 10px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="text-center py-4 border-bottom border-secondary">
                <h5><i class="fas fa-school"></i> SIMTIS</h5>
            </div>
            <div class="mt-2">
                <a href="<?= base_url('dashboard') ?>" class="<?= $uri->getSegment(1) == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-home"></i> Dashboard</a>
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

        <!-- Content -->
        <div class="col-md-10" style="padding: 20px;">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4><i class="fas fa-home"></i> Dashboard</h4>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted">Halo,</span>
                    <strong><?= session()->get('nama') ?></strong>
                    <span class="badge bg-primary"><?= strtoupper(session()->get('role')) ?></span>
                </div>
            </div>

            <!-- Alert Message -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <!-- Total User -->
                <div class="col-md-3">
                    <a href="<?= base_url('user') ?>" class="text-decoration-none">
                        <div class="card stat-card p-3" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total User</p>
                                    <h2 class="mb-0 fw-bold"><?= $total_user ?? 0 ?></h2>
                                </div>
                                <div class="stat-icon bg-primary bg-opacity-10">
                                    <i class="fas fa-users text-primary fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Truk -->
                <div class="col-md-3">
                    <a href="<?= base_url('truck') ?>" class="text-decoration-none">
                        <div class="card stat-card p-3" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Truk</p>
                                    <h2 class="mb-0 fw-bold"><?= $total_truck ?? 0 ?></h2>
                                </div>
                                <div class="stat-icon bg-success bg-opacity-10">
                                    <i class="fas fa-truck text-success fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Sopir -->
                <div class="col-md-3">
                    <a href="<?= base_url('sopir') ?>" class="text-decoration-none">
                        <div class="card stat-card p-3" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Sopir</p>
                                    <h2 class="mb-0 fw-bold"><?= $total_sopir ?? 0 ?></h2>
                                </div>
                                <div class="stat-icon bg-warning bg-opacity-10">
                                    <i class="fas fa-id-card text-warning fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total TPS -->
                <div class="col-md-3">
                    <a href="<?= base_url('tps') ?>" class="text-decoration-none">
                        <div class="card stat-card p-3" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total TPS</p>
                                    <h2 class="mb-0 fw-bold"><?= $total_tps ?? 0 ?></h2>
                                </div>
                                <div class="stat-icon bg-danger bg-opacity-10">
                                    <i class="fas fa-trash-alt text-danger fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Ringkasan Timbangan -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card stat-card p-3 bg-success bg-opacity-10">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-success mb-1">Berat Netto Hari Ini</p>
                                <h3 class="mb-0 fw-bold text-success"><?= number_format($berat_netto_hari_ini ?? 0, 0, ',', '.') ?> Kg</h3>
                                <small class="text-muted"><?= $jumlah_transaksi_hari_ini ?? 0 ?> transaksi</small>
                            </div>
                            <div class="stat-icon bg-success">
                                <i class="fas fa-weight-hanging text-white fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card p-3 bg-info bg-opacity-10">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-info mb-1">Berat Netto Bulan Ini</p>
                                <h3 class="mb-0 fw-bold text-info"><?= number_format($berat_netto_bulan_ini ?? 0, 0, ',', '.') ?> Kg</h3>
                                <small class="text-muted"><?= number_format($total_pendapatan_bulan_ini ?? 0, 0, ',', '.') ?> pendapatan</small>
                            </div>
                            <div class="stat-icon bg-info">
                                <i class="fas fa-chart-line text-white fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card p-3 bg-warning bg-opacity-10">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-warning mb-1">Total Semua</p>
                                <h3 class="mb-0 fw-bold text-warning"><?= number_format($berat_netto_total ?? 0, 0, ',', '.') ?> Kg</h3>
                                <small class="text-muted"><?= $total_transaksi ?? 0 ?> total transaksi</small>
                            </div>
                            <div class="stat-icon bg-warning">
                                <i class="fas fa-archive text-white fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Section -->
            <div class="row">
                <!-- Grafik Harian -->
                <div class="col-md-8">
                    <div class="card chart-card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-chart-line"></i> Grafik Berat Netto Harian (7 Hari Terakhir)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="chartHarian" height="100"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Total Harian Summary -->
                <div class="col-md-4">
                    <div class="card chart-card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-calendar-day"></i> Ringkasan Harian</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Total 7 Hari</span>
                                <strong><?= number_format($total_netto_7_hari ?? 0, 0, ',', '.') ?> Kg</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Rata-rata/Hari</span>
                                <strong><?= number_format($rata_rata_harian ?? 0, 0, ',', '.') ?> Kg</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Transaksi 7 Hari</span>
                                <strong><?= $total_transaksi_7_hari ?? 0 ?></strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Pendapatan 7 Hari</span>
                                <strong class="text-success">Rp <?= number_format($pendapatan_7_hari ?? 0, 0, ',', '.') ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Grafik Bulanan -->
                <div class="col-md-6">
                    <div class="card chart-card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Grafik Berat Netto Bulanan (12 Bulan)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="chartBulanan" height="150"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Grafik Tahunan -->
                <div class="col-md-6">
                    <div class="card chart-card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Grafik Berat Netto Tahunan</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="chartTahunan" height="150"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Transaksi Terbaru -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card chart-card">
                        <div class="card-header bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-list"></i> Transaksi Terbaru</h5>
                                <a href="<?= base_url('timbangan') ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Ticket</th>
                                            <th>Tanggal</th>
                                            <th>No. Polisi</th>
                                            <th>TPS</th>
                                            <th class="text-end">Berat 1</th>
                                            <th class="text-end">Berat 2</th>
                                            <th class="text-end">Netto</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($transaksi_terbaru)): ?>
                                            <?php foreach ($transaksi_terbaru as $row): ?>
                                            <tr>
                                                <td><strong><?= $row['ticket'] ?></strong></td>
                                                <td><?= date('d-m-Y', strtotime($row['tanggal_timbang1'])) ?></td>
                                                <td><span class="badge bg-dark"><?= $row['nomor_polisi'] ?></span></td>
                                                <td><?= $row['nama_tps'] ?></td>
                                                <td class="text-end"><?= number_format($row['berat1'], 0, ',', '.') ?></td>
                                                <td class="text-end"><?= number_format($row['berat2'], 0, ',', '.') ?></td>
                                                <td class="text-end"><strong><?= number_format($row['berat_netto'], 0, ',', '.') ?></strong></td>
                                                <td class="text-end"><strong>Rp <?= number_format($row['total'], 0, ',', '.') ?></strong></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="8" class="text-center">Belum ada transaksi</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Chart.js Configuration
    Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
    Chart.defaults.color = '#666';

    // Data dari PHP
    const labelsHarian = <?= json_encode($labels_harian ?? []) ?>;
    const dataHarian = <?= json_encode($data_harian ?? []) ?>;
    const labelsBulanan = <?= json_encode($labels_bulanan ?? []) ?>;
    const dataBulanan = <?= json_encode($data_bulanan ?? []) ?>;
    const dataTahunan = <?= json_encode($data_tahunan ?? []) ?>;
    const labelsTahunan = <?= json_encode($labels_tahunan ?? []) ?>;

    // ========== Grafik Harian (Line Chart) ==========
    const ctxHarian = document.getElementById('chartHarian').getContext('2d');
    new Chart(ctxHarian, {
        type: 'line',
        data: {
            labels: labelsHarian,
            datasets: [{
                label: 'Berat Netto (Kg)',
                data: dataHarian,
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderWidth: 3,
                                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#3498db',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                }
            }
        }
    });

    // ========== Grafik Bulanan (Bar Chart) ==========
    const ctxBulanan = document.getElementById('chartBulanan').getContext('2d');
    new Chart(ctxBulanan, {
        type: 'bar',
        data: {
            labels: labelsBulanan,
            datasets: [{
                label: 'Berat Netto (Kg)',
                data: dataBulanan,
                backgroundColor: [
                    '#3498db', '#2ecc71', '#e74c3c', '#f39c12',
                    '#9b59b6', '#1abc9c', '#34495e', '#e67e22',
                    '#2ecc71', '#3498db', '#9b59b6', '#f39c12'
                ],
                borderRadius: 5,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                }
            }
        }
    });

    // ========== Grafik Tahunan (Pie/Doughnut Chart) ==========
    const ctxTahunan = document.getElementById('chartTahunan').getContext('2d');
    new Chart(ctxTahunan, {
        type: 'doughnut',
        data: {
            labels: labelsTahunan,
            datasets: [{
                data: dataTahunan,
                backgroundColor: [
                    '#3498db', '#2ecc71', '#e74c3c', '#f39c12',
                    '#9b59b6', '#1abc9c', '#34495e', '#e67e22'
                ],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        boxWidth: 15,
                        padding: 15
                    }
                }
            },
            cutout: '60%'
        }
    });
</script>
</body>
</html>