<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist_distribucion_luce extends Model
{
    use HasFactory;

    protected $fillable = [
     'distribucion_id',
     'luces_baja',
     'neblinero',
     'direccional_derecho',
     'direccional_izquierdo',
     'luces_parqueo',
     'luces_freno',
     'luces_reflectivo',
     'faro_derecho',
     'faro_izquierdo',
    ];
}
