<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        Layanan::create([
            'nama_layanan' => 'Cuci Kering',
            'harga' => 7000,
            'satuan' => 'Kg',
            'estimasi_waktu' => '2 Hari',
            'deskripsi' => 'Layanan pencucian dan pengeringan pakaian.',
        ]);

        Layanan::create([
            'nama_layanan' => 'Cuci Setrika',
            'harga' => 10000,
            'satuan' => 'Kg',
            'estimasi_waktu' => '3 Hari',
            'deskripsi' => 'Layanan pencucian, pengeringan, dan penyetrikaan pakaian.',
        ]);

        Layanan::create([
            'nama_layanan' => 'Setrika Saja',
            'harga' => 5000,
            'satuan' => 'Kg',
            'estimasi_waktu' => '1 Hari',
            'deskripsi' => 'Layanan penyetrikaan pakaian tanpa pencucian.',
        ]);
    }
}
