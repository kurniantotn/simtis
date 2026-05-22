<?php

namespace App\Models;

use CodeIgniter\Model;

class TpsModel extends Model
{
    protected $table = 'tps';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_tps', 'kecamatan', 'id_sopir', 'kode', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    // Get ALL with Sopir AND Truck
    public function getAllWithSopir()
    {
        return $this->db->table('tps t')
            ->select('t.*, s.id as id_sopir, s.nama_sopir, s.nomor_handphone, s.id_truck as id_truck, tr.nomor_polisi, tr.jenis')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = s.id_truck', 'left')
            ->orderBy('t.nama_tps', 'ASC')
            ->get()
            ->getResultArray();
    }

    // Get by Kode with Relations
    public function getByKode($kode)
    {
        return $this->db->table('tps t')
            ->select('t.*, s.id as id_sopir, s.nama_sopir, s.nomor_handphone, s.id_truck as id_truck, tr.nomor_polisi, tr.jenis')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = s.id_truck', 'left')
            ->where('t.kode', $kode)
            ->get()
            ->getRowArray();
    }

    // Get all TPS
    public function getAllTps()
    {
        return $this->orderBy('nama_tps', 'ASC')->findAll();
    }

    // Get total count
    public function getTotalCount()
    {
        return $this->countAll();
    }
}