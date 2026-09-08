<?php
    $row = $row; // data timbangan + relasi (nama_tps, kode, nomor_polisi, nama_sopir)
    // Ambil informasi user yang sedang login
    $userLogin = session()->get('nama')
        ?? session()->get('username')
        ?? session()->get('email')
        ?? 'User';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Timbangan - <?= esc($row['ticket']) ?></title>
<style>
    /* Ukuran kertas untuk printer thermal 58mm.
       Catatan: lebar fisik kertas 58mm, tapi area cetak (printable area)
       hanya sekitar 48mm karena ada margin mekanis di kiri/kanan printer.
       Jika CSS memakai 58mm penuh, konten yang menyentuh tepi akan
       KEPOTONG (bukan wrap), bukan digeser. Karena itu kita pakai 48mm. */
    @page {
        size: 58mm auto;
        margin: 0;
    }

    * {
        box-sizing: border-box;
    }

    html, body {
        width: 48mm;
        margin: 0 auto;
    }

    body {
        font-family: 'Arial', 'Helvetica', sans-serif;
        font-weight: 700;
        padding: 0 1mm;
        color: #000;
        font-size: 10px;
        line-height: 1.45;
        word-wrap: break-word;
        -webkit-font-smoothing: none;
    }
    .center { text-align: center; }
    .divider { border-top: 2px dashed #000; margin: 4px 0; }
    table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }
    table td {
        padding: 1.5px 0;
        vertical-align: top;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    .label { width: 42%; }
    .colon { width: 4%; }
    .total-row td { font-weight: 700; font-size: 13px; }
    h3 {
        font-size: 11px;
        margin: 0;
        line-height: 1.4;
        word-break: break-word;
        font-weight: 700;
    }
    .btn-area { text-align: center; margin-top: 12px; }
    .btn-area button, .btn-area a {
        display: inline-block;
        padding: 6px 10px;
        margin: 3px;
        text-decoration: none;
        border: 1px solid #333;
        border-radius: 4px;
        background: #f0f0f0;
        color: #000;
        cursor: pointer;
        font-size: 11px;
        font-weight: 700;
    }

    @media print {
        .btn-area,
        script { display: none !important; }
        html, body {
            width: 48mm;
            height: auto;
            min-height: 0;
            margin: 0;
            padding: 0 1mm;
        }
        #struk-akhir {
            margin-bottom: 0;
            padding-bottom: 0;
        }
    }
</style>
</head>
<body>

    <div class="center">
        <h3>UPT TPA</h3>
        <div>Tempat Pemrosesan Akhir Sampah</div>        
        <div>Jl. Pacitan - Solo KM 07 Dadapan</div>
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
    <table>
        <tr>
            <td class="label">Dicetak oleh</td>
            <td class="colon">:</td>
            <td><?= esc($userLogin) ?></td>
        </tr>
    </table>
    <div class="divider"></div>
    <div id="struk-akhir" class="center" style="font-size:9px; margin-top:4px;">
        Terima kasih
    </div>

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