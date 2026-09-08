<?php

namespace App\Controllers;

use App\Models\TruckModel;
use App\Models\JenisTrukModel;

class Truk extends BaseController
{
    public function __construct()
    {
        
    }

    public function index()
    {
        $truckModel = new TruckModel();
        $perPage = 10;
        $keyword = $this->request->getVar('q');

        $data['trucks']  = $truckModel->scopeSearch($keyword)
            ->orderBy('id', 'DESC')
            ->paginate($perPage);
        $data['pager']   = $truckModel->pager;
        $data['q']       = $keyword;
        $data['active']  = 'truck';
        $data['title']   = 'Data Truck - SIMTIS';

        return view('truck/index', $data);
    }

    public function tambah()
    {
        $jenisTrukModel = new JenisTrukModel();

        $data = [
            'title'      => 'Tambah Truk',
            'active'     => 'truck',
            'jenisTruks' => $jenisTrukModel->orderBy('nama_jenis_truk', 'ASC')->findAll(),
        ];

        return view('truck/tambah', $data);
    }

    public function proses()
    {
        $nomor_polisi = $this->request->getPost('nomor_polisi');
        $jenis = $this->request->getPost('jenis');
        $kapasitas = $this->request->getPost('kapasitas');

        $validate = $this->validate([
            'nomor_polisi' => 'required|min_length[5]|max_length[20]',
            'jenis' => 'required|min_length[3]',
            'kapasitas' => 'required|numeric'
        ]);

        if (!$validate) {
            return redirect()->to('/truck/tambah')->withInput()->with('validation', $this->validator);
        }

        $truckModel = new TruckModel();
        
        $cek = $truckModel->where('nomor_polisi', strtoupper($nomor_polisi))->first();
        if ($cek) {
            return redirect()->to('/truck/tambah')->withInput()->with('error', 'Nomor polisi sudah ada!');
        }

        $truckModel->save([
            'nomor_polisi' => strtoupper($nomor_polisi),
            'jenis' => $jenis,
            'kapasitas' => $kapasitas,
        ]);

        return redirect()->to('/truck')->with('success', 'Data truk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $truckModel = new TruckModel();
        $truck = $truckModel->find($id);

        if (!$truck) {
            return redirect()->to(base_url('truck'))->with('error', 'Data truk tidak ditemukan');
        }

        $jenisTrukModel = new JenisTrukModel();

        $data = [
            'title'      => 'Edit Truk',
            'active'     => 'truck',
            'truck'      => $truck,
            'jenisTruks' => $jenisTrukModel->orderBy('nama_jenis_truk', 'ASC')->findAll(),
        ];

        return view('truck/edit', $data);
    }

    public function prosesEdit($id)
    {
        $nomor_polisi = $this->request->getPost('nomor_polisi');
        $jenis = $this->request->getPost('jenis');
        $kapasitas = $this->request->getPost('kapasitas');

        $validate = $this->validate([
            'nomor_polisi' => 'required|min_length[5]|max_length[20]',
            'jenis' => 'required|min_length[3]',
            'kapasitas' => 'required|numeric'
        ]);

        if (!$validate) {
            return redirect()->to('/truck/edit/' . $id)->withInput()->with('validation', $this->validator);
        }

        $truckModel = new TruckModel();
        
        $cek = $truckModel->where('nomor_polisi', strtoupper($nomor_polisi))->where('id !=', $id)->first();
        if ($cek) {
            return redirect()->to('/truck/edit/' . $id)->withInput()->with('error', 'Nomor polisi sudah ada!');
        }

        $truckModel->update($id, [
            'nomor_polisi' => strtoupper($nomor_polisi),
            'jenis' => $jenis,
            'kapasitas' => $kapasitas,
        ]);

        return redirect()->to('/truck')->with('success', 'Data truk berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $truckModel = new TruckModel();
        
        $cekTruck = $truckModel->find($id);
        
        if (!$cekTruck) {
            return redirect()->to('/truck')->with('error', 'Data truk tidak ditemukan!');
        }

        $truckModel->delete($id);

        return redirect()->to('/truck')->with('success', 'Data truk berhasil dihapus!');
    }
}