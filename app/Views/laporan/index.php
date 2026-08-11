<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-file-alt"></i> Laporan Netto Sampah</h4>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="get" action="<?= base_url('laporan') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    <?php
                    $namaBulanList = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                    foreach ($namaBulanList as $num => $nm): ?>
                        <option value="<?= $num ?>" <?= $num == $bulan ? 'selected' : '' ?>><?= $nm ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                    <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                        <option value="<?= $y ?>" <?= $y == $tahun ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="fas fa-search"></i> Tampilkan
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?= base_url('laporan/excel?bulan=' . $bulan . '&tahun=' . $tahun) ?>" class="btn btn-success w-100">
                    <i class="fas fa-file-excel"></i> Excel
                </a>
            </div>
            <div class="col-md-2">
                <a href="<?= base_url('laporan/pdf?bulan=' . $bulan . '&tahun=' . $tahun) ?>" class="btn btn-danger w-100" target="_blank">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="text-center">LAPORAN NETTO SAMPAH TPA DADAPAN TH. <?= $tahun ?></h5>

        <?php if (empty($groups)): ?>
            <p class="text-center text-muted">Tidak ada data pada periode ini.</p>
        <?php endif; ?>

        <?php foreach ($groups as $g): ?>
            <h6 class="text-center mt-4"><?= $namaBulan ?>  <?= $g['label'] ?></h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm" style="font-size: 12px;">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Ticket</th>
                            <th>Tgl. Timbang I</th>
                            <th>Jam. Timbang I</th>
                            <th>Tgl. Timbang II</th>
                            <th>Jam Timbang II</th>
                            <th>Truck</th>
                            <th>Nama Barang</th>
                            <th>Supir</th>
                            <th>Relasi</th>
                            <th>Berat I</th>
                            <th>Berat II</th>
                            <th>Berat Nett</th>
                            <th>Harga/Kg</th>
                            <th>Total / Kg</th>
                            <th>Keterangan / Kecamatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($g['rows'] as $r): ?>
                        <tr class="text-center">
                            <td><?= $r['no'] ?></td>
                            <td><?= $r['ticket'] ?></td>
                            <td><?= !empty($r['tanggal_timbang1']) ? date('d/m/Y', strtotime($r['tanggal_timbang1'])) : '-' ?></td>
                            <td><?= !empty($r['jam_timbang1']) ? substr($r['jam_timbang1'], 0, 5) : '-' ?></td>
                            <td><?= !empty($r['tanggal_timbang2']) ? date('d/m/Y', strtotime($r['tanggal_timbang2'])) : '-' ?></td>
                            <td><?= !empty($r['jam_timbang2']) ? substr($r['jam_timbang2'], 0, 5) : '-' ?></td>
                            <td><?= $r['nomor_polisi'] ?? '-' ?></td>
                            <td class="text-start"><?= $r['nama_tps'] ?? '-' ?></td>
                            <td><?= $r['nama_sopir'] ?? '-' ?></td>
                            <td class="text-start"><?= $r['relasi'] ?? '-' ?></td>
                            <td class="text-end"><?= number_format($r['berat1'] ?? 0, 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($r['berat2'] ?? 0, 0, ',', '.') ?></td>
                            <td class="text-end"><?= number_format($r['berat_netto'] ?? 0, 0, ',', '.') ?></td>
                            <td class="text-end"><?= $r['harga'] !== null ? number_format($r['harga'], 0, ',', '.') : '-' ?></td>
                            <td class="text-end"><?= $r['total'] !== null ? number_format($r['total'], 0, ',', '.') : '-' ?></td>
                            <td class="text-start"><?= $r['kecamatan'] ?? '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="fw-bold">
                            <td colspan="12" class="text-center">TOTAL</td>
                            <td class="text-end"><?= number_format($g['totalNetto'], 0, ',', '.') ?></td>
                            <td></td>
                            <td class="text-end"><?= number_format($g['totalUang'], 0, ',', '.') ?></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>