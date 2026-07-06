<?php

namespace App\Models;

use CodeIgniter\Model;

class TpsModel extends Model
{
    protected $table = 'tps';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_tps', 'kecamatan', 'id_sopir', 'kode', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    /**
     * Get by ID with Relations (UNTUK EDIT)
     */
    public function getByIdWithSopir($id)
    {
        return $this->db->table('tps t')
            ->select('t.*, s.id as id_sopir, s.nama_sopir, s.nomor_handphone, s.id_truck as id_truck, tr.nomor_polisi, tr.jenis, k.nama_kecamatan')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = s.id_truck', 'left')
            ->join('kecamatans k', 'k.id = t.kecamatan', 'left')
            ->where('t.id', $id)
            ->get()
            ->getRowArray();
    }

    /**
     * Generate Kode Unik (UNTUK TAMBAH/EDIT)
     */
    public function generateKodeUnik()
    {
        // Generate 8 angka acak unik
        $angka = '';
        for ($i = 0; $i < 8; $i++) {
            $angka .= mt_rand(0, 9);
        }
        
        // Cek apakah kode sudah ada di database
        $cek = $this->where('kode', 'TPS-' . $angka)->first();
        if ($cek) {
            // Jika sudah ada, generate ulang
            return $this->generateKodeUnik();
        }
        
        return 'TPS-' . $angka;
    }

    // Get ALL with Sopir AND Truck
    public function getAllWithSopir()
    {
        return $this->db->table('tps t')
            ->select('t.*, s.id as id_sopir, s.nama_sopir, s.nomor_handphone, s.id_truck as id_truck, tr.nomor_polisi, tr.jenis, k.nama_kecamatan')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = s.id_truck', 'left')
            ->join('kecamatans k', 'k.id = t.kecamatan', 'left')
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

    // Search function
    public function search($q = '', $kecamatan = '')
    {
        $builder = $this->db->table('tps t')
            ->select('t.*, s.id as id_sopir, s.nama_sopir, s.nomor_handphone, s.id_truck as id_truck, tr.nomor_polisi, tr.jenis, k.nama_kecamatan')
            ->join('sopirs s', 's.id = t.id_sopir', 'left')
            ->join('trucks tr', 'tr.id = s.id_truck', 'left')
            ->join('kecamatans k', 'k.id = t.kecamatan', 'left');
        
        if ($q) {
            $builder->groupStart();
            $builder->like('t.nama_tps', $q);
            $builder->orLike('t.kode', $q);
            $builder->groupEnd();
        }
        
        if ($kecamatan) {
            $builder->where('t.kecamatan', $kecamatan);
        }
        
        return $builder->orderBy('t.nama_tps', 'ASC')
            ->get()
            ->getResultArray();
    }
}