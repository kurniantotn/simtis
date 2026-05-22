<?php

namespace App\Controllers;

use App\Models\TimbanganModel;
use App\Models\TpsModel;
use App\Models\TruckModel;

class Timbangan extends BaseController
{
    public function __construct()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
    }

    public function index()
    {
        $model = new TimbanganModel();
        
        $perPage = 10;
        $page = (int) ($this->request->getVar('page') ?? 1);
        $offset = ($page - 1) * $perPage;
        
        $allData = $model->getAllWithRelations();
        $total = count($allData);
        $data = array_slice($allData, $offset, $perPage);
        
        $data['timbangan'] = $data;
        $data['total'] = $total;
        $data['perPage'] = $perPage;
        $data['page'] = $page;

        return view('timbangan/index', $data);
    }

    public function tambah()
    {
        $tpsModel = new TpsModel();
        
        $data['tps'] = $tpsModel->getAllWithSopir();
        
        return view('timbangan/tambah', $data);
    }

    public function edit($id)
    {
        $model = new TimbanganModel();
        $tpsModel = new TpsModel();
        
        $data['row'] = $model->find($id);
        
        if (!$data['row']) {
            return redirect()->to('/timbangan')->with('error', 'Data tidak ditemukan!');
        }
        
        $data['tps'] = $tpsModel->getAllWithSopir();
        
        return view('timbangan/edit', $data);
    }

    public function update($id)
    {
        $model = new TimbanganModel();
        
        $cek = $model->find($id);
        if (!$cek) {
            return redirect()->to('/timbangan')->with('error', 'Data tidak ditemukan!');
        }
        
        $id_tps = $this->request->getPost('id_tps');
        $id_truck = $this->request->getPost('id_truck');
        $id_sopir = $this->request->getPost('id_sopir');
        
        $tanggal_timbang1 = $this->request->getPost('tanggal_timbang1');
        $jam_timbang1 = $this->request->getPost('jam_timbang1');
        $tanggal_timbang2 = $this->request->getPost('tanggal_timbang2');
        $jam_timbang2 = $this->request->getPost('jam_timbang2');
        
        $berat1 = $this->request->getPost('berat1');
        $berat2 = $this->request->getPost('berat2');
        $berat_netto = $this->request->getPost('berat_netto');
        $harga = $this->request->getPost('harga');
        $total = $this->request->getPost('total');
        
        $relasi = $this->request->getPost('relasi');
        $keterangan = $this->request->getPost('keterangan');

        $data = [
            'id_tps' => $id_tps,
            'id_truck' => !empty($id_truck) ? $id_truck : null,
            'id_sopir' => !empty($id_sopir) ? $id_sopir : null,
            'tanggal_timbang1' => $tanggal_timbang1,
            'jam_timbang1' => $jam_timbang1,
            'tanggal_timbang2' => !empty($tanggal_timbang2) ? $tanggal_timbang2 : null,
            'jam_timbang2' => !empty($jam_timbang2) ? $jam_timbang2 : null,
            'berat1' => $berat1,
            'berat2' => !empty($berat2) ? $berat2 : null,
            'berat_netto' => $berat_netto,
            'harga' => $harga,
            'total' => $total,
            'relasi' => !empty($relasi) ? $relasi : null,
            'keterangan' => !empty($keterangan) ? $keterangan : null,
        ];

        $model->update($id, $data);

        return redirect()->to('/timbangan')->with('success', 'Data timbangan berhasil diperbarui!');
    }

    public function proses()
    {
        $model = new TimbanganModel();
        
        $id_tps = $this->request->getPost('id_tps');
        $id_truck = $this->request->getPost('id_truck');
        $id_sopir = $this->request->getPost('id_sopir');
        
        $tanggal_timbang1 = $this->request->getPost('tanggal_timbang1');
        $jam_timbang1 = $this->request->getPost('jam_timbang1');
        $tanggal_timbang2 = $this->request->getPost('tanggal_timbang2');
        $jam_timbang2 = $this->request->getPost('jam_timbang2');
        
        $berat1 = $this->request->getPost('berat1');
        $berat2 = $this->request->getPost('berat2');
        $berat_netto = $this->request->getPost('berat_netto');
        $harga = $this->request->getPost('harga');
        $total = $this->request->getPost('total');
        
        $relasi = $this->request->getPost('relasi');
        $keterangan = $this->request->getPost('keterangan');

        $data = [
            'ticket' => 'TKT-' . date('ymdHis'),
            'id_tps' => $id_tps,
            'id_truck' => !empty($id_truck) ? $id_truck : null,
            'id_sopir' => !empty($id_sopir) ? $id_sopir : null,
            'tanggal_timbang1' => $tanggal_timbang1,
            'jam_timbang1' => $jam_timbang1,
            'tanggal_timbang2' => !empty($tanggal_timbang2) ? $tanggal_timbang2 : null,
            'jam_timbang2' => !empty($jam_timbang2) ? $jam_timbang2 : null,
            'berat1' => $berat1,
            'berat2' => !empty($berat2) ? $berat2 : null,
            'berat_netto' => $berat_netto,
            'harga' => $harga,
            'total' => $total,
            'relasi' => !empty($relasi) ? $relasi : null,
            'keterangan' => !empty($keterangan) ? $keterangan : null,
        ];

        $model->save($data);

        return redirect()->to('/timbangan')->with('success', 'Data timbangan berhasil ditambahkan!');
    }

    public function hapus($id)
    {
        $model = new TimbanganModel();
        
        $cek = $model->find($id);
        if (!$cek) {
            return redirect()->to('/timbangan')->with('error', 'Data tidak ditemukan!');
        }

        $model->delete($id);

        return redirect()->to('/timbangan')->with('success', 'Data berhasil dihapus!');
    }
}