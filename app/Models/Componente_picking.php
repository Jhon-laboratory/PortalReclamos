<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Componente_picking extends Model
{
    use HasFactory;


    function Supplier()
    {
      return $this->belongsToMany(Supplier::class);
    }
}
