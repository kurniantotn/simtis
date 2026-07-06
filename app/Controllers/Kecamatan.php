<?php

namespace App\Controllers;

use App\Models\KecamatanModel;

class Kecamatan extends BaseController
{
    public function __construct()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
    }

    public function index()
    {
        $kecamatanModel = new KecamatanModel();
        
        // Konfigurasi pagination
        $perPage = 10;
        
        // Ambil data dengan pagination
        $data['kecamatans'] = $kecamatanModel->paginate($perPage);
        $data['pager'] = $kecamatanModel->pager;
        $data['active'] = 'kecamatan';
        $data['title'] = 'Data Kecamatan - SIMTIS';
        
        return view('kecamatan/index', $data);
    }

    public function tambah()
    {
        $data['active'] = 'kecamatan';
        $data['title'] = 'Tambah Kecamatan - SIMTIS';
        return view('kecamatan/tambah', $data);
    }

    public function proses()
    {
        $nama_kecamatan = $this->request->getPost('nama_kecamatan');

        $validate = $this->validate([
            'nama_kecamatan' => 'required|min_length[3]|max_length[100]'
        ]);

        if (!$validate) {
            return redirect()->to('/kecamatan/tambah')->withInput()->with('validation', $this->validator);
        }

        $kecamatanModel = new KecamatanModel();
        $cek = $kecamatanModel->where('nama_kecamatan', $nama_kecamatan)->first();
        
        if ($cek) {
            return redirect()->to('/kecamatan/tambah')->withInput()->with('error', 'Nama kecamatan sudah ada!');
        }

        $kecamatanModel->save([
            'nama_kecamatan' => $nama_kecamatan,
        ]);

        return redirect()->to('/kecamatan')->with('success', 'Data kecamatan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kecamatanModel = new KecamatanModel();
        $data['kecamatan'] = $kecamatanModel->find($id);
        $data['active'] = 'kecamatan';
        $data['title'] = 'Edit Kecamatan - SIMTIS';

        if (!$data['kecamatan']) {
            return redirect()->to('/kecamatan')->with('error', 'Data kecamatan tidak ditemukan!');
        }

        return view('kecamatan/edit', $data);
    }

    public function prosesEdit($id)
    {
        $nama_kecamatan = $this->request->getPost('nama_kecamatan');

        $validate = $this->validate([
            'nama_kecamatan' => 'required|min_length[3]|max_length[100]'
        ]);

        if (!$validate) {
            return redirect()->to('/kecamatan/edit/' . $id)->withInput()->with('validation', $this->validator);
        }

        $kecamatanModel = new KecamatanModel();
        
        $cek = $kecamatanModel->where('nama_kecamatan', $nama_kecamatan)->where('id !=', $id)->first();
        
        if ($cek) {
            return redirect()->to('/kecamatan/edit/' . $id)->withInput()->with('error', 'Nama kecamatan sudah ada!');
        }

        $kecamatanModel->update($id, [
            'nama_kecamatan' => $nama_kecamatan,
        ]);

        return redirect()->to('/kecamatan')->with('success', 'Data kecamatan berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $kecamatanModel = new KecamatanModel();
        
        $cekKecamatan = $kecamatanModel->find($id);
        
        if (!$cekKecamatan) {
            return redirect()->to('/kecamatan')->with('error', 'Data kecamatan tidak ditemukan!');
        }

        $kecamatanModel->delete($id);

        return redirect()->to('/kecamatan')->with('success', 'Data kecamatan berhasil dihapus!');
    }
}