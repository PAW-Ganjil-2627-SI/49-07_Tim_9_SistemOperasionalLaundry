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
        'mesin_id',
    ];
    public function mesin() {
        return $this->belongsTo(Mesin::class,'mesin_id','id_mesin');

    }
}