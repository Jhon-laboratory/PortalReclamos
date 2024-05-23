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

    public function Guias()
    {
      return $this->belongsTo(Guia_remicion::class, 'guia_remicion_id');
    }

    public function ComponentedeAvances()
    {
      return $this->belongsTo(Compomente_picking::class, 'compomente_picking_id');
    }
}
