<?php

namespace App\Models;

use CodeIgniter\Model;

class TruckModel extends Model
{
    protected $table = 'trucks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nomor_polisi', 'jenis', 'kapasitas', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    /**
     * Terapkan filter pencarian (nomor polisi / jenis truk) ke query builder model.
     * Dipanggil sebelum paginate()/findAll() agar total & data ikut terfilter.
     */
    public function scopeSearch($keyword = null)
    {
        if (!empty($keyword)) {
            $this->groupStart()
                ->like('nomor_polisi', $keyword)
                ->orLike('jenis', $keyword)
                ->groupEnd();
        }

        return $this;
    }
}