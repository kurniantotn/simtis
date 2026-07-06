<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-file-alt"></i> Laporan</h4>
</div>
    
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
    
<?php
// Helper bulan indo
function bulanindo($bulan) {
    $nama = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $nama[(int)$bulan];
}
?>

<?= $this->endSection() ?>