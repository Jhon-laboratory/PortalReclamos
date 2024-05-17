<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avance_maquila_temp extends Model
{
    use HasFactory;

    protected $fillable = [
    'cabecera_id',
    'user_id',
    'programacion_id',
    'avance_cantidad',
    'empaque',
    'fecha_vencimiento',
    ];

    function Avanceactividad()
    {
        return $this->hasOne(Programacione::class, 'id', 'programacion_id');
    }
}
