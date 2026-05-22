<?php

namespace App\Controllers;

use App\Models\SopirModel;
use App\Models\TruckModel;
use Config\Services;

class Sopir extends BaseController
{
    public function __construct()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $sopirModel = new SopirModel();
        
        $perPage = 10;
        $page = (int) ($this->request->getVar('page') ?? 1);
        $offset = ($page - 1) * $perPage;
        
        // Total data
        $total = $sopirModel->countAll();
        
        // Query dengan JOIN
        $sopirs = $db->table('sopirs s')
            ->select('s.*, t.nomor_polisi, t.jenis, t.kapasitas')
            ->join('trucks t', 't.id = s.id_truck', 'left')
            ->orderBy('s.id', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();
        
        $data['sopirs'] = $sopirs;
        $data['pager'] = Services::pager();
        $data['total'] = $total;
        $data['perPage'] = $perPage;
        $data['page'] = $page;

        return view('sopir/index', $data);
    }

    public function tambah()
    {
        $truckModel = new TruckModel();
        $data['trucks'] = $truckModel->findAll();

        return view('sopir/tambah', $data);
    }

    public function proses()
    {
        $nama_sopir = $this->request->getPost('nama_sopir');
        $nomor_handphone = $this->request->getPost('nomor_handphone');
        $id_truck = $this->request->getPost('id_truck');

        $validate = $this->validate([
            'nama_sopir' => 'required|min_length[3]',
            'nomor_handphone' => 'required|min_length[10]|max_length[20]',
            'id_truck' => 'required|numeric'
        ]);

        if (!$validate) {
            return redirect()->to('/sopir/tambah')->withInput()->with('validation', $this->validator);
        }

        $sopirModel = new SopirModel();
        
        $cek = $sopirModel->where('id_truck', $id_truck)->first();
        if ($cek) {
            return redirect()->to('/sopir/tambah')->withInput()->with('error', 'Truck tersebut sudah punya sopir!');
        }

        $sopirModel->save([
            'nama_sopir' => $nama_sopir,
            'nomor_handphone' => $nomor_handphone,
            'id_truck' => $id_truck,
        ]);

        return redirect()->to('/sopir')->with('success', 'Data sopir berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $sopirModel = new SopirModel();
        $truckModel = new TruckModel();

        $data['sopir'] = $sopirModel->getByIdWithTruck($id);
        $data['trucks'] = $truckModel->findAll();

        if (!$data['sopir']) {
            return redirect()->to('/sopir')->with('error', 'Data sopir tidak ditemukan!');
        }

        return view('sopir/edit', $data);
    }

    public function prosesEdit($id)
    {
        $nama_sopir = $this->request->getPost('nama_sopir');
        $nomor_handphone = $this->request->getPost('nomor_handphone');
        $id_truck = $this->request->getPost('id_truck');

        $validate = $this->validate([
            'nama_sopir' => 'required|min_length[3]',
            'nomor_handphone' => 'required|min_length[10]|max_length[20]',
            'id_truck' => 'required|numeric'
        ]);

        if (!$validate) {
            return redirect()->to('/sopir/edit/' . $id)->withInput()->with('validation', $this->validator);
        }

        $sopirModel = new SopirModel();
        
        $cek = $sopirModel->where('id_truck', $id_truck)->where('id !=', $id)->first();
        if ($cek) {
            return redirect()->to('/sopir/edit/' . $id)->withInput()->with('error', 'Truck tersebut sudah punya sopir!');
        }

        $sopirModel->update($id, [
            'nama_sopir' => $nama_sopir,
            'nomor_handphone' => $nomor_handphone,
            'id_truck' => $id_truck,
        ]);

        return redirect()->to('/sopir')->with('success', 'Data sopir berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $sopirModel = new SopirModel();
        
        $cekSopir = $sopirModel->find($id);
        
        if (!$cekSopir) {
            return redirect()->to('/sopir')->with('error', 'Data sopir tidak ditemukan!');
        }

        $sopirModel->delete($id);

        return redirect()->to('/sopir')->with('success', 'Data sopir berhasil dihapus!');
    }
}