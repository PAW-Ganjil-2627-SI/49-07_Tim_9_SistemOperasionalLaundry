<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MesinSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mesin')->insert([
            [
                'jenis_mesin' => 'Mesin Cuci',
                'merek' => 'Samsung',
                'kapasitas_kg' => 10,
                'status_operasional' => 'Beroperasi',
            ],
            [
                'jenis_mesin' => 'Mesin Pengering',
                'merek' => 'LG',
                'kapasitas_kg' => 12,
                'status_operasional' => 'Beroperasi',
            ],
            [
                'jenis_mesin' => 'Mesin Cuci',
                'merek' => 'Sharp',
                'kapasitas_kg' => 8,
                'status_operasional' => 'Perbaikan',
            ],
        ]);
    }
}
