<?php

namespace App\Controllers;

use App\Models\JenisTrukModel;

class JenisTruk extends BaseController
{
    protected $jenisTrukModel;

    public function __construct()
    {
        $this->jenisTrukModel = new JenisTrukModel();
    }

    // Halaman index / list data
    public function index()
    {
        $perPage = 10;
        $q = $this->request->getGet('q');

        $builder = $this->jenisTrukModel->orderBy('id_jenis_truk', 'DESC');

        if (!empty($q)) {
            $builder = $builder->like('nama_jenis_truk', $q);
        }

        $data = [
            'title'      => 'Data Jenis Truk - SIMTIS',
            'jenisTruks' => $builder->paginate($perPage),
            'pager'      => $this->jenisTrukModel->pager,
            'active'     => 'jenis-truk',
            'perPage'    => $perPage,
            'q'          => $q,
        ];

        return view('jenis_truk/index', $data);
    }

    // Halaman form tambah
    public function tambah()
    {
        $data = [
            'title'  => 'Tambah Jenis Truk',
            'active' => 'jenis-truk',
        ];

        return view('jenis_truk/tambah', $data);
    }

    // Proses simpan data baru
    public function proses()
    {
        $rules = [
            'nama_jenis_truk' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->jenisTrukModel->save([
            'nama_jenis_truk' => $this->request->getPost('nama_jenis_truk'),
        ]);

        return redirect()->to(base_url('jenis-truk'))->with('success', 'Data jenis truk berhasil ditambahkan');
    }

    // Halaman form edit
    public function edit($id)
    {
        $jenisTruk = $this->jenisTrukModel->find($id);

        if (!$jenisTruk) {
            return redirect()->to(base_url('jenis-truk'))->with('error', 'Data jenis truk tidak ditemukan');
        }

        $data = [
            'title'     => 'Edit Jenis Truk',
            'active'    => 'jenis-truk',
            'jenisTruk' => $jenisTruk,
        ];

        return view('jenis_truk/edit', $data);
    }

    // Proses update data
    public function prosesEdit($id)
    {
        $jenisTruk = $this->jenisTrukModel->find($id);

        if (!$jenisTruk) {
            return redirect()->to(base_url('jenis-truk'))->with('error', 'Data jenis truk tidak ditemukan');
        }

        $rules = [
            'nama_jenis_truk' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->jenisTrukModel->update($id, [
            'nama_jenis_truk' => $this->request->getPost('nama_jenis_truk'),
        ]);

        return redirect()->to(base_url('jenis-truk'))->with('success', 'Data jenis truk berhasil diperbarui');
    }

    // Proses hapus data
    public function hapus($id)
    {
        $jenisTruk = $this->jenisTrukModel->find($id);

        if (!$jenisTruk) {
            return redirect()->to(base_url('jenis-truk'))->with('error', 'Data jenis truk tidak ditemukan');
        }

        $this->jenisTrukModel->delete($id);

        return redirect()->to(base_url('jenis-truk'))->with('success', 'Data jenis truk berhasil dihapus');
    }
}