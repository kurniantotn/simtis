<?php

namespace App\Controllers;

use App\Models\TimbanganModel;
use App\Models\TpsModel;

class Laporan extends BaseController
{
    public function __construct()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        $this->model = new TimbanganModel();
        $this->tpsModel = new TpsModel();
    }

    public function index()
    {
        // Summary untuk cards di index
        $data['jumlah_hari_ini'] = $this->model->getJumlahTransaksiByDate(date('Y-m-d'));
        $data['netto_bulan_ini'] = $this->model->getBeratNettoByMonth(date('m'), date('Y'));
        $data['total_tahun_ini'] = $this->model->getTotalByYear(date('Y'));
        
        return view('laporan/index', $data);
    }

    public function harian()
    {
        $tanggal = $this->request->getVar('tanggal') ?? date('Y-m-d');
        
        $data['detail'] = $this->model->getByDate($tanggal);
        $data['total'] = $this->model->getTotalByDate($tanggal);
        $data['netto'] = $this->model->getBeratNettoByDate($tanggal);
        $data['jumlah'] = $this->model->getJumlahTransaksiByDate($tanggal);
        $data['tanggal'] = $tanggal;
        
        return view('laporan/harian', $data);
    }

    public function bulanan()
    {
        $bulan = $this->request->getVar('bulan') ?? date('m');
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        
        $data['detail'] = $this->model->getByDateRange(
            $tahun . '-' . $bulan . '-01',
            $tahun . '-' . $bulan . '-' . date('t', mktime(0, 0, 0, $bulan, 1, $tahun))
        );
        $data['total'] = $this->model->getTotalByMonth($bulan, $tahun);
        $data['netto'] = $this->model->getBeratNettoByMonth($bulan, $tahun);
        $data['jumlah'] = $this->model->getJumlahTransaksiByMonth($bulan, $tahun);
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;
        
        return view('laporan/bulanan', $data);
    }

    public function tahunan()
    {
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        
        $data['detail'] = $this->model->getAllByYear($tahun);
        $data['total'] = $this->model->getTotalByYear($tahun);
        $data['netto'] = $this->model->getBeratNettoByYear($tahun);
        $data['jumlah'] = $this->model->getJumlahTransaksiByYear($tahun);
        $data['tahun'] = $tahun;
        
        return view('laporan/tahunan', $data);
    }

    // ========== EXPORT CSV ==========
    public function csvHarian()
    {
        $tanggal = $this->request->getVar('tanggal') ?? date('Y-m-d');
        $detail = $this->model->getByDate($tanggal);
        
        $filename = 'laporan_harian_' . $tanggal . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        fputcsv($output, ['No', 'Ticket', 'TPS', 'Sopir', 'Truck', 'Tgl/Jam', 'Berat 1', 'Berat 2', 'Netto', 'Harga', 'Total']);
        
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
                $d['harga'],
                $d['total']
            ]);
        }
        
        fclose($output);
    }

    public function csvBulanan()
    {
        $bulan = $this->request->getVar('bulan') ?? date('m');
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        
        $detail = $this->model->getByDateRange(
            $tahun . '-' . $bulan . '-01',
            $tahun . '-' . $bulan . '-' . date('t', mktime(0, 0, 0, $bulan, 1, $tahun))
        );
        
        $filename = 'laporan_bulanan_' . $bulan . '_' . $tahun . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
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
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        $detail = $this->model->getAllByYear($tahun);
        
        $filename = 'laporan_tahunan_' . $tahun . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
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

    // ========== EXPORT PDF (Langsung di Controller) ==========
    public function pdfHarian()
    {
        $tanggal = $this->request->getVar('tanggal') ?? date('Y-m-d');
        $detail = $this->model->getByDate($tanggal);
        
        $html = '<!DOCTYPE html>
<html><head><title>Laporan Harian</title>
<style>
body { font-family: Arial, sans-serif; font-size: 11px; }
h2 { margin-bottom: 5px; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { border: 1px solid #000; padding: 6px; font-size: 10px; text-align: left; }
th { background: #eee; }
.text-right { text-align: right; }
</style>
</head><body>
<h2>LAPORAN HARIAN</h2>
<p><strong>Tanggal:</strong> ' . $tanggal . '</p>
<table>
<tr><th>No</th><th>Ticket</th><th>TPS</th><th>Sopir</th><th>Berat 1</th><th>Berat 2</th><th>Netto</th><th>Total</th></tr>';
        
        $no = 1;
        $totalNetto = 0;
        $totalRupiah = 0;
        foreach ($detail as $d) {
            $html .= '<tr><td>' . $no++ . '</td>';
            $html .= '<td>' . $d['ticket'] . '</td>';
            $html .= '<td>' . $d['nama_tps'] . '</td>';
            $html .= '<td>' . ($d['nama_sopir'] ?? '-') . '</td>';
            $html .= '<td class="text-right">' . number_format($d['berat1']) . '</td>';
            $html .= '<td class="text-right">' . number_format($d['berat2'] ?? 0) . '</td>';
            $html .= '<td class="text-right"><strong>' . number_format($d['berat_netto']) . '</strong></td>';
            $html .= '<td class="text-right"><strong>Rp ' . number_format($d['total']) . '</strong></td></tr>';
            $totalNetto += $d['berat_netto'];
            $totalRupiah += $d['total'];
        }
        
        $html .= '<tr><td colspan="6"><strong>Total</strong></td>';
        $html .= '<td class="text-right"><strong>' . number_format($totalNetto) . '</strong></td>';
        $html .= '<td class="text-right"><strong>Rp ' . number_format($totalRupiah) . '</strong></td></tr>';
        $html .= '</table></body></html>';
        
        $this->downloadPdf($html, 'laporan_harian_' . $tanggal . '.pdf');
    }

    public function pdfBulanan()
    {
        $bulan = $this->request->getVar('bulan') ?? date('m');
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        
        $detail = $this->model->getByDateRange(
            $tahun . '-' . $bulan . '-01',
            $tahun . '-' . $bulan . '-' . date('t', mktime(0, 0, 0, $bulan, 1, $tahun))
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
<p><strong>Bulan:</strong> ' . bulanindo($bulan) . ' ' . $tahun . '</p>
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
            $html .= '<td class="text-right"><strong>' . number_format($d['berat_netto']) . '</strong></td>';
            $html .= '<td class="text-right"><strong>Rp ' . number_format($d['total']) . '</strong></td></tr>';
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
        $tahun = $this->request->getVar('tahun') ?? date('Y');
        $detail = $this->model->getAllByYear($tahun);
        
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
            $html .= '<td class="text-right"><strong>' . number_format($d['berat_netto']) . '</strong></td>';
            $html .= '<td class="text-right"><strong>Rp ' . number_format($d['total']) . '</strong></td></tr>';
            $totalNetto += $d['berat_netto'];
            $totalRupiah += $d['total'];
        }
        
        $html .= '<tr><td colspan="4"><strong>Total</strong></td>';
        $html .= '<td class="text-right"><strong>' . number_format($totalNetto) . '</strong></td>';
        $html .= '<td class="text-right"><strong>Rp ' . number_format($totalRupiah) . '</strong></td></tr>';
        $html .= '</table></body></html>';
        
        $this->downloadPdf($html, 'laporan_tahunan_' . $tahun . '.pdf');
    }

    // Helper PDF Download
    private function downloadPdf($html, $filename)
    {
        // Cek apakah dompdf tersedia
        if (!class_exists('Dompdf\Dompdf')) {
            // Jika tidak ada, tampilkan HTML saja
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

// Helper fungsi bulan indo
function bulanindo($bulan) {
    $nama = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $nama[(int)$bulan];
}