<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    use HasFactory;

    protected $table = 'bahans';

    protected $fillable = [
        'kategori',
        'merek_bahan',
        'jumlah_stok',
        'satuan',
        'layanan_id'
    ];

    public function layanan()
    {
        return $this->hasMany(Bahan::class);
    }
}