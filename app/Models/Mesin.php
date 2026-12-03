<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesin extends Model
{
    public $timestamps = false;
    protected $table = 'mesin';

    protected $primaryKey = 'id_mesin';

    protected $fillable = [
        'jenis_mesin',
        'merek',
        'kapasitas_kg',
        'status_operasional',
    ];
}