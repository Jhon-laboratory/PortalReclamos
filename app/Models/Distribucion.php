<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Distribucion extends Model
{
    use HasFactory;

    protected $fillable = [
        // 'fecha',
        'warehouse_id',
        'tipo_check',
        'tipo_flota',
        'checklist_placa_id',
        'employee_id',
        'km',
        'parabrisa',
        'Retrovisor_derecho',
        'Retrovisor_izquierdo',
        'puntoCiego_derecho',
        'puntoCiego_izquierdo',
        'limpiaparabrisa',
        'caja_fuerte',
        'estado'
    ];

    public function Empleado()
    {
       return $this->belongsTo(Employee::class, 'employee_id');
    }

    //  public function Emplee()
    //  {
    //     DB::table('distribucion as d')
    //     ->join('employees as e','d.employee_id', '=', 'e.id')
    //     ->select(['e.name',' ','e.lastname'], 'as', 'Nombres' )
    //     ->where('e.id', 'employee_id')->get();
    //  }

    public function Almacen()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function Placa()
    {
     return $this->belongsTo(Checklist_placa::class, 'checklist_placa_id');
    }

    public function checklistLuces()
    {
        return $this->hasOne(Checklist_distribucion_luce::class, 'distribucion_id');
    }

    public function checklistAutomotores()
    {
        return $this->hasOne(Checklist_distribucion_auto::class, 'distribucion_id');
    }

    public function checklistSonido()
    {
        return $this->hasOne(Checklist_distribucion_sonido::class, 'distribucion_id');
    }

    public function checklistHerramienta()
    {
        return $this->hasOne(Checklist_distribucion_herram::class, 'distribucion_id');
    }

    public function checklistLimpieza()
    {
        return $this->hasOne(Checklist_distribucion_limpie::class, 'distribucion_id');
    }

    public function checklistauxiliar()
    {
        return $this->hasOne(Checklist_distribucion_auxil::class, 'distribucion_id');
    }
}
