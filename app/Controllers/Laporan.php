<?php

namespace App\Controllers;

use App\Models\SopirModel;
use App\Models\TruckModel;
use App\Models\TpsModel;
use App\Models\TimbanganModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Dompdf\Dompdf;
use Dompdf\Options;

class Laporan extends BaseController
{
    public function __construct()
    {
        
    }

    // Halaman filter + preview laporan
    public function index()
    {
        $bulan = (int) ($this->request->getVar('bulan') ?? date('n'));
        $tahun = (int) ($this->request->getVar('tahun') ?? date('Y'));

        $groups = $this->ambilDataLaporan($bulan, $tahun);

        $data = [
            'active'    => 'laporan',
            'title'     => 'Laporan Netto Sampah - SIMTIS',
            'bulan'     => $bulan,
            'tahun'     => $tahun,
            'groups'    => $groups,
            'namaBulan' => $this->namaBulan($bulan),
        ];

        return view('laporan/index', $data);
    }

    // Export Excel
    public function excel()
    {
        $bulan = (int) ($this->request->getVar('bulan') ?? date('n'));
        $tahun = (int) ($this->request->getVar('tahun') ?? date('Y'));

        $groups    = $this->ambilDataLaporan($bulan, $tahun);
        $namaBulan = $this->namaBulan($bulan);

        return $this->buatExcel($groups, $namaBulan, $tahun);
    }

    // Export PDF
    public function pdf()
    {
        $bulan = (int) ($this->request->getVar('bulan') ?? date('n'));
        $tahun = (int) ($this->request->getVar('tahun') ?? date('Y'));

        $groups    = $this->ambilDataLaporan($bulan, $tahun);
        $namaBulan = $this->namaBulan($bulan);

        $totalTransaksi = 0;
        foreach ($groups as $g) {
            $totalTransaksi += count($g['rows']);
        }

        $html = view('laporan/pdf', [
            'groups'         => $groups,
            'namaBulan'      => $namaBulan,
            'tahun'          => $tahun,
            'totalTransaksi' => $totalTransaksi,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->loadHtml($html);
        $dompdf->render();

        $filename = 'Laporan_Netto_' . $namaBulan . '_' . $tahun . '.pdf';

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    // ============ HELPER ============

    private function ambilDataLaporan($bulan, $tahun)
    {
        $model = new TimbanganModel();

        $tglAwal  = sprintf('%04d-%02d-01', $tahun, $bulan);
        $tglAkhir = date('Y-m-t', strtotime($tglAwal));

        $rows = $model->getForLaporan($tglAwal, $tglAkhir);

        return $this->kelompokkanPerMinggu($rows);
    }

    // Kelompokkan data per minggu kalender (Senin-Minggu), diberi label romawi berurutan
    private function kelompokkanPerMinggu($rows)
    {
        $groups = [];
        $no = 1;

        foreach ($rows as $r) {
            $weekKey = date('oW', strtotime($r['tanggal_timbang1'])); // ISO year+week, urut kronologis
            if (!isset($groups[$weekKey])) {
                $groups[$weekKey] = [];
            }
            $r['no'] = $no++;
            $groups[$weekKey][] = $r;
        }

        ksort($groups);

        $romawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII'];
        $result = [];
        $i = 0;

        foreach ($groups as $items) {
            $totalNetto = 0;
            $totalUang  = 0;
            foreach ($items as $it) {
                $totalNetto += (float) ($it['berat_netto'] ?? 0);
                $totalUang  += (float) ($it['total'] ?? 0);
            }
            $result[] = [
                'label'      => 'MINGGU ' . ($romawi[$i] ?? ($i + 1)),
                'rows'       => $items,
                'totalNetto' => $totalNetto,
                'totalUang'  => $totalUang,
            ];
            $i++;
        }

        return $result;
    }

    private function namaBulan($bulan)
    {
        $nama = [
            1 => 'JANUARI', 2 => 'FEBRUARI', 3 => 'MARET', 4 => 'APRIL',
            5 => 'MEI', 6 => 'JUNI', 7 => 'JULI', 8 => 'AGUSTUS',
            9 => 'SEPTEMBER', 10 => 'OKTOBER', 11 => 'NOVEMBER', 12 => 'DESEMBER',
        ];
        return $nama[$bulan] ?? '';
    }

    private function buatExcel($groups, $namaBulan, $tahun)
    {
        $totalTransaksi = 0;
        foreach ($groups as $g) {
            $totalTransaksi += count($g['rows']);
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan');

        // Lebar kolom
        $widths = [
            'A' => 4.5, 'B' => 13, 'C' => 10, 'D' => 8, 'E' => 10, 'F' => 8,
            'G' => 10, 'H' => 20, 'I' => 10, 'J' => 20, 'K' => 9, 'L' => 9,
            'M' => 9, 'N' => 9, 'O' => 10, 'P' => 13,
        ];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        $headerLabel = [
            'No', 'Ticket', 'Tgl. Timbang I', 'Jam. Timbang I', 'Tgl. Timbang II',
            'Jam Timbang II', 'Truck', 'Nama Barang', 'Supir', 'Relasi',
            'Berat I', 'Berat II', 'Berat Nett', 'Harga/Kg', 'Total / Kg', 'Keterangan / Kecamatan',
        ];

        // Baris 1: jumlah transaksi
        $sheet->setCellValue('A1', 'Jumlah Transaksi :  ' . $totalTransaksi);
        $sheet->mergeCells('A1:P1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(9);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // Baris 3: judul
        $row = 3;
        $sheet->setCellValue('A' . $row, 'LAPORAN NETTO SAMPAH TPA DADAPAN TH. ' . $tahun);
        $sheet->mergeCells('A' . $row . ':P' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(8);
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
        $row++;

        foreach ($groups as $g) {
            $row++;
            // Judul minggu
            $sheet->setCellValue('A' . $row, $namaBulan . '  ' . $g['label']);
            $sheet->mergeCells('A' . $row . ':P' . $row);
            $sheet->getStyle('A' . $row)->getFont()->setSize(8);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $row++;

            // Header tabel
            $headerRow = $row;
            $col = 'A';
            foreach ($headerLabel as $label) {
                $sheet->setCellValue($col . $headerRow, $label);
                $col++;
            }
            $sheet->getStyle('A' . $headerRow . ':P' . $headerRow)->getFont()->setBold(true)->setSize(8);
            $sheet->getStyle('A' . $headerRow . ':P' . $headerRow)->getAlignment()->setHorizontal('center')->setVertical('center');
            $sheet->getStyle('A' . $headerRow . ':P' . $headerRow)->getFill()
                ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CCCCFF');
            $sheet->getStyle('A' . $headerRow . ':P' . $headerRow)->getBorders()
                ->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $row++;

            // Data
            $dataStart = $row;
            foreach ($g['rows'] as $r) {
                $sheet->setCellValue('A' . $row, $r['no']);
                $sheet->setCellValue('B' . $row, $r['ticket']);
                $sheet->setCellValue('C' . $row, !empty($r['tanggal_timbang1']) ? date('d/m/Y', strtotime($r['tanggal_timbang1'])) : '');
                $sheet->setCellValue('D' . $row, !empty($r['jam_timbang1']) ? substr($r['jam_timbang1'], 0, 5) : '');
                $sheet->setCellValue('E' . $row, !empty($r['tanggal_timbang2']) ? date('d/m/Y', strtotime($r['tanggal_timbang2'])) : '');
                $sheet->setCellValue('F' . $row, !empty($r['jam_timbang2']) ? substr($r['jam_timbang2'], 0, 5) : '');
                $sheet->setCellValue('G' . $row, $r['nomor_polisi'] ?? '');
                $sheet->setCellValue('H' . $row, $r['nama_tps'] ?? '');
                $sheet->setCellValue('I' . $row, $r['nama_sopir'] ?? '');
                $sheet->setCellValue('J' . $row, $r['relasi'] ?? '');
                $sheet->setCellValue('K' . $row, (float) ($r['berat1'] ?? 0));
                $sheet->setCellValue('L' . $row, (float) ($r['berat2'] ?? 0));
                $sheet->setCellValue('M' . $row, '=K' . $row . '-L' . $row);
                $sheet->setCellValue('N' . $row, $r['harga'] !== null ? (float) $r['harga'] : null);
                $sheet->setCellValue('O' . $row, '=IF(N' . $row . '="","",M' . $row . '*N' . $row . ')');
                $sheet->setCellValue('P' . $row, $r['kecamatan'] ?? '');
                $row++;
            }
            $dataEnd = $row - 1;

            if ($dataEnd >= $dataStart) {
                $sheet->getStyle('A' . $dataStart . ':P' . $dataEnd)->getBorders()
                    ->getAllBorders()->setBorderStyle(Border::BORDER_HAIR);
                $sheet->getStyle('A' . $dataStart . ':P' . $dataEnd)->getFont()->setSize(8);
                $sheet->getStyle('A' . $dataStart . ':P' . $dataEnd)->getAlignment()
                    ->setHorizontal('center')->setVertical('center');
                $sheet->getStyle('K' . $dataStart . ':O' . $dataEnd)->getNumberFormat()->setFormatCode('#,##0');
            }

            // Baris TOTAL
            $sheet->setCellValue('A' . $row, 'TOTAL');
            $sheet->mergeCells('A' . $row . ':L' . $row);
            if ($dataEnd >= $dataStart) {
                $sheet->setCellValue('M' . $row, '=SUM(M' . $dataStart . ':M' . $dataEnd . ')');
                $sheet->setCellValue('O' . $row, '=SUM(O' . $dataStart . ':O' . $dataEnd . ')');
            }
            $sheet->getStyle('A' . $row . ':P' . $row)->getBorders()
                ->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet->getStyle('A' . $row . ':P' . $row)->getFont()->setBold(true)->setSize(8);
            $sheet->getStyle('A' . $row . ':P' . $row)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('M' . $row . ':O' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $row++;
        }

        $sheet->getStyle('A1:P' . $row)->getFont()->setName('Calibri');
        $sheet->setSelectedCell('A1');

        $filename = 'Laporan_Netto_' . $namaBulan . '_' . $tahun . '.xlsx';

        $this->response->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $this->response->setHeader('Cache-Control', 'max-age=0');

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return $this->response->setBody($content);
    }

    // ================= LAPORAN VOLUME SAMPAH =================

    public function volume()
    {
        $tpsModel = new TpsModel();

        $periode    = $this->request->getVar('periode') ?? 'bulanan';
        $id_tps     = $this->request->getVar('id_tps') ?? '';
        $tglAwal    = $this->request->getVar('tgl_awal') ?? date('Y-m-01');
        $tglAkhir   = $this->request->getVar('tgl_akhir') ?? date('Y-m-d');
        $tahun      = (int) ($this->request->getVar('tahun') ?? date('Y'));
        $tahunAwal  = (int) ($this->request->getVar('tahun_awal') ?? (date('Y') - 4));
        $tahunAkhir = (int) ($this->request->getVar('tahun_akhir') ?? date('Y'));

        [$rangeAwal, $rangeAkhir] = $this->tentukanRentang($periode, $tglAwal, $tglAkhir, $tahun, $tahunAwal, $tahunAkhir);

        $model  = new TimbanganModel();
        $rows   = $model->getVolumeReport($periode, $rangeAwal, $rangeAkhir, $id_tps ?: null);
        $groups = $this->kelompokkanVolume($rows);

        $data = [
            'active'      => 'laporan_volume',
            'title'       => 'Laporan Volume Sampah - SIMTIS',
            'tpsList'     => $tpsModel->orderBy('nama_tps', 'ASC')->findAll(),
            'periode'     => $periode,
            'id_tps'      => $id_tps,
            'tgl_awal'    => $tglAwal,
            'tgl_akhir'   => $tglAkhir,
            'tahun'       => $tahun,
            'tahun_awal'  => $tahunAwal,
            'tahun_akhir' => $tahunAkhir,
            'groups'      => $groups,
        ];

        return view('laporan/volume', $data);
    }

    public function volumeExcel()
    {
        [$groups, $meta] = $this->prosesVolumeRequest();
        return $this->buatExcelVolume($groups, $meta);
    }

    public function volumePdf()
    {
        [$groups, $meta] = $this->prosesVolumeRequest();

        $html = view('laporan/volume_pdf', [
            'groups' => $groups,
            'meta'   => $meta,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->loadHtml($html);
        $dompdf->render();

        $filename = 'Laporan_Volume_Sampah_' . date('YmdHis') . '.pdf';

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    // ============ HELPER VOLUME ============

    private function prosesVolumeRequest()
    {
        $tpsModel = new TpsModel();

        $periode    = $this->request->getVar('periode') ?? 'bulanan';
        $id_tps     = $this->request->getVar('id_tps') ?? '';
        $tglAwal    = $this->request->getVar('tgl_awal') ?? date('Y-m-01');
        $tglAkhir   = $this->request->getVar('tgl_akhir') ?? date('Y-m-d');
        $tahun      = (int) ($this->request->getVar('tahun') ?? date('Y'));
        $tahunAwal  = (int) ($this->request->getVar('tahun_awal') ?? (date('Y') - 4));
        $tahunAkhir = (int) ($this->request->getVar('tahun_akhir') ?? date('Y'));

        [$rangeAwal, $rangeAkhir] = $this->tentukanRentang($periode, $tglAwal, $tglAkhir, $tahun, $tahunAwal, $tahunAkhir);

        $model  = new TimbanganModel();
        $rows   = $model->getVolumeReport($periode, $rangeAwal, $rangeAkhir, $id_tps ?: null);
        $groups = $this->kelompokkanVolume($rows);

        $namaTpsTerpilih = 'Semua TPS';
        if (!empty($id_tps)) {
            $tps = $tpsModel->find($id_tps);
            $namaTpsTerpilih = $tps['nama_tps'] ?? 'TPS';
        }

        $labelPeriode = [
            'harian'  => 'Harian (' . date('d-m-Y', strtotime($rangeAwal)) . ' s/d ' . date('d-m-Y', strtotime($rangeAkhir)) . ')',
            'bulanan' => 'Bulanan (Tahun ' . $tahun . ')',
            'tahunan' => 'Tahunan (' . $tahunAwal . ' s/d ' . $tahunAkhir . ')',
        ];

        $meta = [
            'periode'      => $periode,
            'labelPeriode' => $labelPeriode[$periode] ?? $periode,
            'namaTps'      => $namaTpsTerpilih,
            'tglCetak'     => date('d-m-Y H:i'),
        ];

        return [$groups, $meta];
    }

    private function tentukanRentang($periode, $tglAwal, $tglAkhir, $tahun, $tahunAwal, $tahunAkhir)
    {
        switch ($periode) {
            case 'harian':
                return [$tglAwal, $tglAkhir];
            case 'tahunan':
                return [$tahunAwal . '-01-01', $tahunAkhir . '-12-31'];
            case 'bulanan':
            default:
                return [$tahun . '-01-01', $tahun . '-12-31'];
        }
    }

    // Kelompokkan hasil query flat menjadi per-periode (dengan breakdown TPS & total per periode)
    private function kelompokkanVolume($rows)
    {
        $groups = [];

        foreach ($rows as $r) {
            $key = $r['periode_key'];
            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'label'          => $r['periode_label'],
                    'rows'           => [],
                    'totalVolume'    => 0,
                    'totalTransaksi' => 0,
                ];
            }
            $groups[$key]['rows'][] = $r;
            $groups[$key]['totalVolume']    += (float) $r['volume'];
            $groups[$key]['totalTransaksi'] += (int) $r['jumlah_transaksi'];
        }

        ksort($groups);

        return array_values($groups);
    }

    private function buatExcelVolume($groups, $meta)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Volume Sampah');

        $widths = ['A' => 16, 'B' => 28, 'C' => 22, 'D' => 16, 'E' => 16];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        $sheet->setCellValue('A1', 'LAPORAN VOLUME SAMPAH TPA DADAPAN');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('A2', 'Periode: ' . $meta['labelPeriode'] . '   |   TPS: ' . $meta['namaTps']);
        $sheet->mergeCells('A2:E2');
        $sheet->getStyle('A2')->getFont()->setSize(10);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        $row = 4;
        $header = ['Periode', 'TPS', 'Kecamatan', 'Jumlah Transaksi', 'Volume (Kg)'];
        $col = 'A';
        foreach ($header as $h) {
            $sheet->setCellValue($col . $row, $h);
            $col++;
        }
        $sheet->getStyle('A' . $row . ':E' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':E' . $row)->getFill()
            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CCCCFF');
        $sheet->getStyle('A' . $row . ':E' . $row)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A' . $row . ':E' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $row++;

        $grandTotalVolume = 0;
        $grandTotalTransaksi = 0;

        foreach ($groups as $g) {
            $startRow = $row;
            foreach ($g['rows'] as $r) {
                $sheet->setCellValue('A' . $row, $g['label']);
                $sheet->setCellValue('B' . $row, $r['nama_tps'] ?? 'Tanpa TPS');
                $sheet->setCellValue('C' . $row, $r['kecamatan'] ?? '-');
                $sheet->setCellValue('D' . $row, (int) $r['jumlah_transaksi']);
                $sheet->setCellValue('E' . $row, (float) $r['volume']);
                $row++;
            }

            $sheet->setCellValue('A' . $row, $g['label'] . ' - TOTAL');
            $sheet->mergeCells('A' . $row . ':C' . $row);
            $sheet->setCellValue('D' . $row, $g['totalTransaksi']);
            $sheet->setCellValue('E' . $row, $g['totalVolume']);
            $sheet->getStyle('A' . $row . ':E' . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row . ':E' . $row)->getFill()
                ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F2F2F2');
            $row++;

            $grandTotalVolume    += $g['totalVolume'];
            $grandTotalTransaksi += $g['totalTransaksi'];

            $sheet->getStyle('A' . $startRow . ':E' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_HAIR);
        }

        $sheet->setCellValue('A' . $row, 'GRAND TOTAL');
        $sheet->mergeCells('A' . $row . ':C' . $row);
        $sheet->setCellValue('D' . $row, $grandTotalTransaksi);
        $sheet->setCellValue('E' . $row, $grandTotalVolume);
        $sheet->getStyle('A' . $row . ':E' . $row)->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('A' . $row . ':E' . $row)->getFill()
            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CCCCFF');
        $sheet->getStyle('A' . $row . ':E' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        $sheet->getStyle('D4:E' . $row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('A1:E' . $row)->getFont()->setName('Calibri');

        $filename = 'Laporan_Volume_Sampah_' . date('YmdHis') . '.xlsx';

        $this->response->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $this->response->setHeader('Cache-Control', 'max-age=0');

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return $this->response->setBody($content);
    }

    // ================= LAPORAN PENDAPATAN =================

    public function pendapatan()
    {
        $tpsModel = new TpsModel();

        $periode    = $this->request->getVar('periode') ?? 'bulanan';
        $id_tps     = $this->request->getVar('id_tps') ?? '';
        $tglAwal    = $this->request->getVar('tgl_awal') ?? date('Y-m-01');
        $tglAkhir   = $this->request->getVar('tgl_akhir') ?? date('Y-m-d');
        $tahun      = (int) ($this->request->getVar('tahun') ?? date('Y'));
        $tahunAwal  = (int) ($this->request->getVar('tahun_awal') ?? (date('Y') - 4));
        $tahunAkhir = (int) ($this->request->getVar('tahun_akhir') ?? date('Y'));

        [$rangeAwal, $rangeAkhir] = $this->tentukanRentang($periode, $tglAwal, $tglAkhir, $tahun, $tahunAwal, $tahunAkhir);

        $model  = new TimbanganModel();
        $rows   = $model->getPendapatanReport($periode, $rangeAwal, $rangeAkhir, $id_tps ?: null);
        $groups = $this->kelompokkanPendapatan($rows);

        $data = [
            'active'      => 'laporan_pendapatan',
            'title'       => 'Laporan Pendapatan - SIMTIS',
            'tpsList'     => $tpsModel->orderBy('nama_tps', 'ASC')->findAll(),
            'periode'     => $periode,
            'id_tps'      => $id_tps,
            'tgl_awal'    => $tglAwal,
            'tgl_akhir'   => $tglAkhir,
            'tahun'       => $tahun,
            'tahun_awal'  => $tahunAwal,
            'tahun_akhir' => $tahunAkhir,
            'groups'      => $groups,
        ];

        return view('laporan/pendapatan', $data);
    }

    public function pendapatanExcel()
    {
        [$groups, $meta] = $this->prosesPendapatanRequest();
        return $this->buatExcelPendapatan($groups, $meta);
    }

    public function pendapatanPdf()
    {
        [$groups, $meta] = $this->prosesPendapatanRequest();

        $html = view('laporan/pendapatan_pdf', [
            'groups' => $groups,
            'meta'   => $meta,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->loadHtml($html);
        $dompdf->render();

        $filename = 'Laporan_Pendapatan_' . date('YmdHis') . '.pdf';

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    // ============ HELPER PENDAPATAN ============

    private function prosesPendapatanRequest()
    {
        $tpsModel = new TpsModel();

        $periode    = $this->request->getVar('periode') ?? 'bulanan';
        $id_tps     = $this->request->getVar('id_tps') ?? '';
        $tglAwal    = $this->request->getVar('tgl_awal') ?? date('Y-m-01');
        $tglAkhir   = $this->request->getVar('tgl_akhir') ?? date('Y-m-d');
        $tahun      = (int) ($this->request->getVar('tahun') ?? date('Y'));
        $tahunAwal  = (int) ($this->request->getVar('tahun_awal') ?? (date('Y') - 4));
        $tahunAkhir = (int) ($this->request->getVar('tahun_akhir') ?? date('Y'));

        [$rangeAwal, $rangeAkhir] = $this->tentukanRentang($periode, $tglAwal, $tglAkhir, $tahun, $tahunAwal, $tahunAkhir);

        $model  = new TimbanganModel();
        $rows   = $model->getPendapatanReport($periode, $rangeAwal, $rangeAkhir, $id_tps ?: null);
        $groups = $this->kelompokkanPendapatan($rows);

        $namaTpsTerpilih = 'Semua TPS';
        if (!empty($id_tps)) {
            $tps = $tpsModel->find($id_tps);
            $namaTpsTerpilih = $tps['nama_tps'] ?? 'TPS';
        }

        $labelPeriode = [
            'harian'  => 'Harian (' . date('d-m-Y', strtotime($rangeAwal)) . ' s/d ' . date('d-m-Y', strtotime($rangeAkhir)) . ')',
            'bulanan' => 'Bulanan (Tahun ' . $tahun . ')',
            'tahunan' => 'Tahunan (' . $tahunAwal . ' s/d ' . $tahunAkhir . ')',
        ];

        $meta = [
            'periode'      => $periode,
            'labelPeriode' => $labelPeriode[$periode] ?? $periode,
            'namaTps'      => $namaTpsTerpilih,
            'tglCetak'     => date('d-m-Y H:i'),
        ];

        return [$groups, $meta];
    }

    // Kelompokkan hasil query flat menjadi per-periode (dengan breakdown TPS & total per periode)
    private function kelompokkanPendapatan($rows)
    {
        $groups = [];

        foreach ($rows as $r) {
            $key = $r['periode_key'];
            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'label'             => $r['periode_label'],
                    'rows'              => [],
                    'totalVolume'       => 0,
                    'totalPendapatan'   => 0,
                    'totalTransaksi'    => 0,
                ];
            }
            $groups[$key]['rows'][] = $r;
            $groups[$key]['totalVolume']     += (float) $r['volume'];
            $groups[$key]['totalPendapatan'] += (float) $r['pendapatan'];
            $groups[$key]['totalTransaksi']  += (int) $r['jumlah_transaksi'];
        }

        ksort($groups);

        return array_values($groups);
    }

    private function buatExcelPendapatan($groups, $meta)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pendapatan');

        $widths = ['A' => 16, 'B' => 28, 'C' => 22, 'D' => 16, 'E' => 16, 'F' => 18];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        $sheet->setCellValue('A1', 'LAPORAN PENDAPATAN TPA DADAPAN');
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('A2', 'Periode: ' . $meta['labelPeriode'] . '   |   TPS: ' . $meta['namaTps']);
        $sheet->mergeCells('A2:F2');
        $sheet->getStyle('A2')->getFont()->setSize(10);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        $row = 4;
        $header = ['Periode', 'TPS', 'Kecamatan', 'Jumlah Transaksi', 'Volume (Kg)', 'Pendapatan (Rp)'];
        $col = 'A';
        foreach ($header as $h) {
            $sheet->setCellValue($col . $row, $h);
            $col++;
        }
        $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':F' . $row)->getFill()
            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CCCCFF');
        $sheet->getStyle('A' . $row . ':F' . $row)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A' . $row . ':F' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $row++;

        $grandVolume = 0;
        $grandPendapatan = 0;
        $grandTransaksi = 0;

        foreach ($groups as $g) {
            $startRow = $row;
            foreach ($g['rows'] as $r) {
                $sheet->setCellValue('A' . $row, $g['label']);
                $sheet->setCellValue('B' . $row, $r['nama_tps'] ?? 'Tanpa TPS');
                $sheet->setCellValue('C' . $row, $r['kecamatan'] ?? '-');
                $sheet->setCellValue('D' . $row, (int) $r['jumlah_transaksi']);
                $sheet->setCellValue('E' . $row, (float) $r['volume']);
                $sheet->setCellValue('F' . $row, (float) $r['pendapatan']);
                $row++;
            }

            $sheet->setCellValue('A' . $row, $g['label'] . ' - TOTAL');
            $sheet->mergeCells('A' . $row . ':C' . $row);
            $sheet->setCellValue('D' . $row, $g['totalTransaksi']);
            $sheet->setCellValue('E' . $row, $g['totalVolume']);
            $sheet->setCellValue('F' . $row, $g['totalPendapatan']);
            $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row . ':F' . $row)->getFill()
                ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F2F2F2');
            $row++;

            $grandVolume     += $g['totalVolume'];
            $grandPendapatan += $g['totalPendapatan'];
            $grandTransaksi  += $g['totalTransaksi'];

            $sheet->getStyle('A' . $startRow . ':F' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_HAIR);
        }

        $sheet->setCellValue('A' . $row, 'GRAND TOTAL');
        $sheet->mergeCells('A' . $row . ':C' . $row);
        $sheet->setCellValue('D' . $row, $grandTransaksi);
        $sheet->setCellValue('E' . $row, $grandVolume);
        $sheet->setCellValue('F' . $row, $grandPendapatan);
        $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('A' . $row . ':F' . $row)->getFill()
            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CCCCFF');
        $sheet->getStyle('A' . $row . ':F' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        $sheet->getStyle('D4:E' . $row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('F4:F' . $row)->getNumberFormat()->setFormatCode('"Rp" #,##0');
        $sheet->getStyle('A1:F' . $row)->getFont()->setName('Calibri');

        $filename = 'Laporan_Pendapatan_' . date('YmdHis') . '.xlsx';

        $this->response->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $this->response->setHeader('Cache-Control', 'max-age=0');

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return $this->response->setBody($content);
    }

    // ================= LAPORAN TRANSAKSI =================

    public function transaksi()
    {
        $truckModel = new TruckModel();
        $sopirModel = new SopirModel();
        $timbanganModel = new TimbanganModel();

        $id_truck = $this->request->getVar('id_truck') ?? '';
        $id_sopir = $this->request->getVar('id_sopir') ?? '';
        $relasi   = $this->request->getVar('relasi') ?? '';
        $tglAwal  = $this->request->getVar('tgl_awal') ?? '';
        $tglAkhir = $this->request->getVar('tgl_akhir') ?? '';

        $rows = $timbanganModel->getTransaksiReport(
            $id_truck ?: null,
            $id_sopir ?: null,
            $relasi ?: null,
            $tglAwal ?: null,
            $tglAkhir ?: null
        );

        $no = 1;
        foreach ($rows as &$r) {
            $r['no'] = $no++;
        }
        unset($r);

        $data = [
            'active'    => 'laporan_transaksi',
            'title'     => 'Laporan Transaksi - SIMTIS',
            'truckList' => $truckModel->orderBy('nomor_polisi', 'ASC')->findAll(),
            'sopirList' => $sopirModel->orderBy('nama_sopir', 'ASC')->findAll(),
            'relasiList'=> $timbanganModel->getDistinctRelasi(),
            'id_truck'  => $id_truck,
            'id_sopir'  => $id_sopir,
            'relasi'    => $relasi,
            'tgl_awal'  => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'rows'      => $rows,
        ];

        return view('laporan/transaksi', $data);
    }

    public function transaksiExcel()
    {
        [$rows, $meta] = $this->prosesTransaksiRequest();
        return $this->buatExcelTransaksi($rows, $meta);
    }

    public function transaksiPdf()
    {
        [$rows, $meta] = $this->prosesTransaksiRequest();

        $html = view('laporan/transaksi_pdf', [
            'rows' => $rows,
            'meta' => $meta,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->loadHtml($html);
        $dompdf->render();

        $filename = 'Laporan_Transaksi_' . date('YmdHis') . '.pdf';

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    // ============ HELPER TRANSAKSI ============

    private function prosesTransaksiRequest()
    {
        $truckModel = new TruckModel();
        $sopirModel = new SopirModel();
        $timbanganModel = new TimbanganModel();

        $id_truck = $this->request->getVar('id_truck') ?? '';
        $id_sopir = $this->request->getVar('id_sopir') ?? '';
        $relasi   = $this->request->getVar('relasi') ?? '';
        $tglAwal  = $this->request->getVar('tgl_awal') ?? '';
        $tglAkhir = $this->request->getVar('tgl_akhir') ?? '';

        $rows = $timbanganModel->getTransaksiReport(
            $id_truck ?: null,
            $id_sopir ?: null,
            $relasi ?: null,
            $tglAwal ?: null,
            $tglAkhir ?: null
        );

        $no = 1;
        foreach ($rows as &$r) {
            $r['no'] = $no++;
        }
        unset($r);

        $namaTruck = 'Semua Truck';
        if (!empty($id_truck)) {
            $truck = $truckModel->find($id_truck);
            $namaTruck = $truck['nomor_polisi'] ?? 'Truck';
        }

        $namaSopir = 'Semua Supir';
        if (!empty($id_sopir)) {
            $sopir = $sopirModel->find($id_sopir);
            $namaSopir = $sopir['nama_sopir'] ?? 'Supir';
        }

        $namaRelasi = !empty($relasi) ? $relasi : 'Semua Relasi';

        $labelPeriode = 'Semua Periode';
        if (!empty($tglAwal) && !empty($tglAkhir)) {
            $labelPeriode = date('d-m-Y', strtotime($tglAwal)) . ' s/d ' . date('d-m-Y', strtotime($tglAkhir));
        } elseif (!empty($tglAwal)) {
            $labelPeriode = 'Mulai ' . date('d-m-Y', strtotime($tglAwal));
        } elseif (!empty($tglAkhir)) {
            $labelPeriode = 'Sampai ' . date('d-m-Y', strtotime($tglAkhir));
        }

        $meta = [
            'namaTruck'    => $namaTruck,
            'namaSopir'    => $namaSopir,
            'namaRelasi'   => $namaRelasi,
            'labelPeriode' => $labelPeriode,
            'tglCetak'     => date('d-m-Y H:i'),
        ];

        return [$rows, $meta];
    }

    private function buatExcelTransaksi($rows, $meta)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Transaksi');

        $widths = [
            'A' => 4.5, 'B' => 13, 'C' => 10, 'D' => 8, 'E' => 10, 'F' => 8,
            'G' => 12, 'H' => 20, 'I' => 12, 'J' => 20, 'K' => 9, 'L' => 9,
            'M' => 9, 'N' => 9, 'O' => 11, 'P' => 13,
        ];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI TPA DADAPAN');
        $sheet->mergeCells('A1:P1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('A2', 'Truck: ' . $meta['namaTruck'] . '   |   Supir: ' . $meta['namaSopir'] . '   |   Relasi: ' . $meta['namaRelasi'] . '   |   Periode: ' . $meta['labelPeriode']);
        $sheet->mergeCells('A2:P2');
        $sheet->getStyle('A2')->getFont()->setSize(10);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        $row = 4;
        $header = ['No','Ticket','Tgl. Timbang I','Jam. Timbang I','Tgl. Timbang II','Jam Timbang II','Truck','TPS','Supir','Relasi','Berat I','Berat II','Berat Nett','Harga/Kg','Total / Kg','Kecamatan'];
        $col = 'A';
        foreach ($header as $h) {
            $sheet->setCellValue($col . $row, $h);
            $col++;
        }
        $sheet->getStyle('A' . $row . ':P' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':P' . $row)->getFill()
            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CCCCFF');
        $sheet->getStyle('A' . $row . ':P' . $row)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A' . $row . ':P' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $row++;

        $dataStart = $row;
        foreach ($rows as $r) {
            $sheet->setCellValue('A' . $row, $r['no']);
            $sheet->setCellValue('B' . $row, $r['ticket']);
            $sheet->setCellValue('C' . $row, !empty($r['tanggal_timbang1']) ? date('d/m/Y', strtotime($r['tanggal_timbang1'])) : '');
            $sheet->setCellValue('D' . $row, !empty($r['jam_timbang1']) ? substr($r['jam_timbang1'], 0, 5) : '');
            $sheet->setCellValue('E' . $row, !empty($r['tanggal_timbang2']) ? date('d/m/Y', strtotime($r['tanggal_timbang2'])) : '');
            $sheet->setCellValue('F' . $row, !empty($r['jam_timbang2']) ? substr($r['jam_timbang2'], 0, 5) : '');
            $sheet->setCellValue('G' . $row, $r['nomor_polisi'] ?? '');
            $sheet->setCellValue('H' . $row, $r['nama_tps'] ?? '');
            $sheet->setCellValue('I' . $row, $r['nama_sopir'] ?? '');
            $sheet->setCellValue('J' . $row, $r['relasi'] ?? '');
            $sheet->setCellValue('K' . $row, (float) ($r['berat1'] ?? 0));
            $sheet->setCellValue('L' . $row, (float) ($r['berat2'] ?? 0));
            $sheet->setCellValue('M' . $row, '=K' . $row . '-L' . $row);
            $sheet->setCellValue('N' . $row, $r['harga'] !== null ? (float) $r['harga'] : null);
            $sheet->setCellValue('O' . $row, '=IF(N' . $row . '="","",M' . $row . '*N' . $row . ')');
            $sheet->setCellValue('P' . $row, $r['kecamatan'] ?? '');
            $row++;
        }
        $dataEnd = $row - 1;

        if ($dataEnd >= $dataStart) {
            $sheet->getStyle('A' . $dataStart . ':P' . $dataEnd)->getBorders()
                ->getAllBorders()->setBorderStyle(Border::BORDER_HAIR);
            $sheet->getStyle('A' . $dataStart . ':P' . $dataEnd)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('K' . $dataStart . ':O' . $dataEnd)->getNumberFormat()->setFormatCode('#,##0');
        }

        $sheet->setCellValue('A' . $row, 'TOTAL');
        $sheet->mergeCells('A' . $row . ':L' . $row);
        if ($dataEnd >= $dataStart) {
            $sheet->setCellValue('M' . $row, '=SUM(M' . $dataStart . ':M' . $dataEnd . ')');
            $sheet->setCellValue('O' . $row, '=SUM(O' . $dataStart . ':O' . $dataEnd . ')');
        }
        $sheet->getStyle('A' . $row . ':P' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':P' . $row)->getFill()
            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CCCCFF');
        $sheet->getStyle('A' . $row . ':P' . $row)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A' . $row . ':P' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('M' . $row . ':O' . $row)->getNumberFormat()->setFormatCode('#,##0');

        $sheet->getStyle('A1:P' . $row)->getFont()->setName('Calibri');

        $filename = 'Laporan_Transaksi_' . date('YmdHis') . '.xlsx';

        $this->response->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $this->response->setHeader('Cache-Control', 'max-age=0');

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return $this->response->setBody($content);
    }
}