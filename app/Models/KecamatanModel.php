<?php

namespace App\Models;

use CodeIgniter\Model;

class KecamatanModel extends Model
{
    protected $table = 'kecamatans';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_kecamatan', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    // Ambil semua kecamatan untuk dropdown
    public function getAllForDropdown()
    {
        return $this->orderBy('nama_kecamatan', 'ASC')->findAll();
    }
}