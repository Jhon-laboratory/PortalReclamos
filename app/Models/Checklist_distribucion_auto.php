<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist_distribucion_auto extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribucion_id',
        'frenos',
        'freno_emergente',
        'liquido_freno',
        'aceite_motor',
        'liquido_refrigerante',
        'balloneta',
    ];
}

