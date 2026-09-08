<?php 
$uri = service('uri');
$title = $title ?? 'SIMTIS - Sistem Informasi Manajemen Timbangan Sampah';
$active = $active ?? '';

// daftar sub-menu yang termasuk grup Master
$masterMenus = ['user', 'role', 'kecamatan', 'jenis-truk', 'truck', 'sopir', 'tps'];
$isLaporanActive = in_array($active ?? '', ['laporan', 'laporan_volume', 'laporan_pendapatan', 'laporan_transaksi']);
$isMasterActive = in_array($active, $masterMenus);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title><?= $title ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        :root{
            --sidebar-w: 240px;
            --topbar-h: 56px;

            /* Palette dari halaman login */
            --green-900:#0f3d1e;
            --green-800:#155c2a;
            --green-700:#1c7a38;
            --green-600:#22913f;
            --green-500:#2fa84e;
            --cream:#f6f8f4;
            --ink:#173319;
            --muted:#6b7a6d;
        }
        *{ box-sizing:border-box; }
        body {
            background: var(--cream);
            color: var(--ink);
            font-family:'Poppins', system-ui, -apple-system, sans-serif;
        }

        /* ===================== Sidebar ===================== */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--green-900) 0%, var(--green-800) 100%);
            color: #eaf5e4;
            width: var(--sidebar-w);
        }
        .sidebar a {
            color: #bcd3ac;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            border-left: 4px solid transparent;
            transition: all 0.25s ease;
            font-size: 0.95rem;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,.08);
            border-left-color: var(--green-500);
            color: #fff;
        }
        .sidebar .text-center.py-4 h5{
            font-weight: 700;
            letter-spacing: .3px;
            color: #eaf5e4;
        }
        .sidebar .border-secondary{ border-color: rgba(255,255,255,.12) !important; }

        .stat-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 24px rgba(15,61,30,.08);
            transition: transform 0.2s ease, box-shadow .2s ease;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 14px 30px rgba(15,61,30,.14); }
        .stat-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .chart-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 24px rgba(15,61,30,.08);
        }

        /* kode display */
        .kode-display {
            background: var(--cream);
            border: 2px dashed var(--green-600);
            padding: 15px;
            text-align: center;
            border-radius: 14px;
        }
        .kode-input-group .form-control { border-right: none; }
        .kode-input-group .btn {
            border-left: none;
            background: linear-gradient(180deg, var(--green-600), var(--green-800));
            color: #fff;
            border-color: var(--green-700);
        }

        /* Tombol utama mengikuti gaya tombol login */
        .btn-primary {
            background: linear-gradient(180deg, var(--green-600), var(--green-800));
            border: none;
            box-shadow: 0 8px 18px rgba(21,92,42,.3);
        }
        .btn-primary:hover, .btn-primary:focus {
            background: linear-gradient(180deg, var(--green-500), var(--green-700));
            box-shadow: 0 10px 22px rgba(21,92,42,.38);
        }

        /* Style untuk parent menu Master */
        .sidebar .menu-toggle { cursor: pointer; display: flex; justify-content: space-between; align-items: center; }
        .sidebar .menu-toggle .chevron { transition: transform 0.3s; }
        .sidebar .menu-toggle[aria-expanded="true"] .chevron { transform: rotate(180deg); }

        /* Style untuk submenu */
        .sidebar .submenu a { padding-left: 45px; font-size: 0.9rem; border-left: 4px solid transparent; }
        .sidebar .submenu a:hover { background: rgba(0,0,0,.15); }
        .sidebar .submenu a.active {
            background: rgba(0,0,0,.25);
            border-left-color: var(--green-500);
            color: #fff;
            font-weight: 500;
        }

        /* ===================== Mobile topbar (hidden on desktop) ===================== */
        .mobile-topbar{
            display:none;
            position:sticky; top:0; z-index:1040;
            height:var(--topbar-h);
            background: linear-gradient(180deg, var(--green-900), var(--green-800));
            color:#fff;
            align-items:center;
            padding:0 12px;
            box-shadow:0 2px 6px rgba(0,0,0,.15);
        }
        .mobile-topbar .btn-toggle{
            background:none; border:none; color:#fff; font-size:1.25rem;
            padding:8px 10px; margin-right:8px;
            -webkit-tap-highlight-color:transparent;
        }
        .mobile-topbar .brand-txt{ font-weight:700; font-size:1rem; letter-spacing:.3px; }

        /* Overlay behind sidebar on mobile */
        .sidebar-backdrop{
            display:none;
            position:fixed; inset:0;
            background:rgba(6,20,8,.5);
            z-index:1045;
        }
        .sidebar-backdrop.show{ display:block; }

        /* Main content padding scales with viewport */
        .main-content{
            padding: clamp(14px, 3vw, 20px);
            width:100%;
        }

        /* Alerts mengikuti gaya halaman login */
        .alert{ border-radius: 10px; font-size: 13.5px; }
        .alert-success{ background:#e9f7ec; color:#1c7a38; border:1px solid #bfe6c8; }
        .alert-danger{ background:#fdecea; color:#a83226; border:1px solid #f3c8c3; }

        /* ===================== Desktop / tablet layout (>=992px) ===================== */
        @media (min-width: 992px){
            .app-shell{ display:flex; align-items:stretch; }
            .sidebar{
                flex:0 0 var(--sidebar-w);
                position:sticky;
                top:0;
                height:100vh;
                overflow-y:auto;
            }
            .main-content{ flex:1 1 auto; min-width:0; }
        }

        /* ===================== Tablet / mobile layout (<992px) ===================== */
        @media (max-width: 991.98px){
            .mobile-topbar{ display:flex; }

            .app-shell{ display:block; }

            .sidebar{
                position:fixed;
                top:0; left:0;
                height:100vh;
                height:100dvh;
                overflow-y:auto;
                transform:translateX(-100%);
                transition:transform .28s ease;
                z-index:1050;
                box-shadow:2px 0 12px rgba(0,0,0,.25);
            }
            .sidebar.show{ transform:translateX(0); }

            .main-content{ padding: 14px; }
        }

        /* Small phones: slightly narrower drawer & tighter padding */
        @media (max-width: 380px){
            :root{ --sidebar-w: 84vw; }
            .main-content{ padding: 12px; }
        }

        /* Utility: keep tables from breaking layout on small screens */
        .table-responsive{ -webkit-overflow-scrolling: touch; }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

<!-- Mobile top bar -->
<div class="mobile-topbar">
    <button class="btn-toggle" id="sidebarToggleBtn" aria-label="Buka menu" aria-expanded="false" aria-controls="appSidebar">
        <i class="fas fa-bars"></i>
    </button>
    <span class="brand-txt"><i class="fas fa-recycle"></i> SIMTIS</span>
</div>

<!-- Backdrop for mobile sidebar -->
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="app-shell">
    <!-- Sidebar -->
    <div class="sidebar p-0" id="appSidebar">
        <div class="text-center py-4 border-bottom border-secondary d-none d-lg-block">
            <h5 class="mb-0"><i class="fas fa-recycle"></i> SIMTIS</h5>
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
                <a href="<?= base_url('jenis-truk') ?>" class="<?= $active == 'jenis-truk' ? 'active' : '' ?>">
                    <i class="fas fa-truck"></i> Jenis Truk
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
            <?php if (is_kaupt() || is_admin() || is_kadin() || is_kabid()): ?>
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
    <div class="main-content">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function(){
        const sidebar   = document.getElementById('appSidebar');
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        const backdrop  = document.getElementById('sidebarBackdrop');

        function openSidebar(){
            sidebar.classList.add('show');
            backdrop.classList.add('show');
            toggleBtn.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }
        function closeSidebar(){
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
            toggleBtn.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        toggleBtn.addEventListener('click', function(){
            sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
        });
        backdrop.addEventListener('click', closeSidebar);

        // Close the drawer automatically after tapping a real navigation link on mobile
        sidebar.querySelectorAll('a:not(.menu-toggle)').forEach(function(link){
            link.addEventListener('click', function(){
                if (window.innerWidth < 992) closeSidebar();
            });
        });

        // If the viewport grows back to desktop size, make sure mobile state is reset
        window.addEventListener('resize', function(){
            if (window.innerWidth >= 992) closeSidebar();
        });
    })();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>