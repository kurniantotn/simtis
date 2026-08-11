<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-exchange-alt"></i> Laporan Transaksi</h4>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="get" action="<?= base_url('laporan/transaksi') ?>" id="formFilter" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Truck</label>
                <select name="id_truck" class="form-select">
                    <option value="">-- Semua Truck --</option>
                    <?php foreach ($truckList as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $id_truck == $t['id'] ? 'selected' : '' ?>>
                            <?= $t['nomor_polisi'] ?> <?= !empty($t['jenis']) ? '(' . $t['jenis'] . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Supir</label>
                <select name="id_sopir" class="form-select">
                    <option value="">-- Semua Supir --</option>
                    <?php foreach ($sopirList as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= $id_sopir == $s['id'] ? 'selected' : '' ?>>
                            <?= $s['nama_sopir'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Relasi</label>
                <select name="relasi" class="form-select">
                    <option value="">-- Semua Relasi --</option>
                    <?php foreach ($relasiList as $r): ?>
                        <option value="<?= $r['relasi'] ?>" <?= $relasi == $r['relasi'] ? 'selected' : '' ?>>
                            <?= $r['relasi'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3"></div>

            <div class="col-md-3">
                <label class="form-label">Tgl Awal <small class="text-muted">(opsional)</small></label>
                <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tgl Akhir <small class="text-muted">(opsional)</small></label>
                <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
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
            $totalNetto = 0; $totalUang = 0;
            foreach ($rows as $r) {
                $totalNetto += (float) ($r['berat_netto'] ?? 0);
                $totalUang  += (float) ($r['total'] ?? 0);
            }
        ?>
        <div class="row mb-4 text-center">
            <div class="col-md-4">
                <div class="p-3 border rounded bg-light">
                    <div class="text-muted">Jumlah Transaksi</div>
                    <h3 class="mb-0"><?= number_format(count($rows), 0, ',', '.') ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 border rounded bg-light">
                    <div class="text-muted">Total Berat Netto</div>
                    <h3 class="mb-0"><?= number_format($totalNetto, 0, ',', '.') ?> Kg</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 border rounded bg-light">
                    <div class="text-muted">Total Pendapatan</div>
                    <h3 class="mb-0">Rp <?= number_format($totalUang, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>

        <?php if (empty($rows)): ?>
            <p class="text-center text-muted">Tidak ada data yang sesuai filter.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-sm" style="font-size: 12px;">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Ticket</th>
                        <th>Tgl/Jam I</th>
                        <th>Tgl/Jam II</th>
                        <th>Truck</th>
                        <th>TPS</th>
                        <th>Supir</th>
                        <th>Relasi</th>
                        <th>Berat I</th>
                        <th>Berat II</th>
                        <th>Netto</th>
                        <th>Harga/Kg</th>
                        <th>Total</th>
                        <th>Kecamatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="text-center"><?= $r['no'] ?></td>
                        <td><code><?= $r['ticket'] ?></code></td>
                        <td class="text-center">
                            <?= !empty($r['tanggal_timbang1']) ? date('d/m/Y', strtotime($r['tanggal_timbang1'])) : '-' ?>
                            <?= !empty($r['jam_timbang1']) ? substr($r['jam_timbang1'], 0, 5) : '' ?>
                        </td>
                        <td class="text-center">
                            <?php if (!empty($r['tanggal_timbang2'])): ?>
                                <?= date('d/m/Y', strtotime($r['tanggal_timbang2'])) ?> <?= substr($r['jam_timbang2'], 0, 5) ?>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td class="text-center"><?= $r['nomor_polisi'] ?? '-' ?></td>
                        <td><?= $r['nama_tps'] ?? '-' ?></td>
                        <td><?= $r['nama_sopir'] ?? '-' ?></td>
                        <td><?= $r['relasi'] ?? '-' ?></td>
                        <td class="text-end"><?= number_format($r['berat1'] ?? 0, 0, ',', '.') ?></td>
                        <td class="text-end"><?= number_format($r['berat2'] ?? 0, 0, ',', '.') ?></td>
                        <td class="text-end"><strong><?= number_format($r['berat_netto'] ?? 0, 0, ',', '.') ?></strong></td>
                        <td class="text-end"><?= $r['harga'] !== null ? number_format($r['harga'], 0, ',', '.') : '-' ?></td>
                        <td class="text-end"><strong><?= $r['total'] !== null ? number_format($r['total'], 0, ',', '.') : '-' ?></strong></td>
                        <td><?= $r['kecamatan'] ?? '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="fw-bold table-light">
                        <td colspan="9" class="text-center">TOTAL</td>
                        <td class="text-end"><?= number_format($totalNetto, 0, ',', '.') ?></td>
                        <td></td>
                        <td class="text-end"><?= number_format($totalUang, 0, ',', '.') ?></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function buildExportUrl(base) {
        var form = document.getElementById('formFilter');
        var params = new URLSearchParams(new FormData(form));
        return base + '?' + params.toString();
    }
    document.getElementById('btnExcel').addEventListener('click', function (e) {
        e.preventDefault();
        window.location.href = buildExportUrl('<?= base_url('laporan/transaksi/excel') ?>');
    });
    document.getElementById('btnPdf').addEventListener('click', function (e) {
        e.preventDefault();
        window.open(buildExportUrl('<?= base_url('laporan/transaksi/pdf') ?>'), '_blank');
    });
</script>
<?= $this->endSection() ?>