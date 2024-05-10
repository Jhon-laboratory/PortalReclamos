<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sede extends Model
{
    use HasFactory;


    function cuidad()
    {
       return $this->belongsTo(City::class,'city_id');
    }
}
