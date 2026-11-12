<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesin extends Model
{
    protected $table = 'mesin';

    protected $primaryKey = 'id_mesin';

    public $timestamps = false;

    protected $fillable = [
        'jenis_mesin',
        'merek',
        'kapasitas_kg',
        'status_operasional',
    ];
}