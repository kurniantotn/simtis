<?php

namespace App\Controllers;

use App\Models\TpsModel;
use App\Models\SopirModel;
use App\Models\KecamatanModel;
use Config\Services;

class Tps extends BaseController
{
    public function __construct()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
    }

    public function index()
    {
        $model = new TpsModel();
        $kecamatanModel = new KecamatanModel();
        
        // Params pencarian
        $q = $this->request->getVar('q') ?? '';
        $kecamatan_filter = $this->request->getVar('kecamatan') ?? '';

        // Pagination
        $perPage = 10;
        $page = (int) ($this->request->getVar('page') ?? 1);
        $offset = ($page - 1) * $perPage;
        
        // Get data dengan filter
        if ($q || $kecamatan_filter) {
            $allData = $model->search($q, $kecamatan_filter);
        } else {
            $allData = $model->getAllWithSopir();
        }
        
        $total = count($allData);
        $pageCount = ceil($total / $perPage);
        $data = array_slice($allData, $offset, $perPage);
        
        $data['tps'] = $data;
        $data['kecamatan'] = $kecamatanModel->findAll();
        $data['q'] = $q;
        $data['kecamatan_filter'] = $kecamatan_filter;
        $data['total'] = $total;
        $data['perPage'] = $perPage;
        $data['page'] = $page;
        $data['pageCount'] = $pageCount;
        $data['active'] = 'tps'; // Untuk menu active
        $data['title'] = 'Data TPS - SIMTIS';

        return view('tps/index', $data);
    }

    public function tambah()
    {
        $sopirModel = new SopirModel();
        $kecamatanModel = new KecamatanModel();
        $tpsModel = new TpsModel();
        
        // Generate kode unik
        $kode_baru = $tpsModel->generateKodeUnik();
        
        $data['sopirs'] = $sopirModel->getAllWithTruck();
        $data['kecamatans'] = $kecamatanModel->findAll();
        $data['kode_baru'] = $kode_baru;
        $data['active'] = 'tps'; // Untuk menu active
        $data['title'] = 'Tambah TPS - SIMTIS';

        return view('tps/tambah', $data);
    }

    public function proses()
    {
        $nama_tps = $this->request->getPost('nama_tps');
        $kecamatan = $this->request->getPost('kecamatan');
        $id_sopir = $this->request->getPost('id_sopir');
        $kode = $this->request->getPost('kode');

        $tpsModel = new TpsModel();

        // Validasi nama TPS
        $validate = $this->validate([
            'nama_tps' => 'required|min_length[3]',
            'kecamatan' => 'required|min_length[3]',
        ]);

        if (!$validate) {
            return redirect()->to('/tps/tambah')->withInput()->with('validation', $this->validator);
        }

        // Cek nama TPS already exists
        $cekNama = $tpsModel->where('nama_tps', $nama_tps)->first();
        if ($cekNama) {
            return redirect()->to('/tps/tambah')->withInput()->with('error', 'Nama TPS sudah ada!');
        }

        // Cek kode already exists (UNIK)
        if (!empty($kode)) {
            $cekKode = $tpsModel->where('kode', $kode)->first();
            if ($cekKode) {
                // Jika kode sudah ada, generate ulang
                $kode = $tpsModel->generateKodeUnik();
            }
        }

        $data = [
            'nama_tps' => $nama_tps,
            'kecamatan' => $kecamatan,
            'kode' => $kode,
        ];

        if (!empty($id_sopir)) {
            $data['id_sopir'] = $id_sopir;
        }

        $tpsModel->save($data);

        return redirect()->to('/tps')->with('success', 'Data TPS berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $tpsModel = new TpsModel();
        $sopirModel = new SopirModel();
        $kecamatanModel = new KecamatanModel();
        
        $data['tps'] = $tpsModel->getByIdWithSopir($id);
        $data['sopirs'] = $sopirModel->getAllWithTruck();
        $data['kecamatans'] = $kecamatanModel->findAll();
        $data['active'] = 'tps'; // Untuk menu active
        $data['title'] = 'Edit TPS - SIMTIS';

        if (!$data['tps']) {
            return redirect()->to('/tps')->with('error', 'Data TPS tidak ditemukan!');
        }

        return view('tps/edit', $data);
    }

    public function prosesEdit($id)
    {
        $nama_tps = $this->request->getPost('nama_tps');
        $kecamatan = $this->request->getPost('kecamatan');
        $id_sopir = $this->request->getPost('id_sopir');
        $kode = $this->request->getPost('kode');

        $tpsModel = new TpsModel();

        // Validasi
        $validate = $this->validate([
            'nama_tps' => 'required|min_length[3]',
            'kecamatan' => 'required|min_length[3]',
        ]);

        if (!$validate) {
            return redirect()->to('/tps/edit/' . $id)->withInput()->with('validation', $this->validator);
        }

        // Cek nama TPS exists (kecuali data sendiri)
        $cekNama = $tpsModel->where('nama_tps', $nama_tps)->where('id !=', $id)->first();
        if ($cekNama) {
            return redirect()->to('/tps/edit/' . $id)->withInput()->with('error', 'Nama TPS sudah ada!');
        }

        // Cek kode exists (kecuali data sendiri) - JADI UNIK
        if (!empty($kode)) {
            $cekKode = $tpsModel->where('kode', $kode)->where('id !=', $id)->first();
            if ($cekKode) {
                return redirect()->to('/tps/edit/' . $id)->withInput()->with('error', 'Kode TPS sudah digunakan oleh TPS lain!');
            }
        }

        $data = [
            'nama_tps' => $nama_tps,
            'kecamatan' => $kecamatan,
            'kode' => $kode,
        ];

        if (!empty($id_sopir)) {
            $data['id_sopir'] = $id_sopir;
        } else {
            $data['id_sopir'] = null;
        }

        $tpsModel->update($id, $data);

        return redirect()->to('/tps')->with('success', 'Data TPS berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $tpsModel = new TpsModel();
        
        $cekTps = $tpsModel->find($id);
        
        if (!$cekTps) {
            return redirect()->to('/tps')->with('error', 'Data TPS tidak ditemukan!');
        }

        $tpsModel->delete($id);

        return redirect()->to('/tps')->with('success', 'Data TPS berhasil dihapus!');
    }

    public function generateKode()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $tpsModel = new TpsModel();
        $kode = $tpsModel->generateKodeUnik();
        
        return $this->response->setJSON([
            'success' => true,
            'kode' => $kode
        ]);
    }

    public function cariKode()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $kode = $this->request->getPost('kode');
        
        if (empty($kode)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kode tidak boleh kosong!'
            ]);
        }
        
        $tpsModel = new TpsModel();
        $tps = $tpsModel->getByKode($kode);
        
        if ($tps) {
            return $this->response->setJSON([
                'success' => true,
                'tps' => [
                    'id' => $tps['id'],
                    'nama_tps' => $tps['nama_tps'],
                    'kecamatan' => $tps['kecamatan'],
                    'kode' => $tps['kode'],
                    // Data Sopir
                    'id_sopir' => $tps['id_sopir'],
                    'nama_sopir' => $tps['nama_sopir'] ?? null,
                    'nomor_handphone' => $tps['nomor_handphone'] ?? null,
                    // Data Truck
                    'truck_polisi' => $tps['truck_polisi'] ?? null,
                    'truck_jenis' => $tps['truck_jenis'] ?? null
                ]
            ]);
        }
        
        return $this->response->setJSON([
            'success' => false,
            'message' => 'TPS dengan kode ' . $kode . ' tidak ditemukan!'
        ]);
    }
}