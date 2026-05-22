<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();
        
        $data = [
            'nama' => 'Admin',
            'email' => 'admin@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
        ];

        $userModel->save($data);

        echo "User berhasil ditambahkan!\n";
        echo "Email: admin@example.com\n";
        echo "Password: password123\n";
    }
}