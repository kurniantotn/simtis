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

    // ========== GET ALL SOPIR WITH TRUCK (dengan pencarian + pagination) ==========
    public function getAllWithTruck($keyword = null, $perPage = null, $offset = null)
    {
        $builder = $this->db->table('sopirs s')
            ->select('s.*, t.nomor_polisi, t.jenis, t.kapasitas')
            ->join('trucks t', 't.id = s.id_truck', 'left');

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('s.nama_sopir', $keyword)
                ->orLike('s.nomor_handphone', $keyword)
                ->orLike('t.nomor_polisi', $keyword)
                ->orLike('t.jenis', $keyword)
                ->groupEnd();
        }

        $builder->orderBy('s.id', 'DESC');

        if ($perPage !== null) {
            $builder->limit($perPage, $offset ?? 0);
        }

        return $builder->get()->getResultArray();
    }

    // ========== COUNT SOPIR WITH TRUCK (untuk pagination saat ada pencarian) ==========
    public function countAllWithTruck($keyword = null)
    {
        $builder = $this->db->table('sopirs s')
            ->join('trucks t', 't.id = s.id_truck', 'left');

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('s.nama_sopir', $keyword)
                ->orLike('s.nomor_handphone', $keyword)
                ->orLike('t.nomor_polisi', $keyword)
                ->orLike('t.jenis', $keyword)
                ->groupEnd();
        }

        return $builder->countAllResults();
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