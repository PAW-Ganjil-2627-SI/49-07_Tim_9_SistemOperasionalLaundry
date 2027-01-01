<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bahan;

class BahanSeeder extends Seeder
{
    public function run(): void
    {
        Bahan::create([
            'kategori' => 'Deterjen',
            'merek_bahan' => 'Attack',
            'jumlah_stok' => 10,
            'satuan' => 'Liter',
        ]);

        Bahan::create([
            'kategori' => 'Pewangi',
            'merek_bahan' => 'Molto',
            'jumlah_stok' => 5,
            'satuan' => 'Liter',
        ]);

        Bahan::create([
            'kategori' => 'Pelembut',
            'merek_bahan' => 'Downy',
            'jumlah_stok' => 8,
            'satuan' => 'Botol',
        ]);
    }
}
