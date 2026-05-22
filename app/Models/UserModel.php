<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // protected $table = 'users';
    // protected $primaryKey = 'id';
    // protected $allowedFields = ['nama', 'email', 'password', 'role', 'created_at', 'updated_at'];
    // protected $useTimestamps = true;

    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'email', 'password', 'role', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    /**
     * Ambil semua user beserta data role-nya
     */
    public function getAllWithRole()
    {
        return $this->db->table('users u')
            ->select('u.*, r.keterangan as role_keterangan')
            ->join('roles r', 'r.nama = u.role', 'left')
            ->orderBy('u.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Ambil user berdasarkan ID beserta data role-nya
     */
    public function getByIdWithRole($id)
    {
        return $this->db->table('users u')
            ->select('u.*, r.keterangan as role_keterangan')
            ->join('roles r', 'r.nama = u.role', 'left')
            ->where('u.id', $id)
            ->get()
            ->getRowArray();
    }

    /**
     * Ambil user berdasarkan email beserta data role-nya
     */
    public function getByEmailWithRole($email)
    {
        return $this->db->table('users u')
            ->select('u.*, r.keterangan as role_keterangan')
            ->join('roles r', 'r.nama = u.role', 'left')
            ->where('u.email', $email)
            ->get()
            ->getRowArray();
    }

    /**
     * Hitung jumlah user berdasarkan role
     */
    public function countByRole($role)
    {
        return $this->where('role', $role)->countAllResults();
    }

    /**
     * Ambil statistik user per role
     */
    public function getStatistikPerRole()
    {
        return $this->db->table('users')
            ->select('role, COUNT(*) as jumlah')
            ->groupBy('role')
            ->get()
            ->getResultArray();
    }
}