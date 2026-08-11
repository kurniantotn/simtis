<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-money-bill-wave"></i> Laporan Pendapatan</h4>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="get" action="<?= base_url('laporan/pendapatan') ?>" id="formFilter" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Periode</label>
                <select name="periode" id="periode" class="form-select">
                    <option value="harian" <?= $periode == 'harian' ? 'selected' : '' ?>>Harian</option>
                    <option value="bulanan" <?= $periode == 'bulanan' ? 'selected' : '' ?>>Bulanan</option>
                    <option value="tahunan" <?= $periode == 'tahunan' ? 'selected' : '' ?>>Tahunan</option>
                </select>
            </div>

            <div class="col-md-2 filter-harian">
                <label class="form-label">Tgl Awal</label>
                <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
            </div>
            <div class="col-md-2 filter-harian">
                <label class="form-label">Tgl Akhir</label>
                <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
            </div>

            <div class="col-md-2 filter-bulanan">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                    <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                        <option value="<?= $y ?>" <?= $y == $tahun ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="col-md-2 filter-tahunan">
                <label class="form-label">Tahun Awal</label>
                <select name="tahun_awal" class="form-select">
                    <?php for ($y = date('Y'); $y >= date('Y') - 10; $y--): ?>
                        <option value="<?= $y ?>" <?= $y == $tahun_awal ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2 filter-tahunan">
                <label class="form-label">Tahun Akhir</label>
                <select name="tahun_akhir" class="form-select">
                    <?php for ($y = date('Y'); $y >= date('Y') - 10; $y--): ?>
                        <option value="<?= $y ?>" <?= $y == $tahun_akhir ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">TPS</label>
                <select name="id_tps" class="form-select">
                    <option value="">-- Semua TPS --</option>
                    <?php foreach ($tpsList as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $id_tps == $t['id'] ? 'selected' : '' ?>>
                            <?= $t['nama_tps'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="fas fa-search"></i> Tampilkan
                </button>
            </div>
            <div class="col-md-2">
                <a href="#" id="btnExcel" class="btn btn-success w-100">
                    <i class="fas fa-file-excel"></i> Excel
                </a>
            </div>
            <div class="col-md-2">
                <a href="#" id="btnPdf" class="btn btn-danger w-100" target="_blank">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php
            $grandVolume = 0; $grandPendapatan = 0; $grandTransaksi = 0;
            foreach ($groups as $g) {
                $grandVolume += $g['totalVolume'];
                $grandPendapatan += $g['totalPendapatan'];
                $grandTransaksi += $g['totalTransaksi'];
            }
        ?>
        <div class="row mb-4 text-center">
            <div class="col-md-4">
                <div class="p-3 border rounded bg-light">
                    <div class="text-muted">Total Pendapatan</div>
                    <h3 class="mb-0">Rp <?= number_format($grandPendapatan, 0, ',', '.') ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 border rounded bg-light">
                    <div class="text-muted">Total Volume Sampah</div>
                    <h3 class="mb-0"><?= number_format($grandVolume, 0, ',', '.') ?> Kg</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 border rounded bg-light">
                    <div class="text-muted">Total Transaksi</div>
                    <h3 class="mb-0"><?= number_format($grandTransaksi, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>

        <canvas id="chartPendapatan" height="90"></canvas>

        <?php if (empty($groups)): ?>
            <p class="text-center text-muted mt-4">Tidak ada data pada periode ini.</p>
        <?php endif; ?>

        <?php foreach ($groups as $g): ?>
            <h6 class="mt-4"><?= $g['label'] ?></h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>TPS</th>
                            <th>Kecamatan</th>
                            <th class="text-end">Jumlah Transaksi</th>
                            <th class="text-end">Volume (Kg)</th>
                            <th class="text-end">Pendapatan (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($g['rows'] as $r): ?>
                        <tr>
                            <td><?= $r['nama_tps'] ?? 'Tanpa TPS' ?></td>
                            <td><?= $r['kecamatan'] ?? '-' ?></td>
                            <td class="text-end"><?= number_format($r['jumlah_transaksi'], 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($r['volume'], 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($r['pendapatan'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="fw-bold table-light">
                            <td colspan="2">TOTAL</td>
                            <td class="text-end"><?= number_format($g['totalTransaksi'], 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($g['totalVolume'], 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($g['totalPendapatan'], 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
    function toggleFilterPeriode() {
        var periode = document.getElementById('periode').value;
        document.querySelectorAll('.filter-harian').forEach(el => el.style.display = periode === 'harian' ? '' : 'none');
        document.querySelectorAll('.filter-bulanan').forEach(el => el.style.display = periode === 'bulanan' ? '' : 'none');
        document.querySelectorAll('.filter-tahunan').forEach(el => el.style.display = periode === 'tahunan' ? '' : 'none');
    }
    document.getElementById('periode').addEventListener('change', toggleFilterPeriode);
    toggleFilterPeriode();

    function buildExportUrl(base) {
        var form = document.getElementById('formFilter');
        var params = new URLSearchParams(new FormData(form));
        return base + '?' + params.toString();
    }
    document.getElementById('btnExcel').addEventListener('click', function (e) {
        e.preventDefault();
        window.location.href = buildExportUrl('<?= base_url('laporan/pendapatan/excel') ?>');
    });
    document.getElementById('btnPdf').addEventListener('click', function (e) {
        e.preventDefault();
        window.open(buildExportUrl('<?= base_url('laporan/pendapatan/pdf') ?>'), '_blank');
    });

    var chartLabels = <?= json_encode(array_column($groups, 'label')) ?>;
    var chartData = <?= json_encode(array_column($groups, 'totalPendapatan')) ?>;

    new Chart(document.getElementById('chartPendapatan'), {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: chartData,
                backgroundColor: 'rgba(40, 167, 69, 0.6)'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
<?= $this->endSection() ?>