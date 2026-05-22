<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\TruckModel;
use App\Models\SopirModel;
use App\Models\TpsModel;
use App\Models\TimbanganModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Inisiasi Model
        $userModel = new UserModel();
        $truckModel = new TruckModel();
        $sopirModel = new SopirModel();
        $tpsModel = new TpsModel();
        $timbanganModel = new TimbanganModel();

        // ===== STATISTIK DASAR =====
        $data['total_user'] = $userModel->countAll();
        $data['total_truck'] = $truckModel->countAll();
        $data['total_sopir'] = $sopirModel->countAll();
        $data['total_tps'] = $tpsModel->countAll();

        // ===== RINGKASAN TIMBANGAN =====
        $today = date('Y-m-d');
        $firstDayOfMonth = date('Y-m-01');
        $firstDayOfYear = date('Y-01-01');

        // Hari ini
        $data['berat_netto_hari_ini'] = $timbanganModel->getBeratNettoByDate($today);
        $data['jumlah_transaksi_hari_ini'] = $timbanganModel->getJumlahTransaksiByDate($today);

        // Bulan ini
        $data['berat_netto_bulan_ini'] = $timbanganModel->getBeratNettoByDateRange($firstDayOfMonth, $today);
        $data['total_pendapatan_bulan_ini'] = $timbanganModel->getTotalPendapatanByDateRange($firstDayOfMonth, $today);

        // Total semua
        $data['berat_netto_total'] = $timbanganModel->getTotalBeratNetto();
        $data['total_transaksi'] = $timbanganModel->countAll();

        // ===== DATA GRAFIK HARIAN (7 HARI TERAKHIR) =====
        $labelsHarian = [];
        $dataHarian = [];
        $totalNetto7Hari = 0;
        $totalTransaksi7Hari = 0;

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-$i days"));
            $labelsHarian[] = date('d M', strtotime($tanggal));
            $berat = $timbanganModel->getBeratNettoByDate($tanggal);
            $dataHarian[] = $berat;
            $totalNetto7Hari += $berat;
            $totalTransaksi7Hari += $timbanganModel->getJumlahTransaksiByDate($tanggal);
        }

        $data['labels_harian'] = $labelsHarian;
        $data['data_harian'] = $dataHarian;
        $data['total_netto_7_hari'] = $totalNetto7Hari;
        $data['total_transaksi_7_hari'] = $totalTransaksi7Hari;
        $data['rata_rata_harian'] = $totalTransaksi7Hari > 0 ? round($totalNetto7Hari / 7) : 0;
        $data['pendapatan_7_hari'] = $timbanganModel->getTotalPendapatan7Hari();

        // ===== DATA GRAFIK BULANAN (12 BULAN) =====
        $labelsBulanan = [];
        $dataBulanan = [];

        $bulanIndonesia = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        for ($i = 11; $i >= 0; $i--) {
            $bulan = date('m', strtotime("-$i months"));
            $tahun = date('Y', strtotime("-$i months"));
            $labelsBulanan[] = $bulanIndonesia[(int)$bulan] . ' ' . $tahun;
            $dataBulanan[] = $timbanganModel->getBeratNettoByMonth($bulan, $tahun);
        }

        $data['labels_bulanan'] = $labelsBulanan;
        $data['data_bulanan'] = $dataBulanan;

        // ===== DATA GRAFIK TAHUNAN =====
        $labelsTahunan = [];
        $dataTahunan = [];

        for ($i = 4; $i >= 0; $i--) {
            $tahun = date('Y', strtotime("-$i years"));
            $labelsTahunan[] = $tahun;
            $dataTahunan[] = $timbanganModel->getBeratNettoByYear($tahun);
        }

        $data['labels_tahunan'] = $labelsTahunan;
        $data['data_tahunan'] = $dataTahunan;

        // ===== TRANSAKSI TERBARU =====
        $data['transaksi_terbaru'] = $timbanganModel->getTransaksiTerbaru(5);

        return view('/dashboard', $data);
    }
}