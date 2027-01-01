<?php

namespace Database\Seeders;

use App\Models\Pesanan;
use Illuminate\Database\Seeder;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        $pesanans = [
            [
                'nama_pelanggan' => 'Budi Santoso',
                'nomor_hp' => '081234567801',
                'alamat_lengkap' => 'Jl. Telekomunikasi No. 10, Bojongsoang, Bandung',
                'jenis_paket' => 'Cuci Setrika Reguler',
                'bahan_pembersih' => 'Deterjen: Rinso Matic Liquid | Pewangi: Molto Pure Sakura',
                'kuantitas' => 4,
            ],
            [
                'nama_pelanggan' => 'Siti Rahmawati',
                'nomor_hp' => '081345678902',
                'alamat_lengkap' => 'Jl. Sukabirus No. 45, Dayeuhkolot, Bandung',
                'jenis_paket' => 'Express 6 Jam',
                'bahan_pembersih' => 'Deterjen: Attack Jaz1 Liquid | Pewangi: Downy Mystique',
                'kuantitas' => 3,
            ],
            [
                'nama_pelanggan' => 'Andi Pratama',
                'nomor_hp' => '085678901203',
                'alamat_lengkap' => 'Komplek Permata Buah Batu Blok C-12, Bandung',
                'jenis_paket' => 'Cuci Kering Lipat',
                'bahan_pembersih' => 'Deterjen: Rinso Matic Liquid | Pewangi: Standar',
                'kuantitas' => 5,
            ],
            [
                'nama_pelanggan' => 'Dewi Lestari',
                'nomor_hp' => '087712345604',
                'alamat_lengkap' => 'Jl. Sukapura No. 88, Dayeuhkolot, Bandung',
                'jenis_paket' => 'Cuci Satuan Bedcover',
                'bahan_pembersih' => 'Deterjen: Attack Jaz1 Liquid | Pewangi: Molto Pure Sakura',
                'kuantitas' => 2,
            ],
            [
                'nama_pelanggan' => 'Raka Wijaya',
                'nomor_hp' => '082198765405',
                'alamat_lengkap' => 'Jl. Ciganitri Raya No. 21, Bojongsoang, Bandung',
                'jenis_paket' => 'Dry Cleaning Jas & Gaun',
                'bahan_pembersih' => 'Standar Laundry',
                'kuantitas' => 1,
            ],
        ];

        foreach ($pesanans as $data) {
            Pesanan::create($data);
        }
    }
}
