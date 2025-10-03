<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Outlet;
use Illuminate\Database\Seeder;

class OutletSeeder extends Seeder
{
    public function run(): void
    {
        Outlet::create([
            'nama' => 'Laundry Bersih',
            'alamat' => 'Jl. Cuci No. 7',
            'tlp' => '08123456789',
        ]);

        Outlet::create([
            'nama' => 'Laundry Kilat',
            'alamat' => 'Jl. Setrika No. 10',
            'tlp' => '08987654321',
        ]);
        Outlet::create([
            'nama' => 'Laundry Cepat',
            'alamat' => 'Jl. Bersih No. 5',
            'tlp' => '08234567890',
        ]);
    }
}

