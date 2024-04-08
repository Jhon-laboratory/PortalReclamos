<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chcklt_cuartobateria extends Model
{
    use HasFactory;

    protected $fillable =[
        'info_checklist_id',
        'seco_frio_id',
        'pasillo_id',
        'cbbs1',
        'cbbso1',
        'cbbs2',
        'cbbso2',
        'cbbs3',
        'cbbso3',
        'cbbs4',
        'cbbso4',
        'cbbs5',
        'cbbso5',
        'cbbs6',
        'cbbso6',
        'cbbs7',
        'cbbso7',
        'cbbs8',
        'cbbso8',
        'cbbs9',
        'cbbso9',
        'cbbs10',
        'cbbso10',
        'cbbs11',
        'cbbso11',
        'cbbs12',
        'cbbso12',
        'cbbs13',
        'cbbso13',
    ];

    function Pasillos()
    {
        return $this->belongsTo(Pasillo::class, 'pasillo_id');
    }
}
