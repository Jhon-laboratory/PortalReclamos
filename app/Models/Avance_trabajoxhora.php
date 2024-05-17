<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avance_trabajoxhora extends Model
{
    use HasFactory;

    protected $fillable = [
        'compomente_picking_id',
        'guia_remicion_id',
        'avances',
        'fecha',
    ];
}
