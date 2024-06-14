<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Correo_cliente extends Model
{
    use HasFactory;

    protected $fillable =[
        'client_id',
        'supplier_id',
        'email',
        'email_copia'
    ];

    public function Cliente()
    {
      return $this->hasOne(Client::class, 'id', 'client_id');
    }

    public function Proveedores()
    {
        return $this->hasOne(Supplier::class, 'id', 'supplier_id');
    }

    function Clientes()
    {
     return $this->hasMany(Client::class, 'client_id');
    }
}
