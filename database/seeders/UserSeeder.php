<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'id_outlet' => 1,
            'nama' => 'Admin Laundry',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        User::create([
            'id_outlet' => 2,
            'nama' => 'Kasir Satu',
            'username' => 'kasir',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
        ]);

        // Owner
        User::create([
            'id_outlet' => 2,
            'nama' => 'Owner Satu',
            'username' => 'owner',
            'password' => Hash::make('owner123'),
            'role' => 'owner',
        ]);
    }
}
