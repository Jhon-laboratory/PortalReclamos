<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maquila_novedades extends Model
{
    use HasFactory;

    protected $fillable = [
        'cabecera_id',
        'programacione_id',
        'sku',
        'cantidad',
        'caj_uni',
        'estado',
        'observacion',
        'imagen',
        'guia_remicion_id'
    ];

    function ProgramacionNovedades()
    {
        return $this->hasOne(Programacione::class, 'id', 'programacione_id');
    }

    function GuiasMaquila()
    {
      return $this->hasOne(Guia_remicion::class,'id', 'guia_remicion_id');
    }
}
