<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pelanggans')->insert([
            [
                'nama' => 'Andi Saputra',
                'alamat' => 'Jl. Merdeka No. 10',
                'no_hp' => '081234567890',
            ],
            [
                'nama' => 'Siti Aminah',
                'alamat' => 'Jl. Mawar No. 15',
                'no_hp' => '081234567891',
            ],
            [
                'nama' => 'Budi Santoso',
                'alamat' => 'Jl. Melati No. 20',
                'no_hp' => '081234567892',
            ],
        ]);
    }
}