<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bahans')->insert([
            [
                'kategori' => 'Deterjen',
                'merek_bahan' => 'Rinso',
                'jumlah_stok' => 20,
                'satuan' => 'Liter',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kategori' => 'Pewangi',
                'merek_bahan' => 'Molto',
                'jumlah_stok' => 15,
                'satuan' => 'Liter',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kategori' => 'Pemutih',
                'merek_bahan' => 'Bayclin',
                'jumlah_stok' => 10,
                'satuan' => 'Liter',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}