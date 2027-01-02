<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanans';

    protected $fillable = [
        'nama_layanan',
        'harga',
        'satuan',
        'estimasi_waktu',
        'deskripsi',
    ];

    public function bahans()
    {
        return $this->hasMany(Bahan::class);
    }
}