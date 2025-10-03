<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Paket;
use Illuminate\Database\Seeder;

class PaketSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Paket::create([
            'id_outlet' => 1,
            'jenis' => 'kiloan',
            'nama_paket' => 'Cuci Kering',
            'harga' => 10000,
        ]);

        \App\Models\Paket::create([
            'id_outlet' => 1,
            'jenis' => 'selimut',
            'nama_paket' => 'Selimut Besar',
            'harga' => 20000,
        ]);
    }
}
