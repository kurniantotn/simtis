<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 10px; }
    h3 { text-align: center; margin: 4px 0; }
    p.meta { text-align: center; margin: 2px 0 12px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
    th, td { border: 1px solid #333; padding: 3px 6px; }
    th { background: #ccccff; text-align: center; }
    td.right { text-align: right; }
    .total-row td { font-weight: bold; background: #f2f2f2; }
    .grand-total td { font-weight: bold; background: #ccccff; font-size: 11px; }
    .periode-title { font-weight: bold; margin-top: 10px; }
</style>
</head>
<body>
    <h3>LAPORAN PENDAPATAN TPA DADAPAN</h3>
    <p class="meta">Periode: <?= $meta['labelPeriode'] ?> &nbsp;|&nbsp; TPS: <?= $meta['namaTps'] ?> &nbsp;|&nbsp; Dicetak: <?= $meta['tglCetak'] ?></p>

    <?php
        $grandVolume = 0; $grandPendapatan = 0; $grandTransaksi = 0;
        foreach ($groups as $g) {
            $grandVolume += $g['totalVolume'];
            $grandPendapatan += $g['totalPendapatan'];
            $grandTransaksi += $g['totalTransaksi'];
        }
    ?>

    <?php foreach ($groups as $g): ?>
        <div class="periode-title"><?= $g['label'] ?></div>
        <table>
            <thead>
                <tr>
                    <th>TPS</th>
                    <th>Kecamatan</th>
                    <th>Jumlah Transaksi</th>
                    <th>Volume (Kg)</th>
                    <th>Pendapatan (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($g['rows'] as $r): ?>
                <tr>
                    <td><?= $r['nama_tps'] ?? 'Tanpa TPS' ?></td>
                    <td><?= $r['kecamatan'] ?? '-' ?></td>
                    <td class="right"><?= number_format($r['jumlah_transaksi'], 0, ',', '.') ?></td>
                    <td class="right"><?= number_format($r['volume'], 0, ',', '.') ?></td>
                    <td class="right"><?= number_format($r['pendapatan'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="2">TOTAL</td>
                    <td class="right"><?= number_format($g['totalTransaksi'], 0, ',', '.') ?></td>
                    <td class="right"><?= number_format($g['totalVolume'], 0, ',', '.') ?></td>
                    <td class="right"><?= number_format($g['totalPendapatan'], 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>
    <?php endforeach; ?>

    <table>
        <tr class="grand-total">
            <td colspan="2">GRAND TOTAL</td>
            <td class="right"><?= number_format($grandTransaksi, 0, ',', '.') ?></td>
            <td class="right"><?= number_format($grandVolume, 0, ',', '.') ?></td>
            <td class="right"><?= number_format($grandPendapatan, 0, ',', '.') ?></td>
        </tr>
    </table>
</body>
</html>