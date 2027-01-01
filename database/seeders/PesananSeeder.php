<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pesanan;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        Pesanan::create([
            'nama_pelanggan' => 'Andi Saputra',
            'nomor_hp' => '081234567890',
            'alamat_lengkap' => 'Jl. Sukabirus No. 10',
            'jenis_paket' => 'Cuci Kering',
            'bahan_pembersih' => 'Deterjen: Attack | Pewangi: Molto',
            'kuantitas' => 3,
        ]);

        Pesanan::create([
            'nama_pelanggan' => 'Siti Aminah',
            'nomor_hp' => '081234567891',
            'alamat_lengkap' => 'Jl. Telekomunikasi No. 15',
            'jenis_paket' => 'Cuci Setrika',
            'bahan_pembersih' => 'Standar Laundry',
            'kuantitas' => 2,
        ]);

        Pesanan::create([
            'nama_pelanggan' => 'Budi Santoso',
            'nomor_hp' => '081234567892',
            'alamat_lengkap' => 'Jl. Bojongsoang No. 20',
            'jenis_paket' => 'Cuci Kering',
            'bahan_pembersih' => 'Deterjen: Attack',
            'kuantitas' => 5,
        ]);
    }
}
