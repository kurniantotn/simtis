<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-calendar-alt"></i> Laporan Bulanan - <?= bulanindo($bulan) ?> <?= $tahun ?></h4>
    <div>
        <a href="<?= base_url('laporan/csvBulanan?bulan=' . $bulan . '&tahun=' . $tahun) ?>" class="btn btn-success"><i class="fas fa-file-csv"></i> CSV</a>
        <a href="<?= base_url('laporan/pdfBulanan?bulan=' . $bulan . '&tahun=' . $tahun) ?>" class="btn btn-danger"><i class="fas fa-file-pdf"></i> PDF</a>
        <a href="<?= base_url('laporan') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<!-- Summary -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h6>Jumlah Transaksi</h6>
                <h2><?= number_format($jumlah ?? 0) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h6>Total Netto</h6>
                <h2><?= number_format($netto ?? 0) ?> Kg</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark">
            <div class="card-body text-center">
                <h6>Total Pendapatan</h6>
                <h2>Rp <?= number_format($total ?? 0) ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Ticket</th>
                    <th>TPS</th>
                    <th>Kecamatan</th>
                    <th>Sopir</th>
                    <th>Truck</th>
                    <th>Tanggal</th>
                    <th class="text-end">Netto</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($detail)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($detail as $d): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><code><?= $d['ticket'] ?></code></td>
                        <td><?= $d['nama_tps'] ?></td>
                        <td><?= $d['kecamatan'] ?? '-' ?></td>
                        <td><?= $d['nama_sopir'] ?? '-' ?></td>
                        <td><?= $d['nomor_polisi'] ?? '-' ?></td>
                        <td><?= $d['tanggal_timbang1'] ?></td>
                        <td class="text-end"><strong><?= number_format($d['berat_netto']) ?></strong></td>
                        <td class="text-end"><strong>Rp <?= number_format($d['total']) ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center">Tidak ada data</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
        
<?php
function bulanindo($bulan) {
    $nama = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $nama[(int)$bulan];
}
?>
<?= $this->endSection() ?> 