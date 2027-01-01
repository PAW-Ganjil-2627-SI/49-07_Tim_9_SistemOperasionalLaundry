<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $pelanggans = [
            [
                'nama' => 'Budi Santoso',
                'no_hp' => '081234567801',
                'alamat' => 'Jl. Telekomunikasi No. 10, Bojongsoang, Bandung',
            ],
            [
                'nama' => 'Siti Rahmawati',
                'no_hp' => '081345678902',
                'alamat' => 'Jl. Sukabirus No. 45, Dayeuhkolot, Bandung',
            ],
            [
                'nama' => 'Andi Pratama',
                'no_hp' => '085678901203',
                'alamat' => 'Komplek Permata Buah Batu Blok C-12, Bandung',
            ],
            [
                'nama' => 'Dewi Lestari',
                'no_hp' => '087712345604',
                'alamat' => 'Jl. Sukapura No. 88, Dayeuhkolot, Bandung',
            ],
            [
                'nama' => 'Raka Wijaya',
                'no_hp' => '082198765405',
                'alamat' => 'Jl. Ciganitri Raya No. 21, Bojongsoang, Bandung',
            ],
        ];

        foreach ($pelanggans as $data) {
            Pelanggan::create($data);
        }
    }
}
