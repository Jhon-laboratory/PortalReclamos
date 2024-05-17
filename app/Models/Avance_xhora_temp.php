<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avance_xhora_temp extends Model
{
    use HasFactory;

    protected $fillable = [
        'cabecera_id',
        'compomente_picking_id',
        'user_id',
        'avance_cantidad',
        'fecha',
        ];

    public function Componente_infor()
    {
        return $this->belongsTo(Compomente_picking::class, 'compomente_picking_id');
    }
}
