<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        $users = [
            [
                'username' => 'superadmin',
                'email'    => 'superadmin@example.com',
                'password' => 'password123',
                'name'     => 'Super Administrator',
                'phone'    => '081234567890',
                'group'    => 'superadmin',
            ],
            [
                'username' => 'pimpinan',
                'email'    => 'pimpinan@example.com',
                'password' => 'password123',
                'name'     => 'Nama Pimpinan',
                'phone'    => '081234567891',
                'group'    => 'pimpinan',
            ],
            [
                'username' => 'kaprodi',
                'email'    => 'kaprodi@example.com',
                'password' => 'password123',
                'name'     => 'Nama Kaprodi',
                'phone'    => '081234567892',
                'group'    => 'kaprodi',
            ],
        ];

        foreach ($users as $userData) {
            // Ambil group dari data
            $group = $userData['group'];
            unset($userData['group']);

            // Buat entitas user baru
            $user = new User($userData);

            // Simpan ke database
            if ($userModel->save($user)) {
                // Ambil ID user yang baru disimpan
                $userId = $userModel->getInsertID();
                $user = $userModel->find($userId);

                // Tambahkan user ke group yang sesuai
                $user->addGroup($group);

                // Verifikasi email secara otomatis (opsional)
                $user->activate();
            }
        }

        echo "Seeder berhasil dijalankan: Pengguna default telah dibuat.\n";
    }
}
