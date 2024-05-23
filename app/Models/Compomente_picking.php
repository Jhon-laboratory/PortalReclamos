<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compomente_picking extends Model
{
    use HasFactory;

    protected $fillable =[
      'cabecera_id',
      'sku',
      'descripcion',
      'cantidad',
      'empaque',
      'fecha_vencimiento'
    ];

    function Cabecera()
    {
     return $this->belongsTo(Cabecera::class, 'cabecera_id');
    }

    public function Tarifarios()
    {
        return $this->belongsToMany(Tarifario::class);
    }

    public function Avances_Trabajoxhora()
    {
        return $this->hasMany(Avance_trabajoxhora::class, 'compomente_picking_id');
    }

    public function Avnaces()
    {
        return $this->belongsToMany(Avance_trabajoxhora::class);
    }
}
