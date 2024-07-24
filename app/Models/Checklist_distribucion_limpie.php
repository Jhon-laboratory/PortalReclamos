<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist_distribucion_limpie extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribucion_id',
        'techo_lavado',
        'carpa_lavado',
        'furgon_sinbasura',
        'interior_cabina',
        'interior_cabina_orden',
    ];
}
