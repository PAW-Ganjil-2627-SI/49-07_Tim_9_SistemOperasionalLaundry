<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';
    public $timestamps = false;

    protected $fillable = [
        'nama_pelanggan',
        'nomor_hp',
        'alamat_lengkap',
        'jenis_paket',
        'bahan_pembersih',
        'kuantitas',
        'layanan_id',
    ];

    public function bahan(){
        return $this->belongsTo(Bahan::class, 'bahan_id');
    }
}