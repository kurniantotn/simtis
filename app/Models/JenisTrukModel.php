<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisTrukModel extends Model
{
    protected $table            = 'jenis_truk';
    protected $primaryKey       = 'id_jenis_truk';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_jenis_truk'];

    // Timestamps otomatis
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validasi
    protected $validationRules = [
        'nama_jenis_truk' => 'required|min_length[2]|max_length[100]',
    ];
    protected $validationMessages = [
        'nama_jenis_truk' => [
            'required'   => 'Nama jenis truk wajib diisi',
            'min_length' => 'Nama jenis truk minimal 2 karakter',
            'max_length' => 'Nama jenis truk maksimal 100 karakter',
        ],
    ];
    protected $skipValidation = false;
}
