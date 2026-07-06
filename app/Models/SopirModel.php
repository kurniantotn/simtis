<?php

namespace App\Models;

use CodeIgniter\Model;

class SopirModel extends Model
{
    protected $table = 'sopirs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_sopir', 'nomor_handphone', 'id_truck', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    /**
     * GET SOPIR BY ID WITH TRUCK (UNTUK EDIT)
     */
    public function getByIdWithTruck($id)
    {
        return $this->db->table('sopirs s')
            ->select('s.*, t.nomor_polisi, t.jenis, t.kapasitas')
            ->join('trucks t', 't.id = s.id_truck', 'left')
            ->where('s.id', $id)
            ->get()
            ->getRowArray();
    }

    // ========== GET ALL SOPIR WITH TRUCK ==========
    public function getAllWithTruck()
    {
        return $this->db->table('sopirs s')
            ->select('s.*, t.nomor_polisi, t.jenis, t.kapasitas')
            ->join('trucks t', 't.id = s.id_truck', 'left')
            ->orderBy('s.nama_sopir', 'ASC')
            ->get()
            ->getResultArray();
    }

    // ========== GET SOPIR BY ID ==========
    public function getById($id)
    {
        return $this->find($id);
    }

    // ========== GET ALL ==========
    public function getAll()
    {
        return $this->orderBy('nama_sopir', 'ASC')->findAll();
    }
}