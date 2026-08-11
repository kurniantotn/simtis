<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 9px; }
    h4, h5 { text-align: center; margin: 2px 0; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
    th, td { border: 1px solid #333; padding: 2px 4px; }
    th { background: #ccccff; text-align: center; }
    td.center { text-align: center; }
    td.right { text-align: right; }
    td.left { text-align: left; }
    .total-row td { font-weight: bold; background: #f2f2f2; }
    .minggu-title { text-align: center; font-weight: bold; margin-top: 10px; }
</style>
</head>
<body>
    <h4>Jumlah Transaksi : <?= $totalTransaksi ?></h4>
    <h5>LAPORAN NETTO SAMPAH TPA DADAPAN TH. <?= $tahun ?></h5>

    <?php foreach ($groups as $g): ?>
        <div class="minggu-title"><?= $namaBulan ?> <?= $g['label'] ?></div>
        <table>
            <thead>
                <tr>
                    <th>No</th><th>Ticket</th><th>Tgl. Timbang I</th><th>Jam. Timbang I</th>
                    <th>Tgl. Timbang II</th><th>Jam Timbang II</th><th>Truck</th><th>Nama Barang</th>
                    <th>Supir</th><th>Relasi</th><th>Berat I</th><th>Berat II</th>
                    <th>Berat Nett</th><th>Harga/Kg</th><th>Total / Kg</th><th>Keterangan / Kecamatan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($g['rows'] as $r): ?>
                <tr>
                    <td class="center"><?= $r['no'] ?></td>
                    <td class="center"><?= $r['ticket'] ?></td>
                    <td class="center"><?= !empty($r['tanggal_timbang1']) ? date('d/m/Y', strtotime($r['tanggal_timbang1'])) : '-' ?></td>
                    <td class="center"><?= !empty($r['jam_timbang1']) ? substr($r['jam_timbang1'], 0, 5) : '-' ?></td>
                    <td class="center"><?= !empty($r['tanggal_timbang2']) ? date('d/m/Y', strtotime($r['tanggal_timbang2'])) : '-' ?></td>
                    <td class="center"><?= !empty($r['jam_timbang2']) ? substr($r['jam_timbang2'], 0, 5) : '-' ?></td>
                    <td class="center"><?= $r['nomor_polisi'] ?? '-' ?></td>
                    <td class="left"><?= $r['nama_tps'] ?? '-' ?></td>
                    <td class="center"><?= $r['nama_sopir'] ?? '-' ?></td>
                    <td class="left"><?= $r['relasi'] ?? '-' ?></td>
                    <td class="right"><?= number_format($r['berat1'] ?? 0, 0, ',', '.') ?></td>
                    <td class="right"><?= number_format($r['berat2'] ?? 0, 0, ',', '.') ?></td>
                    <td class="right"><?= number_format($r['berat_netto'] ?? 0, 0, ',', '.') ?></td>
                    <td class="right"><?= $r['harga'] !== null ? number_format($r['harga'], 0, ',', '.') : '-' ?></td>
                    <td class="right"><?= $r['total'] !== null ? number_format($r['total'], 0, ',', '.') : '-' ?></td>
                    <td class="left"><?= $r['kecamatan'] ?? '-' ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="12" class="center">TOTAL</td>
                    <td class="right"><?= number_format($g['totalNetto'], 0, ',', '.') ?></td>
                    <td></td>
                    <td class="right"><?= number_format($g['totalUang'], 0, ',', '.') ?></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    <?php endforeach; ?>
</body>
</html>