<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist_distribucion_sonido extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribucion_id',
        'bocina',
        'retro'
    ];
}
