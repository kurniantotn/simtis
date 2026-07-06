<?php

namespace App\Controllers;

use App\Models\UserModel;
//use App\Models\UserJoinModel;
use App\Models\RoleModel;

class User extends BaseController
{
    public function __construct()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
    }

    public function index()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->getAllWithRole();
        $data['active'] = 'user';
        $data['title'] = 'Data User - SIMTIS';

        return view('user/index', $data);
    }

    public function tambah()
    {
        $roleModel = new RoleModel();
        $data['roles'] = $roleModel->findAll();
        $data['active'] = 'user';
        $data['title'] = 'Tambah User - SIMTIS';
        
        return view('user/tambah', $data);
    }

    public function proses()
    {
        $nama = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $konfirm_password = $this->request->getPost('konfirm_password');
        $role = $this->request->getPost('role');

        $validate = $this->validate([
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'konfirm_password' => 'required|matches[password]',
            'role' => 'required'
        ]);

        if (!$validate) {
            return redirect()->to('/user/tambah')->withInput()->with('validation', $this->validator);
        }

        $userModel = new UserModel();
        $userModel->save([
            'nama' => $nama,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);

        return redirect()->to('/user')->with('success', 'User berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $userModel = new UserModel();
        $roleModel = new RoleModel();

        $data['user'] = $userModel->getByIdWithRole($id);
        $data['roles'] = $roleModel->findAll();
        $data['active'] = 'user';
        $data['title'] = 'Edit User - SIMTIS';

        if (!$data['user']) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan!');
        }

        return view('user/edit', $data);
    }

    public function prosesEdit($id)
    {
        $nama = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $role = $this->request->getPost('role');
        $password = $this->request->getPost('password');
        $konfirm_password = $this->request->getPost('konfirm_password');

        // Cek apakah password diisi atau tidak
        if (!empty($password) && !empty($konfirm_password)) {
            $validate = $this->validate([
                'nama' => 'required|min_length[3]',
                'email' => 'required|valid_email',
                'password' => 'min_length[6]',
                'konfirm_password' => 'matches[password]',
                'role' => 'required'
            ]);
        } else {
            $validate = $this->validate([
                'nama' => 'required|min_length[3]',
                'email' => 'required|valid_email',
                'role' => 'required'
            ]);
        }

        if (!$validate) {
            return redirect()->to('/user/edit/' . $id)->withInput()->with('validation', $this->validator);
        }

        $userModel = new UserModel();
        
        $dataUpdate = [
            'nama' => $nama,
            'email' => $email,
            'role' => $role,
        ];

        // Jika password diisi, update password
        if (!empty($password)) {
            $dataUpdate['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $dataUpdate);

        return redirect()->to('/user')->with('success', 'User berhasil diperbarui!');
    }

    public function hapus($id)
    {
        // Tidak bisa hapus diri sendiri
        if ($id == session()->get('id_user')) {
            return redirect()->to('/user')->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        $userModel = new UserModel();
        $cekUser = $userModel->find($id);
        
        if (!$cekUser) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan!');
        }

        $userModel->delete($id);

        return redirect()->to('/user')->with('success', 'User berhasil dihapus!');
    }
}