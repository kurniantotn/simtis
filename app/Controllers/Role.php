<?php

namespace App\Controllers;

use App\Models\RoleModel;

class Role extends BaseController
{
    public function __construct()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
    }

    public function index()
    {
        $roleModel = new RoleModel();
        $data['roles'] = $roleModel->orderBy('id', 'ASC')->findAll();
        $data['active'] = 'role';
        $data['title'] = 'Pengaturan Role - SIMTIS';
        return view('role/index', $data);
    }

    public function tambah()
    {
        $data['active'] = 'role';
        $data['title'] = 'Tambah Role - SIMTIS';
        return view('role/tambah', $data);
    }

    public function proses()
    {
        $nama = $this->request->getPost('nama');
        $keterangan = $this->request->getPost('keterangan');

        // Validasi dengan format yang benar
        $validate = $this->validate([
            'nama' => 'required|min_length[3]|max_length[50]|regex_match[/^[a-z0-9_]+$/]',
            'keterangan' => 'permit_empty|max_length[100]'
        ]);

        if (!$validate) {
            return redirect()->to('/role/tambah')->withInput()->with('validation', $this->validator);
        }

        // Cek apakah nama role sudah ada
        $roleModel = new RoleModel();
        $cekRole = $roleModel->where('nama', $nama)->first();

        if ($cekRole) {
            return redirect()->to('/role/tambah')->withInput()->with('error', 'Nama role sudah ada!');
        }

        // Simpan ke database
        $roleModel->save([
            'nama' => $nama,
            'keterangan' => $keterangan,
        ]);

        return redirect()->to('/role')->with('success', 'Role berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $roleModel = new RoleModel();
        $data['role'] = $roleModel->find($id);
        $data['active'] = 'role';
        $data['title'] = 'Edit Role - SIMTIS';

        if (!$data['role']) {
            return redirect()->to('/role')->with('error', 'Role tidak ditemukan!');
        }

        return view('role/edit', $data);
    }

    public function prosesEdit($id)
    {
        $nama = $this->request->getPost('nama');
        $keterangan = $this->request->getPost('keterangan');

        // Validasi
        $validate = $this->validate([
            'nama' => 'required|min_length[3]|max_length[50]|regex_match[/^[a-z0-9_]+$/]',
            'keterangan' => 'permit_empty|max_length[100]'
        ]);

        if (!$validate) {
            return redirect()->to('/role/edit/' . $id)->withInput()->with('validation', $this->validator);
        }

        // Cek apakah nama role sudah ada (kecuali id saat ini)
        $roleModel = new RoleModel();
        $cekRole = $roleModel->where('nama', $nama)->where('id !=', $id)->first();

        if ($cekRole) {
            return redirect()->to('/role/edit/' . $id)->withInput()->with('error', 'Nama role sudah ada!');
        }

        // Update ke database
        $roleModel->update($id, [
            'nama' => $nama,
            'keterangan' => $keterangan,
        ]);

        return redirect()->to('/role')->with('success', 'Role berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $roleModel = new RoleModel();
        
        $role = $roleModel->find($id);

        if (!$role) {
            return redirect()->to('/role')->with('error', 'Role tidak ditemukan!');
        }

        // Cek agar role tidak dihapus jika masih ada user
        $userModel = new \App\Models\UserModel();
        $userCount = $userModel->where('role', $role['nama'])->countAllResults();

        if ($userCount > 0) {
            return redirect()->to('/role')->with('error', 'Tidak dapat menghapus role yang masih digunakan oleh user!');
        }

        $roleModel->delete($id);

        return redirect()->to('/role')->with('success', 'Role berhasil dihapus!');
    }
}