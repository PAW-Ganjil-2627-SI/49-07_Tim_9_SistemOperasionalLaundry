<?php

namespace Database\Seeders;

use App\Models\Mesin;
use Illuminate\Database\Seeder;

class MesinSeeder extends Seeder
{
    public function run(): void
    {
        $mesins = [
            [
                'jenis_mesin' => 'Mesin Cuci Front Loading',
                'merek' => 'LG Inverter Direct Drive',
                'kapasitas_kg' => 12,
                'status_operasional' => 'Beroperasi',
            ],
            [
                'jenis_mesin' => 'Mesin Cuci Front Loading',
                'merek' => 'Samsung EcoBubble',
                'kapasitas_kg' => 10,
                'status_operasional' => 'Beroperasi',
            ],
            [
                'jenis_mesin' => 'Mesin Pengering (Dryer)',
                'merek' => 'Speed Queen Commercial',
                'kapasitas_kg' => 15,
                'status_operasional' => 'Beroperasi',
            ],
            [
                'jenis_mesin' => 'Mesin Cuci Top Loading',
                'merek' => 'Sharp Aquamagic',
                'kapasitas_kg' => 9,
                'status_operasional' => 'Perbaikan',
            ],
            [
                'jenis_mesin' => 'Mesin Pengering (Dryer)',
                'merek' => 'Electrolux UltimateCare',
                'kapasitas_kg' => 8,
                'status_operasional' => 'Tidak Beroperasi',
            ],
        ];

        foreach ($mesins as $data) {
            Mesin::create($data);
        }
    }
}
