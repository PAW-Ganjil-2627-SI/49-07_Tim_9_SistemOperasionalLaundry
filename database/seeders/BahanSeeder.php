<?php

namespace Database\Seeders;

use App\Models\Bahan;
use Illuminate\Database\Seeder;

class BahanSeeder extends Seeder
{
    public function run(): void
    {
        $bahans = [
            [
                'kategori' => 'Deterjen',
                'merek_bahan' => 'Rinso Matic Liquid',
                'jumlah_stok' => 25,
                'satuan' => 'Liter',
            ],
            [
                'kategori' => 'Deterjen',
                'merek_bahan' => 'Attack Jaz1 Liquid',
                'jumlah_stok' => 18,
                'satuan' => 'Liter',
            ],
            [
                'kategori' => 'Pewangi',
                'merek_bahan' => 'Molto Pure Sakura',
                'jumlah_stok' => 20,
                'satuan' => 'Liter',
            ],
            [
                'kategori' => 'Pewangi',
                'merek_bahan' => 'Downy Mystique',
                'jumlah_stok' => 15,
                'satuan' => 'Liter',
            ],
            [
                'kategori' => 'Penghilang Noda',
                'merek_bahan' => 'Vanish Cair Pink',
                'jumlah_stok' => 10,
                'satuan' => 'Botol',
            ],
            [
                'kategori' => 'Pelembut',
                'merek_bahan' => 'Soklin Softener Twilight',
                'jumlah_stok' => 12,
                'satuan' => 'Liter',
            ],
        ];

        foreach ($bahans as $data) {
            Bahan::create($data);
        }
    }
}
