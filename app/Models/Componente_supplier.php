<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Componente_supplier extends Model
{
    use HasFactory;

    protected $fillable =[
     'componente_picking_id',
     'supplier_id'
    ];
}
