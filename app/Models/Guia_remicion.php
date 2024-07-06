<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class Guia_remicion extends Model
{
    use HasFactory;

    protected $fillable =[
        'cabecera_id',
        'n_guia',
        'user_id',
        'user_id_confirmar',
        'cantidad',
        'observacion',
        'estado',
        'client_id'
    ];

    public static function generateUniqueGuia($length)
{
    // Ensure length is a positive integer
    if (!is_int($length) || $length <= 0) {
        throw new InvalidArgumentException('La longitud del código debe ser un número entero positivo.');
    }

    // Start with an initial base number (adjust as needed)
    $baseNumber = 10000; // Example: Start with 10,000
    $guia = 'GR-';
    do {
        // Increment the base number for uniqueness
        $baseNumber++;

        // Convert to string and pad with leading zeros if necessary
        $numero = str_pad((string) $baseNumber, $length, '0', STR_PAD_LEFT);

        $guia = "GR-" . $numero;

        // Check for uniqueness in the database using a query scope or custom logic
        $exists = Guia_remicion::where('n_guia', $guia)->exists();
    } while ($exists);

    return $guia;
}

    function Cabecera()
    {
        return $this->belongsTo(Cabecera::class);
    }

    // function AvancesEntrega()
    // {
    //     return $this->hasOne();
    // }

    function UsuarioFirma()
    {
        return $this->hasOne(User::class,'id','user_id');
    }

    function confirmafirma()
    {
        return $this->hasOne(User::class,'id','user_id_confirmar');
    }

    function Avances_Maquila()
    {
        return $this->hasMany(Avance_produccione::class, 'guia_remicion_id');
    }

    function xhoras_avances()
    {
       return $this->hasMany(Avance_trabajoxhora::class, 'guia_remicion_id');
    }

    function Trabajoxhora_avances()
    {
       return $this->hasMany(Avance_trabajoxhora::class,'id','guia_remicion_id');
    }

    function ReposicionesNovedades()
    {
        return $this->hasMany(Maquila_novedades::class, 'guia_remicion_id');
    }

}
