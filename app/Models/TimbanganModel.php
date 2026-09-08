<?php

namespace App\Models;

use CodeIgniter\Model;

class TimbanganModel extends Model
{
    protected $table = 'timbangans';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'ticket', 'id_tps', 'id_truck', 'id_sopir',
        'tanggal_timbang1', 'jam_timbang1',
        'tanggal_timbang2', 'jam_timbang2',
        'berat1', 'berat2', 'berat_netto',
        'harga', 'total', 'relasi', 'keterangan',
        'created_at', 'updated_at'
    ];
    protected $useTimestamps = true;

    // Get all with join
    // Get all with join
    public function getAllWithRelations($keyword = null)
    {
        $builder = $this->db->table('timbangans t')
            ->select('t.*, tp.nama_tps, tp.kode as kode_tps, tp.kecamatan, 
                    s.nama_sopir, s.nomor_handphone,
                    tr.nomor_polisi, tr.jenis as jenis_truck')
            ->join('tps tp', 'tp.id = t.id_tps', 'left')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = t.id_truck', 'left');

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('t.ticket', $keyword)
                ->orLike('tp.nama_tps', $keyword)
                ->orLike('tp.kecamatan', $keyword)
                ->orLike('s.nama_sopir', $keyword)
                ->orLike('tr.nomor_polisi', $keyword)
                ->groupEnd();
        }

        return $builder->orderBy('t.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    // Get total berat netto - langsung nilai
    public function getTotalBeratNetto()
    {
        $result = $this->db->table('timbangans')
            ->selectSum('berat_netto')
            ->get()
            ->getRowArray();
        return $result['berat_netto'] ?? 0;
    }

    // Get total berat netto by date
    public function getBeratNettoByDate($tanggal)
    {
        $result = $this->db->table('timbangans')
            ->selectSum('berat_netto')
            ->where('DATE(created_at)', $tanggal)
            ->get()
            ->getRowArray();
        return $result['berat_netto'] ?? 0;
    }

    // Get total berat netto by date range
    public function getBeratNettoByDateRange($tglAwal, $tglAkhir)
    {
        $result = $this->db->table('timbangans')
            ->selectSum('berat_netto')
            ->where('DATE(created_at) >=', $tglAwal)
            ->where('DATE(created_at) <=', $tglAkhir)
            ->get()
            ->getRowArray();
        return $result['berat_netto'] ?? 0;
    }

    // Get total by date
    public function getTotalByDate($tanggal)
    {
        $result = $this->db->table('timbangans')
            ->selectSum('total')
            ->where('DATE(created_at)', $tanggal)
            ->get()
            ->getRowArray();
        return $result['total'] ?? 0;
    }

    // Get total by date range
    public function getTotalByDateRange($tglAwal, $tglAkhir)
    {
        $result = $this->db->table('timbangans')
            ->selectSum('total')
            ->where('DATE(created_at) >=', $tglAwal)
            ->where('DATE(created_at) <=', $tglAkhir)
            ->get()
            ->getRowArray();
        return $result['total'] ?? 0;
    }

    // Get total pendapatan by date range
    public function getTotalPendapatanByDateRange($tglAwal, $tglAkhir)
    {
        $result = $this->db->table('timbangans')
            ->selectSum('total')
            ->where('DATE(created_at) >=', $tglAwal)
            ->where('DATE(created_at) <=', $tglAkhir)
            ->get()
            ->getRowArray();
        return $result['total'] ?? 0;
    }

    // Get jumlah transaksi by date
    public function getJumlahTransaksiByDate($tanggal)
    {
        $result = $this->db->table('timbangans')
            ->selectCount('id')
            ->where('DATE(created_at)', $tanggal)
            ->get()
            ->getRowArray();
        return $result['id'] ?? 0;
    }

    // Get jumlah transaksi by date range
    public function getJumlahTransaksiByDateRange($tglAwal, $tglAkhir)
    {
        $result = $this->db->table('timbangans')
            ->selectCount('id')
            ->where('DATE(created_at) >=', $tglAwal)
            ->where('DATE(created_at) <=', $tglAkhir)
            ->get()
            ->getRowArray();
        return $result['id'] ?? 0;
    }

    // Get all by date
    public function getByDate($tanggal)
    {
        return $this->db->table('timbangans t')
            ->select('t.*, tp.nama_tps, tp.kode as kode_tps, tp.kecamatan, 
                     s.nama_sopir, tr.nomor_polisi')
            ->join('tps tp', 'tp.id = t.id_tps', 'left')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = t.id_truck', 'left')
            ->where('DATE(t.created_at)', $tanggal)
            ->orderBy('t.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    // Get by date range
    public function getByDateRange($tglAwal, $tglAkhir)
    {
        return $this->db->table('timbangans t')
            ->select('t.*, tp.nama_tps, tp.kode as kode_tps, tp.kecamatan, 
                     s.nama_sopir, tr.nomor_polisi')
            ->join('tps tp', 'tp.id = t.id_tps', 'left')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = t.id_truck', 'left')
            ->where('DATE(t.created_at) >=', $tglAwal)
            ->where('DATE(t.created_at) <=', $tglAkhir)
            ->orderBy('t.id', 'DESC')
            ->get()
            ->getResultArray();
    }

        // Get total pendapatan 7 hari terakhir
    public function getTotalPendapatan7Hari()
    {
        $tglAwal = date('Y-m-d', strtotime('-6 days'));
        $tglAkhir = date('Y-m-d');
        
        $result = $this->db->table('timbangans')
            ->selectSum('total')
            ->where('DATE(created_at) >=', $tglAwal)
            ->where('DATE(created_at) <=', $tglAkhir)
            ->get()
            ->getRowArray();
        
        return $result['total'] ?? 0;
    }

    // Get total berat netto 7 hari terakhir
    public function getTotalBeratNetto7Hari()
    {
        $tglAwal = date('Y-m-d', strtotime('-6 days'));
        $tglAkhir = date('Y-m-d');
        
        $result = $this->db->table('timbangans')
            ->selectSum('berat_netto')
            ->where('DATE(created_at) >=', $tglAwal)
            ->where('DATE(created_at) <=', $tglAkhir)
            ->get()
            ->getRowArray();
        
        return $result['berat_netto'] ?? 0;
    }

    // Get jumlah transaksi 7 hari terakhir
    public function getJumlahTransaksi7Hari()
    {
        $tglAwal = date('Y-m-d', strtotime('-6 days'));
        $tglAkhir = date('Y-m-d');
        
        $result = $this->db->table('timbangans')
            ->selectCount('id')
            ->where('DATE(created_at) >=', $tglAwal)
            ->where('DATE(created_at) <=', $tglAkhir)
            ->get()
            ->getRowArray();
        
        return $result['id'] ?? 0;
    }

        // Get total berat netto by month
    public function getBeratNettoByMonth($bulan, $tahun)
    {
        $result = $this->db->table('timbangans')
            ->selectSum('berat_netto')
            ->where('MONTH(created_at)', $bulan)
            ->where('YEAR(created_at)', $tahun)
            ->get()
            ->getRowArray();
        
        return $result['berat_netto'] ?? 0;
    }

    // Get total by month
    public function getTotalByMonth($bulan, $tahun)
    {
        $result = $this->db->table('timbangans')
            ->selectSum('total')
            ->where('MONTH(created_at)', $bulan)
            ->where('YEAR(created_at)', $tahun)
            ->get()
            ->getRowArray();
        
        return $result['total'] ?? 0;
    }

    // Get jumlah transaksi by month
    public function getJumlahTransaksiByMonth($bulan, $tahun)
    {
        $result = $this->db->table('timbangans')
            ->selectCount('id')
            ->where('MONTH(created_at)', $bulan)
            ->where('YEAR(created_at)', $tahun)
            ->get()
            ->getRowArray();
        
        return $result['id'] ?? 0;
    }

        // Get total berat netto by year
    public function getBeratNettoByYear($tahun)
    {
        $result = $this->db->table('timbangans')
            ->selectSum('berat_netto')
            ->where('YEAR(created_at)', $tahun)
            ->get()
            ->getRowArray();
        
        return $result['berat_netto'] ?? 0;
    }

    // Get total by year
    public function getTotalByYear($tahun)
    {
        $result = $this->db->table('timbangans')
            ->selectSum('total')
            ->where('YEAR(created_at)', $tahun)
            ->get()
            ->getRowArray();
        
        return $result['total'] ?? 0;
    }

    // Get jumlah transaksi by year
    public function getJumlahTransaksiByYear($tahun)
    {
        $result = $this->db->table('timbangans')
            ->selectCount('id')
            ->where('YEAR(created_at)', $tahun)
            ->get()
            ->getRowArray();
        
        return $result['id'] ?? 0;
    }

    // Get all with join by year
    public function getAllByYear($tahun)
    {
        return $this->db->table('timbangans t')
            ->select('t.*, tp.nama_tps, tp.kode as kode_tps, tp.kecamatan, 
                     s.nama_sopir, tr.nomor_polisi')
            ->join('tps tp', 'tp.id = t.id_tps', 'left')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = t.id_truck', 'left')
            ->where('YEAR(t.created_at)', $tahun)
            ->orderBy('t.id', 'DESC')
            ->get()
            ->getResultArray();
    }

        // Get transaksi terbaru (limit)
    public function getTransaksiTerbaru($limit = 10)
    {
        return $this->db->table('timbangans t')
            ->select('t.*, tp.nama_tps, tp.kode as kode_tps, tp.kecamatan, 
                     s.nama_sopir, tr.nomor_polisi')
            ->join('tps tp', 'tp.id = t.id_tps', 'left')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = t.id_truck', 'left')
            ->orderBy('t.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    // Get transaksi terbaru by TPS
    public function getTransaksiTerbaruByTps($id_tps, $limit = 10)
    {
        return $this->db->table('timbangans t')
            ->select('t.*, tp.nama_tps, tp.kode as kode_tps, tp.kecamatan, 
                     s.nama_sopir, tr.nomor_polisi')
            ->join('tps tp', 'tp.id = t.id_tps', 'left')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = t.id_truck', 'left')
            ->where('t.id_tps', $id_tps)
            ->orderBy('t.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    // di TimbanganModel.php
    public function getByIdWithRelations($id)
    {
        return $this->select('timbangans.*, tps.nama_tps, tps.kode, trucks.nomor_polisi, sopirs.nama_sopir')
            ->join('tps', 'tps.id = timbangans.id_tps', 'left')
            ->join('trucks', 'trucks.id = timbangans.id_truck', 'left')
            ->join('sopirs', 'sopirs.id = timbangans.id_sopir', 'left')
            ->where('timbangans.id', $id)
            ->first();
    }

    // Ambil data untuk laporan (urut kronologis, dengan relasi TPS/Sopir/Truck)
    public function getForLaporan($tglAwal, $tglAkhir)
    {
        return $this->db->table('timbangans t')
            ->select('t.*, tp.nama_tps, tp.kode as kode_tps, tp.kecamatan, 
                    s.nama_sopir, tr.nomor_polisi, tr.jenis as jenis_truck')
            ->join('tps tp', 'tp.id = t.id_tps', 'left')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = t.id_truck', 'left')
            ->where('t.tanggal_timbang1 >=', $tglAwal)
            ->where('t.tanggal_timbang1 <=', $tglAkhir)
            ->orderBy('t.tanggal_timbang1', 'ASC')
            ->orderBy('t.jam_timbang1', 'ASC')
            ->orderBy('t.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    // Laporan volume sampah - dikelompokkan per periode (harian/bulanan/tahunan), opsional filter per TPS
    public function getVolumeReport($periode, $tglAwal, $tglAkhir, $id_tps = null)
    {
        switch ($periode) {
            case 'harian':
                $periodeExpr = 'DATE(t.tanggal_timbang1)';
                $labelExpr   = "DATE_FORMAT(t.tanggal_timbang1, '%d-%m-%Y')";
                break;
            case 'tahunan':
                $periodeExpr = 'YEAR(t.tanggal_timbang1)';
                $labelExpr   = 'YEAR(t.tanggal_timbang1)';
                break;
            case 'bulanan':
            default:
                $periodeExpr = "DATE_FORMAT(t.tanggal_timbang1, '%Y-%m')";
                $labelExpr   = "DATE_FORMAT(t.tanggal_timbang1, '%m-%Y')";
                break;
        }

        $builder = $this->db->table('timbangans t')
            ->select("
                {$periodeExpr} as periode_key,
                {$labelExpr} as periode_label,
                t.id_tps,
                tp.nama_tps,
                tp.kecamatan,
                COUNT(t.id) as jumlah_transaksi,
                SUM(t.berat_netto) as volume
            ", false)
            ->join('tps tp', 'tp.id = t.id_tps', 'left')
            ->where('t.tanggal_timbang1 >=', $tglAwal)
            ->where('t.tanggal_timbang1 <=', $tglAkhir);

        if (!empty($id_tps)) {
            $builder->where('t.id_tps', $id_tps);
        }

        $builder->groupBy($periodeExpr, false)
            ->groupBy('t.id_tps')
            ->orderBy('periode_key', 'ASC')
            ->orderBy('tp.nama_tps', 'ASC');

        return $builder->get()->getResultArray();
    }

    // Laporan pendapatan - dikelompokkan per periode (harian/bulanan/tahunan), opsional filter per TPS
    public function getPendapatanReport($periode, $tglAwal, $tglAkhir, $id_tps = null)
    {
        switch ($periode) {
            case 'harian':
                $periodeExpr = 'DATE(t.tanggal_timbang1)';
                $labelExpr   = "DATE_FORMAT(t.tanggal_timbang1, '%d-%m-%Y')";
                break;
            case 'tahunan':
                $periodeExpr = 'YEAR(t.tanggal_timbang1)';
                $labelExpr   = 'YEAR(t.tanggal_timbang1)';
                break;
            case 'bulanan':
            default:
                $periodeExpr = "DATE_FORMAT(t.tanggal_timbang1, '%Y-%m')";
                $labelExpr   = "DATE_FORMAT(t.tanggal_timbang1, '%m-%Y')";
                break;
        }

        $builder = $this->db->table('timbangans t')
            ->select("
                {$periodeExpr} as periode_key,
                {$labelExpr} as periode_label,
                t.id_tps,
                tp.nama_tps,
                tp.kecamatan,
                COUNT(t.id) as jumlah_transaksi,
                SUM(t.berat_netto) as volume,
                SUM(t.total) as pendapatan
            ", false)
            ->join('tps tp', 'tp.id = t.id_tps', 'left')
            ->where('t.tanggal_timbang1 >=', $tglAwal)
            ->where('t.tanggal_timbang1 <=', $tglAkhir);

        if (!empty($id_tps)) {
            $builder->where('t.id_tps', $id_tps);
        }

        $builder->groupBy($periodeExpr, false)
            ->groupBy('t.id_tps')
            ->orderBy('periode_key', 'ASC')
            ->orderBy('tp.nama_tps', 'ASC');

        return $builder->get()->getResultArray();
    }

    // Laporan transaksi - detail per transaksi, filter opsional: truck, sopir, relasi, rentang tanggal
    public function getTransaksiReport($id_truck = null, $id_sopir = null, $relasi = null, $tglAwal = null, $tglAkhir = null)
    {
        $builder = $this->db->table('timbangans t')
            ->select('t.*, tp.nama_tps, tp.kecamatan, s.nama_sopir, s.nomor_handphone, tr.nomor_polisi, tr.jenis as jenis_truck')
            ->join('tps tp', 'tp.id = t.id_tps', 'left')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = t.id_truck', 'left');

        if (!empty($id_truck)) {
            $builder->where('t.id_truck', $id_truck);
        }
        if (!empty($id_sopir)) {
            $builder->where('t.id_sopir', $id_sopir);
        }
        if (!empty($relasi)) {
            $builder->where('t.relasi', $relasi);
        }
        if (!empty($tglAwal)) {
            $builder->where('t.tanggal_timbang1 >=', $tglAwal);
        }
        if (!empty($tglAkhir)) {
            $builder->where('t.tanggal_timbang1 <=', $tglAkhir);
        }

        $builder->orderBy('t.tanggal_timbang1', 'ASC')->orderBy('t.jam_timbang1', 'ASC');

        return $builder->get()->getResultArray();
    }

    // Daftar relasi unik (untuk dropdown filter)
    public function getDistinctRelasi()
    {
        return $this->db->table('timbangans')
            ->select('relasi')
            ->where('relasi IS NOT NULL')
            ->where('relasi !=', '')
            ->groupBy('relasi')
            ->orderBy('relasi', 'ASC')
            ->get()
            ->getResultArray();
    }
}