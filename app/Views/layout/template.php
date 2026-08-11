<?php 
$uri = service('uri');
$title = $title ?? 'SIMTIS - Sistem Informasi Manajemen Timbangan Sampah';
$active = $active ?? '';

// daftar sub-menu yang termasuk grup Master
$masterMenus = ['user', 'role', 'kecamatan', 'truck', 'sopir', 'tps'];
$isLaporanActive = in_array($active ?? '', ['laporan', 'laporan_volume', 'laporan_pendapatan', 'laporan_transaksi']);
$isMasterActive = in_array($active, $masterMenus);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        body { background: #f5f6fa; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; border-left: 4px solid transparent; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; border-left-color: #3498db; color: white; }
        .stat-card { border-radius: 10px; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .chart-card { border-radius: 10px; }

        /* kode display */
        .kode-display { 
            background: #f8f9fa; 
            border: 2px dashed #3498db; 
            padding: 15px; 
            text-align: center; 
            border-radius: 10px;
        }
        .kode-input-group .form-control { border-right: none; }
        .kode-input-group .btn { border-left: none; }

        /* Style untuk parent menu Master */
        .sidebar .menu-toggle { cursor: pointer; display: flex; justify-content: space-between; align-items: center; }
        .sidebar .menu-toggle .chevron { transition: transform 0.3s; }
        .sidebar .menu-toggle[aria-expanded="true"] .chevron { transform: rotate(180deg); }

        /* Style untuk submenu */
        .sidebar .submenu a { padding-left: 45px; font-size: 0.92rem; border-left: 4px solid transparent; }
        .sidebar .submenu a:hover { background: #2c3e50; }
        .sidebar .submenu a.active {
            background: #1a252f;
            border-left-color: #3498db;
            color: #fff;
            font-weight: 500;
        }
    </style>
    <?= $this->renderSection('styles') ?>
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
                <a href="<?= base_url('dashboard') ?>" class="<?= $active == 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>

                <?php if (is_admin() || is_adm()): ?>
                <!-- Menu Master (parent) -->
                <a href="#masterSubmenu"
                   class="menu-toggle <?= $isMasterActive ? 'active' : '' ?>"
                   data-bs-toggle="collapse"
                   role="button"
                   aria-expanded="<?= $isMasterActive ? 'true' : 'false' ?>"
                   aria-controls="masterSubmenu">
                    <span><i class="fas fa-database"></i> Master</span>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>
                <div class="collapse submenu <?= $isMasterActive ? 'show' : '' ?>" id="masterSubmenu">
                    <a href="<?= base_url('user') ?>" class="<?= $active == 'user' ? 'active' : '' ?>">
                        <i class="fas fa-users"></i> Data User
                    </a>
                    <a href="<?= base_url('role') ?>" class="<?= $active == 'role' ? 'active' : '' ?>">
                        <i class="fas fa-user-tag"></i> Pengaturan Role
                    </a>
                    <a href="<?= base_url('kecamatan') ?>" class="<?= $active == 'kecamatan' ? 'active' : '' ?>">
                        <i class="fas fa-map-marker-alt"></i> Data Kecamatan
                    </a>
                    <a href="<?= base_url('truck') ?>" class="<?= $active == 'truck' ? 'active' : '' ?>">
                        <i class="fas fa-truck"></i> Data Truk
                    </a>
                    <a href="<?= base_url('sopir') ?>" class="<?= $active == 'sopir' ? 'active' : '' ?>">
                        <i class="fas fa-id-card"></i> Data Sopir
                    </a>
                    <a href="<?= base_url('tps') ?>" class="<?= $active == 'tps' ? 'active' : '' ?>">
                        <i class="fas fa-trash-alt"></i> Data TPS
                    </a>
                </div>
                <?php endif; ?>
                <?php if (is_op() || is_admin()): ?>                
                <a href="<?= base_url('timbangan') ?>" class="<?= $active == 'timbangan' ? 'active' : '' ?>">
                    <i class="fas fa-weight-hanging"></i> Timbangan
                </a>
                <?php endif; ?>
                <?php if (is_kaupt() || is_admin() || is_kadin()): ?>
                <a href="#laporanSubmenu"
                    class="menu-toggle <?= $isLaporanActive ? 'active' : '' ?>"
                    data-bs-toggle="collapse"
                    role="button"
                    aria-expanded="<?= $isLaporanActive ? 'true' : 'false' ?>"
                    aria-controls="laporanSubmenu">
                        <span><i class="fas fa-file-alt"></i> Laporan</span>
                        <i class="fas fa-chevron-down chevron"></i>
                    </a>
                    <div class="collapse submenu <?= $isLaporanActive ? 'show' : '' ?>" id="laporanSubmenu">
                        <a href="<?= base_url('laporan') ?>" class="<?= $active == 'laporan' ? 'active' : '' ?>">
                            <i class="fas fa-list"></i> Laporan Netto Sampah
                        </a>
                        <a href="<?= base_url('laporan/volume') ?>" class="<?= $active == 'laporan_volume' ? 'active' : '' ?>">
                            <i class="fas fa-chart-bar"></i> Laporan Volume Sampah
                        </a>
                        <a href="<?= base_url('laporan/pendapatan') ?>" class="<?= $active == 'laporan_pendapatan' ? 'active' : '' ?>">
                            <i class="fas fa-money-bill-wave"></i> Laporan Pendapatan
                        </a>
                        <a href="<?= base_url('laporan/transaksi') ?>" class="<?= $active == 'laporan_transaksi' ? 'active' : '' ?>">
                            <i class="fas fa-exchange-alt"></i> Laporan Transaksi
                        </a>
                    </div>
                <?php endif; ?>
                <?php if (is_admin()): ?>                
                    <a href="<?= base_url('backup') ?>" class="<?= $active == 'backup' ? 'active' : '' ?>">
                        <i class="fas fa-hdd"></i> Backup & Restore
                    </a>
                <?php endif; ?>
                <a href="<?= base_url('logout') ?>">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>       

        <!-- Content -->
        <div class="col-md-10" style="padding: 20px;">
            <!-- Alert Message -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>