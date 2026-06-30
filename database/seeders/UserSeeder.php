<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed default users untuk SIKA.
     */
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Administrator',
                'email'    => 'admin@klinik.local',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role'     => 'administrator',
            ],
            [
                'name'     => 'Kasir Pendaftaran',
                'email'    => 'kasir1@klinik.local',
                'username' => 'kasir1',
                'password' => Hash::make('kasir123'),
                'role'     => 'pendaftaran',
            ],
            [
                'name'     => 'Petugas Lab',
                'email'    => 'lab@klinik.local',
                'username' => 'lab',
                'password' => Hash::make('lab123'),
                'role'     => 'laboratorium',
            ],
            [
                'name'     => 'Kasir Apotek',
                'email'    => 'apotek@klinik.local',
                'username' => 'apotek',
                'password' => Hash::make('apotek123'),
                'role'     => 'apotek',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);

            $user = User::create($userData);
            $user->assignRole($role);
        }
    }
}
