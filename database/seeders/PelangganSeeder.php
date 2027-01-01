<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::create([
            'nama' => 'Andi Saputra',
            'alamat' => 'Jl. Sukabirus No. 10',
            'no_hp' => '081234567890',
        ]);

        Pelanggan::create([
            'nama' => 'Siti Aminah',
            'alamat' => 'Jl. Telekomunikasi No. 15',
            'no_hp' => '081234567891',
        ]);

        Pelanggan::create([
            'nama' => 'Budi Santoso',
            'alamat' => 'Jl. Bojongsoang No. 20',
            'no_hp' => '081234567892',
        ]);
    }
}
