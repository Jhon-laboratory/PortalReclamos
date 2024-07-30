<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist_placa extends Model
{
    use HasFactory;

    protected $fillable =[
        'employee_id',
        'warehouse_id',
        'name',
        'estado'
    ];
}
