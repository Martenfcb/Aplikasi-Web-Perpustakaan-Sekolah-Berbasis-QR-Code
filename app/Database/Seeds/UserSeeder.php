<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'nama'     => 'Admin Perpus',
            'role'     => 'pustakawan'
        ];

        $this->db->table('users')->insert($data);
    }
}
