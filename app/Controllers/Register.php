<?php

namespace App\Controllers;

use App\Models\UserModel;

class Register extends BaseController
{
    public function index()
    {
        return view('register');
    }

    public function process()
    {
        $nama = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $KonfirmPassword = $this->request->getPost('KonfirmPassword');

        // Validasi
        $validation = \Config\Services::validation();

        $validate = $this->validate([
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'KonfirmPassword' => 'required|matches[password]'
        ]);

        if (!$validate) {
            return view('register', [
                'validation' => $this->validator
            ]);
        }

        // Simpan ke database
        $userModel = new UserModel();
        
        $userModel->save([
            'nama' => $nama,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}