<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $layanans = [
            [
                'nama_layanan' => 'Cuci Kering Lipat',
                'harga' => 7000,
                'satuan' => 'kg',
                'estimasi_waktu' => '2 Hari',
                'deskripsi' => 'Layanan cuci bersih, kering sempurna, dan dilipat rapi untuk pakaian harian.',
            ],
            [
                'nama_layanan' => 'Cuci Setrika Reguler',
                'harga' => 9000,
                'satuan' => 'kg',
                'estimasi_waktu' => '2 Hari',
                'deskripsi' => 'Paket lengkap cuci, pengeringan, pewangi premium, dan setrika uap rapi.',
            ],
            [
                'nama_layanan' => 'Express 6 Jam',
                'harga' => 15000,
                'satuan' => 'kg',
                'estimasi_waktu' => '6 Jam',
                'deskripsi' => 'Pengerjaan kilat prioritas untuk kebutuhan pakaian mendesak.',
            ],
            [
                'nama_layanan' => 'Cuci Satuan Bedcover',
                'harga' => 25000,
                'satuan' => 'pcs',
                'estimasi_waktu' => '3 Hari',
                'deskripsi' => 'Perawatan khusus bedcover, selimut tebal, dan sprei agar tetap lembut dan higienis.',
            ],
            [
                'nama_layanan' => 'Dry Cleaning Jas & Gaun',
                'harga' => 35000,
                'satuan' => 'pcs',
                'estimasi_waktu' => '3 Hari',
                'deskripsi' => 'Pencucian khusus bahan sensitif seperti jas, kebaya, dan gaun pesta.',
            ],
        ];

        foreach ($layanans as $data) {
            Layanan::create($data);
        }
    }
}
