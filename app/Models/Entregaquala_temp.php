<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entregaquala_temp extends Model
{
    use HasFactory;

    protected $fillable = [
    'cabecera_id',
    'producione_id',
    'cantidad'
    ];

    function Producciones()
    {
        return $this->belongsTo(Produccione::class);
    }

}
