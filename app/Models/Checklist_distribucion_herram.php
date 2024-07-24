<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist_distribucion_herram extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribucion_id',
        'llanta_emergencia',
        'hidraulica',
        'cinturon_seguridad',
        'extintor',
        'velocimetro',
        'traba_llantas',
        'cono_seguridad',
        'linterna_emergencia',
        'martillo_emergencia',
    ];
}
