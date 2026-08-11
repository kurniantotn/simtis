<?php
    $row = $row; // data timbangan + relasi (nama_tps, kode, nomor_polisi, nama_sopir)
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Timbangan - <?= esc($row['ticket']) ?></title>
<style>
    body {
        font-family: 'Courier New', monospace;
        max-width: 380px;
        margin: 20px auto;
        color: #000;
        font-size: 13px;
    }
    .center { text-align: center; }
    .divider { border-top: 1px dashed #000; margin: 8px 0; }
    table { width: 100%; border-collapse: collapse; }
    table td { padding: 2px 0; vertical-align: top; }
    .label { width: 45%; }
    .colon { width: 5%; }
    .total-row td { font-weight: bold; font-size: 15px; }
    .btn-area { text-align: center; margin-top: 20px; }
    .btn-area button, .btn-area a {
        display: inline-block;
        padding: 8px 16px;
        margin: 4px;
        text-decoration: none;
        border: 1px solid #333;
        border-radius: 4px;
        background: #f0f0f0;
        color: #000;
        cursor: pointer;
        font-size: 14px;
    }
    @media print {
        .btn-area { display: none; }
        body { margin: 0; max-width: 100%; }
    }
</style>
</head>
<body>

    <div class="center">
        <h3 style="margin:0;">Sistem Informasi Manajemen Timbangan Sampah (SIMTIS)</h3>
        <div>Struk Timbangan</div>
    </div>
    <div class="divider"></div>

    <table>
        <tr>
            <td class="label">No. Tiket</td>
            <td class="colon">:</td>
            <td><?= esc($row['ticket']) ?></td>
        </tr>
        <tr>
            <td class="label">TPS</td>
            <td class="colon">:</td>
            <td><?= esc($row['nama_tps'] ?? '-') ?> (<?= esc($row['kode'] ?? '-') ?>)</td>
        </tr>
        <tr>
            <td class="label">Sopir</td>
            <td class="colon">:</td>
            <td><?= esc($row['nama_sopir'] ?? '-') ?></td>
        </tr>
        <tr>
            <td class="label">No. Polisi</td>
            <td class="colon">:</td>
            <td><?= esc($row['nomor_polisi'] ?? '-') ?></td>
        </tr>
        <tr>
            <td class="label">Relasi</td>
            <td class="colon">:</td>
            <td><?= esc($row['relasi'] ?? '-') ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td class="label">Timbang 1</td>
            <td class="colon">:</td>
            <td><?= date('d-m-Y', strtotime($row['tanggal_timbang1'])) ?> <?= date('H:i', strtotime($row['jam_timbang1'])) ?></td>
        </tr>
        <tr>
            <td class="label">Timbang 2</td>
            <td class="colon">:</td>
            <td>
                <?= !empty($row['tanggal_timbang2']) ? date('d-m-Y', strtotime($row['tanggal_timbang2'])) . ' ' . date('H:i', strtotime($row['jam_timbang2'])) : '-' ?>
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td class="label">Berat 1</td>
            <td class="colon">:</td>
            <td><?= number_format($row['berat1'], 0, ',', '.') ?> Kg</td>
        </tr>
        <tr>
            <td class="label">Berat 2</td>
            <td class="colon">:</td>
            <td><?= number_format($row['berat2'] ?? 0, 0, ',', '.') ?> Kg</td>
        </tr>
        <tr>
            <td class="label">Berat Netto</td>
            <td class="colon">:</td>
            <td><b><?= number_format($row['berat_netto'], 0, ',', '.') ?> Kg</b></td>
        </tr>
        <tr>
            <td class="label">Harga/Kg</td>
            <td class="colon">:</td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        <tr class="total-row">
            <td class="label">TOTAL</td>
            <td class="colon">:</td>
            <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
        </tr>
    </table>

    <?php if (!empty($row['keterangan'])): ?>
        <div class="divider"></div>
        <div>Ket: <?= esc($row['keterangan']) ?></div>
    <?php endif; ?>

    <div class="divider"></div>
    <div class="center" style="font-size:11px;">Terima kasih</div>

    <div class="btn-area">
        <button onclick="window.print()"><i class="fas fa-print"></i> Cetak Struk</button>
        <a href="<?= base_url('timbangan') ?>">Kembali ke Daftar</a>
        <a href="<?= base_url('timbangan/tambah') ?>">Tambah Baru</a>
    </div>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</body>
</html>