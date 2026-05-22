<?php

namespace App\Models;

use CodeIgniter\Model;

class TruckModel extends Model
{
    protected $table = 'trucks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nomor_polisi', 'jenis', 'kapasitas', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
}