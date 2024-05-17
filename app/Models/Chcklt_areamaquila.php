<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chcklt_areamaquila extends Model
{
    use HasFactory;

    protected $fillable =[
        'info_checklist_id',
        'seco_frio_id',
        'pasillo_id',
        'zmla1',
        'zmlao1',
        'zmla2',
        'zmlao2',
        'zmla3',
        'zmlao3',
        'zmla4',
        'zmlao4',
        'zmla5',
        'zmlao5',
        'zmla6',
        'zmlao6',
        'zmla7',
        'zmlao7',
        'zmla8',
        'zmlao8',
    ];

    function Pasillos()
    {
        return $this->belongsTo(Pasillo::class, 'pasillo_id');
    }
}
