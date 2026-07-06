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
        $data['active'] = 'sopir'; // Untuk menu active
        $data['title'] = 'Data Sopir - SIMTIS';

        return view('sopir/index', $data);
    }

    public function tambah()
    {
        $truckModel = new TruckModel();
        $data['trucks'] = $truckModel->findAll();
        $data['active'] = 'sopir'; // Untuk menu active
        $data['title'] = 'Tambah Sopir - SIMTIS';

        return view('sopir/tambah', $data);
    }

    public function proses()
    {
        $nama_sopir = $this->request->getPost('nama_sopir');
        $nomor_handphone = $this->request->getPost('nomor_handphone');
        $id_truck = $this->request->getPost('id_truck');

        // Validasi dengan aturan yang jelas
        $valid = $this->validate([
            'nama_sopir' => [
                'label' => 'Nama Sopir',
                'rules' => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required' => '{field} harus diisi!',
                    'min_length' => '{field} minimal 3 karakter!',
                    'max_length' => '{field} maksimal 100 karakter!',
                ]
            ],
            'nomor_handphone' => [
                'label' => 'Nomor Handphone',
                'rules' => 'required|min_length[10]|max_length[20]|numeric',
                'errors' => [
                    'required' => '{field} harus diisi!',
                    'min_length' => '{field} minimal 10 digit!',
                    'max_length' => '{field} maksimal 20 digit!',
                    'numeric' => '{field} harus berupa angka!',
                ]
            ],
        ]);

        if (!$valid) {
            // Kirim errors ke session flashdata
            session()->setFlashdata('errors', $this->validator->getErrors());
            return redirect()->to('/sopir/tambah')->withInput();
        }

        $sopirModel = new SopirModel();
        
        // Cek truck sudah punya sopir (hanya jika id_truck tidak kosong)
        if (!empty($id_truck)) {
            $cek = $sopirModel->where('id_truck', $id_truck)->first();
            if ($cek) {
                session()->setFlashdata('error', 'Truck tersebut sudah punya sopir!');
                return redirect()->to('/sopir/tambah')->withInput();
            }
        }

        $data = [
            'nama_sopir' => $nama_sopir,
            'nomor_handphone' => $nomor_handphone,
            'id_truck' => !empty($id_truck) ? $id_truck : null,
        ];

        $sopirModel->save($data);

        return redirect()->to('/sopir')->with('success', 'Data sopir berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $sopirModel = new SopirModel();
        $truckModel = new TruckModel();

        $data['sopir'] = $sopirModel->getByIdWithTruck($id);
        $data['trucks'] = $truckModel->findAll();
        $data['active'] = 'sopir'; // Untuk menu active
        $data['title'] = 'Edit Sopir - SIMTIS';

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

        $sopirModel = new SopirModel();

        // Validasi dengan aturan yang jelas
        $valid = $this->validate([
            'nama_sopir' => [
                'label' => 'Nama Sopir',
                'rules' => "required|min_length[3]|max_length[100]|is_unique[sopirs.nama_sopir,id,{$id}]",
                'errors' => [
                    'required' => '{field} harus diisi!',
                    'min_length' => '{field} minimal 3 karakter!',
                    'max_length' => '{field} maksimal 100 karakter!',
                    'is_unique' => '{field} sudah terdaftar!',
                ]
            ],
            'nomor_handphone' => [
                'label' => 'Nomor Handphone',
                'rules' => 'required|min_length[10]|max_length[20]|numeric',
                'errors' => [
                    'required' => '{field} harus diisi!',
                    'min_length' => '{field} minimal 10 digit!',
                    'max_length' => '{field} maksimal 20 digit!',
                    'numeric' => '{field} harus berupa angka!',
                ]
            ],
        ]);

        if (!$valid) {
            session()->setFlashdata('errors', $this->validator->getErrors());
            return redirect()->to('/sopir/edit/' . $id)->withInput();
        }

        // Cek truck sudah punya sopir (kecuali sopir sendiri)
        if (!empty($id_truck)) {
            $cek = $sopirModel->where('id_truck', $id_truck)->where('id !=', $id)->first();
            if ($cek) {
                session()->setFlashdata('error', 'Truck tersebut sudah punya sopir!');
                return redirect()->to('/sopir/edit/' . $id)->withInput();
            }
        }

        $data = [
            'nama_sopir' => $nama_sopir,
            'nomor_handphone' => $nomor_handphone,
            'id_truck' => !empty($id_truck) ? $id_truck : null,
        ];

        $sopirModel->update($id, $data);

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