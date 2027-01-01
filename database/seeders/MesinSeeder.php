<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mesin;

class MesinSeeder extends Seeder
{
    public function run(): void
    {
        Mesin::create([
            'jenis_mesin' => 'Mesin Cuci',
            'merek' => 'LG',
            'kapasitas_kg' => 10,
            'status_operasional' => 'Beroperasi',
        ]);

        Mesin::create([
            'jenis_mesin' => 'Mesin Pengering',
            'merek' => 'Samsung',
            'kapasitas_kg' => 8,
            'status_operasional' => 'Beroperasi',
        ]);

        Mesin::create([
            'jenis_mesin' => 'Mesin Cuci',
            'merek' => 'Sharp',
            'kapasitas_kg' => 12,
            'status_operasional' => 'Perbaikan',
        ]);
    }
}
