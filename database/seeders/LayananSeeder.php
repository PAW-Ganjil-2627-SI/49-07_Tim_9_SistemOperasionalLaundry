<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('layanans')->insert([
            [
                'nama_layanan' => 'Cuci Kering',
                'harga' => 7000,
                'satuan' => 'Kg',
                'estimasi_waktu' => '2 Hari',
                'deskripsi' => 'Layanan pencucian dan pengeringan pakaian.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Cuci Setrika',
                'harga' => 10000,
                'satuan' => 'Kg',
                'estimasi_waktu' => '2 Hari',
                'deskripsi' => 'Layanan pencucian, pengeringan, dan penyetrikaan pakaian.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Setrika',
                'harga' => 5000,
                'satuan' => 'Kg',
                'estimasi_waktu' => '1 Hari',
                'deskripsi' => 'Layanan penyetrikaan pakaian saja.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}