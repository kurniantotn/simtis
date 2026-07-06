<?php

namespace App\Controllers;

use App\Models\TimbanganModel;
use App\Models\TpsModel;

class Laporan extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        $model = new TimbanganModel();
        
        $data['jumlah_hari_ini'] = $model->getJumlahTransaksiByDate(date('Y-m-d'));
        $data['netto_bulan_ini'] = $model->getBeratNettoByMonth(date('m'), date('Y'));
        $data['total_tahun_ini'] = $model->getTotalByYear(date('Y'));
        $data['active'] = 'laporan';
        $data['title'] = 'Laporan - SIMTIS';
        
        return view('laporan/index', $data);
    }

    public function harian()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        $model = new TimbanganModel();
        
        $tanggal = $this->request->getVar('tanggal') ?? date('Y-m-d');
        
        $data['detail'] = $model->getByDate($tanggal);
        $data['total'] = $model->getTotalByDate($tanggal);
        $data['netto'] = $model->getBeratNettoByDate($tanggal);
        $data['jumlah'] = $model->getJumlahTransaksiByDate($tanggal);
        $data['tanggal'] = $tanggal;
        $data['active'] = 'laporan';
        $data['title'] = 'Laporan Harian - SIMTIS';
        
        return view('laporan/harian', $data);
    }

    public function bulanan()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        $model = new TimbanganModel();
        
        $bulan = $this->request->getVar('bulan') ?? date('m');
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        $tglAkhir = date('t', mktime(0, 0, 0, $bulan, 1, $tahun));
        
        $data['detail'] = $model->getByDateRange(
            $tahun . '-' . $bulan . '-01',
            $tahun . '-' . $bulan . '-' . $tglAkhir
        );
        $data['total'] = $model->getTotalByMonth($bulan, $tahun);
        $data['netto'] = $model->getBeratNettoByMonth($bulan, $tahun);
        $data['jumlah'] = $model->getJumlahTransaksiByMonth($bulan, $tahun);
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;
        $data['active'] = 'laporan';
        $data['title'] = 'Laporan Bulanan - SIMTIS';
        
        return view('laporan/bulanan', $data);
    }

    public function tahunan()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        $model = new TimbanganModel();
        
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        
        $data['detail'] = $model->getAllByYear($tahun);
        $data['total'] = $model->getTotalByYear($tahun);
        $data['netto'] = $model->getBeratNettoByYear($tahun);
        $data['jumlah'] = $model->getJumlahTransaksiByYear($tahun);
        $data['tahun'] = $tahun;
        $data['active'] = 'laporan';
        $data['title'] = 'Laporan Tahunan - SIMTIS';
        
        return view('laporan/tahunan', $data);
    }

    // ========== EXPORT CSV ==========
    public function csvHarian()
    {
        $model = new TimbanganModel();
        $tanggal = $this->request->getVar('tanggal') ?? date('Y-m-d');
        $detail = $model->getByDate($tanggal);
        
        $filename = 'laporan_harian_' . $tanggal . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        fputcsv($output, ['No', 'Ticket', 'TPS', 'Sopir', 'Truck', 'Tgl/Jam', 'Berat 1', 'Berat 2', 'Netto', 'Total']);
        
        $no = 1;
        foreach ($detail as $d) {
            fputcsv($output, [
                $no++,
                $d['ticket'],
                $d['nama_tps'],
                $d['nama_sopir'] ?? '-',
                $d['nomor_polisi'] ?? '-',
                $d['tanggal_timbang1'] . ' ' . $d['jam_timbang1'],
                $d['berat1'],
                $d['berat2'] ?? '-',
                $d['berat_netto'],
                $d['total']
            ]);
        }
        
        fclose($output);
    }

    public function csvBulanan()
    {
        $model = new TimbanganModel();
        
        $bulan = $this->request->getVar('bulan') ?? date('m');
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        $tglAkhir = date('t', mktime(0, 0, 0, $bulan, 1, $tahun));
        
        $detail = $model->getByDateRange(
            $tahun . '-' . $bulan . '-01',
            $tahun . '-' . $bulan . '-' . $tglAkhir
        );
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="laporan_bulanan_' . $bulan . '_' . $tahun . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        fputcsv($output, ['No', 'Ticket', 'TPS', 'Tanggal', 'Netto', 'Total']);
        
        $no = 1;
        foreach ($detail as $d) {
            fputcsv($output, [
                $no++,
                $d['ticket'],
                $d['nama_tps'],
                $d['tanggal_timbang1'],
                $d['berat_netto'],
                $d['total']
            ]);
        }
        
        fclose($output);
    }

    public function csvTahunan()
    {
        $model = new TimbanganModel();
        
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        $detail = $model->getAllByYear($tahun);
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="laporan_tahunan_' . $tahun . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        fputcsv($output, ['No', 'Ticket', 'TPS', 'Tanggal', 'Netto', 'Total']);
        
        $no = 1;
        foreach ($detail as $d) {
            fputcsv($output, [
                $no++,
                $d['ticket'],
                $d['nama_tps'],
                $d['tanggal_timbang1'],
                $d['berat_netto'],
                $d['total']
            ]);
        }
        
        fclose($output);
    }

    // ========== EXPORT PDF ==========
    public function pdfHarian()
    {
        $model = new TimbanganModel();
        
        $tanggal = $this->request->getVar('tanggal') ?? date('Y-m-d');
        $detail = $model->getByDate($tanggal);
        
        $html = '<!DOCTYPE html>
<html><head><title>Laporan Harian</title>
<style>
body { font-family: Arial, sans-serif; font-size: 11px; }
h2 { margin-bottom: 5px; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { border: 1px solid #000; padding: 6px; font-size: 10px; }
th { background: #eee; }
.text-right { text-align: right; }
</style>
</head><body>
<h2>LAPORAN HARIAN</h2>
<p><strong>Tanggal:</strong> ' . $tanggal . '</p>
<table>
<tr><th>No</th><th>Ticket</th><th>TPS</th><th>Netto</th><th>Total</th></tr>';
        
        $no = 1;
        $totalNetto = 0;
        $totalRupiah = 0;
        foreach ($detail as $d) {
            $html .= '<tr><td>' . $no++ . '</td>';
            $html .= '<td>' . $d['ticket'] . '</td>';
            $html .= '<td>' . $d['nama_tps'] . '</td>';
            $html .= '<td class="text-right">' . number_format($d['berat_netto']) . '</td>';
            $html .= '<td class="text-right">Rp ' . number_format($d['total']) . '</td></tr>';
            $totalNetto += $d['berat_netto'];
            $totalRupiah += $d['total'];
        }
        
        $html .= '<tr><td colspan="3"><strong>Total</strong></td>';
        $html .= '<td class="text-right"><strong>' . number_format($totalNetto) . '</strong></td>';
        $html .= '<td class="text-right"><strong>Rp ' . number_format($totalRupiah) . '</strong></td></tr>';
        $html .= '</table></body></html>';
        
        $this->downloadPdf($html, 'laporan_harian_' . $tanggal . '.pdf');
    }

    public function pdfBulanan()
    {
        $model = new TimbanganModel();
        
        $bulan = $this->request->getVar('bulan') ?? date('m');
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        $tglAkhir = date('t', mktime(0, 0, 0, $bulan, 1, $tahun));
        
        $detail = $model->getByDateRange(
            $tahun . '-' . $bulan . '-01',
            $tahun . '-' . $bulan . '-' . $tglAkhir
        );
        
        $html = '<!DOCTYPE html>
<html><head><title>Laporan Bulanan</title>
<style>
body { font-family: Arial, sans-serif; font-size: 11px; }
h2 { margin-bottom: 5px; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { border: 1px solid #000; padding: 6px; font-size: 10px; }
th { background: #eee; }
.text-right { text-align: right; }
</style>
</head><body>
<h2>LAPORAN BULANAN</h2>
<p><strong>Bulan:</strong> ' . bulan_indo($bulan) . ' ' . $tahun . '</p>
<table>
<tr><th>No</th><th>Ticket</th><th>TPS</th><th>Tanggal</th><th>Netto</th><th>Total</th></tr>';
        
        $no = 1;
        $totalNetto = 0;
        $totalRupiah = 0;
        foreach ($detail as $d) {
            $html .= '<tr><td>' . $no++ . '</td>';
            $html .= '<td>' . $d['ticket'] . '</td>';
            $html .= '<td>' . $d['nama_tps'] . '</td>';
            $html .= '<td>' . $d['tanggal_timbang1'] . '</td>';
            $html .= '<td class="text-right">' . number_format($d['berat_netto']) . '</td>';
            $html .= '<td class="text-right">Rp ' . number_format($d['total']) . '</td></tr>';
            $totalNetto += $d['berat_netto'];
            $totalRupiah += $d['total'];
        }
        
        $html .= '<tr><td colspan="4"><strong>Total</strong></td>';
        $html .= '<td class="text-right"><strong>' . number_format($totalNetto) . '</strong></td>';
        $html .= '<td class="text-right"><strong>Rp ' . number_format($totalRupiah) . '</strong></td></tr>';
        $html .= '</table></body></html>';
        
        $this->downloadPdf($html, 'laporan_bulanan_' . $bulan . '_' . $tahun . '.pdf');
    }

    public function pdfTahunan()
    {
        $model = new TimbanganModel();
        
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        $detail = $model->getAllByYear($tahun);
        
        $html = '<!DOCTYPE html>
<html><head><title>Laporan Tahunan</title>
<style>
body { font-family: Arial, sans-serif; font-size: 11px; }
h2 { margin-bottom: 5px; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { border: 1px solid #000; padding: 6px; font-size: 10px; }
th { background: #eee; }
.text-right { text-align: right; }
</style>
</head><body>
<h2>LAPORAN TAHUNAN</h2>
<p><strong>Tahun:</strong> ' . $tahun . '</p>
<table>
<tr><th>No</th><th>Ticket</th><th>TPS</th><th>Tanggal</th><th>Netto</th><th>Total</th></tr>';
        
        $no = 1;
        $totalNetto = 0;
        $totalRupiah = 0;
        foreach ($detail as $d) {
            $html .= '<tr><td>' . $no++ . '</td>';
            $html .= '<td>' . $d['ticket'] . '</td>';
            $html .= '<td>' . $d['nama_tps'] . '</td>';
            $html .= '<td>' . $d['tanggal_timbang1'] . '</td>';
            $html .= '<td class="text-right">' . number_format($d['berat_netto']) . '</td>';
            $html .= '<td class="text-right">Rp ' . number_format($d['total']) . '</td></tr>';
            $totalNetto += $d['berat_netto'];
            $totalRupiah += $d['total'];
        }
        
        $html .= '<tr><td colspan="4"><strong>Total</strong></td>';
        $html .= '<td class="text-right"><strong>' . number_format($totalNetto) . '</strong></td>';
        $html .= '<td class="text-right"><strong>Rp ' . number_format($totalRupiah) . '</strong></td></tr>';
        $html .= '</table></body></html>';
        
        $this->downloadPdf($html, 'laporan_tahunan_' . $tahun . '.pdf');
    }

    // Helper PDF
    private function downloadPdf($html, $filename)
    {
        if (!class_exists('Dompdf\Dompdf')) {
            echo $html;
            return;
        }
        
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        $dompdf->stream($filename);
    }
}

// Helper bulan indo
function bulan_indo($bulan) {
    $nama = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $nama[(int)$bulan];
}