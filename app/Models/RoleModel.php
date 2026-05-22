<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'keterangan', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
}