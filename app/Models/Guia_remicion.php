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
    ];

    // public static function generate_unique_guia($length)
    // {
    //     $characters = '0123456789aqwertyuiopsdfghjklzxcvbnmQWERTYUIOPASDFGHJKLZXCVBNM';

    //     $guia = 'GR-';
    //     for ($i = 2; $i < $length; $i++) {
    //         $guia .= $characters[rand(0, strlen($characters) - 1)];
    //     }
    //     $Verificar = Guia_remicion::where('n_guia', $guia)->first();
    //   if ($Verificar) {
    //       return self::generate_unique_guia(5);
    //   } else {
    //       return $guia;
    //   }

    // }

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

    function Cabeceras()
    {
        return $this->belongsToMany(Cabecera::class, 'cabecera_id');
    }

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

}
