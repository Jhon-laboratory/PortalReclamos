<?php

namespace App\Http\Livewire\Maquila;

use App\Models\Cabecera;
use App\Models\Client;
use App\Models\Supplier;
use App\Models\Tarifario;
use Livewire\Component;

class TrabajoPorhoraOrden extends Component
{
    public $clientes;
    public $Proveedor;
    public $Proveedores;
    public $actividad;
    public $actividades;
    public $Asignacion;
    public $orden_trabajo;
    public $fecha;
    public $codigos;
    public $otcliente;
    public $cliente;
    public $cabezaTrabajoxhora;

    protected $rules = [
        'orden_trabajo' => 'required',
        'cliente' => 'required',
        'fecha' => 'required',
        'codigos' => 'required',
        'otcliente' => 'nullable',
        // 'Proveedores' => 'required',
        'actividad' => 'required'
    ];

    public function GuardarCabecera()
    {
        $validacion = $this->validate();

        $this->cabezaTrabajoxhora = Cabecera::create([
        'codigo' => $validacion['orden_trabajo'],
        'picking' => $validacion['codigos'],
        'client_id' => $validacion['cliente'],
        'fecha' => $validacion['fecha'],
        'solicitud' => 'Trabajo x hora',
        'estado' => 1,
        'otcliente' => $validacion['otcliente']
    ]);
    foreach ($this->Proveedores as $key => $value) {
        $this->cabezaTrabajoxhora->Suppliers()->attach($value);
      }

      foreach ($this->actividad as $key => $values) {
        $this->cabezaTrabajoxhora->Tarifarios()->attach($values);
      }

      $this->emit('mensaje', 'Se a registrado exitosamente');

    }

    public function mount()
    {
      $this->clientes = Client::where('estado', 1)->get();
      $this->Proveedor = Supplier::all();
      $this->actividades = Tarifario::where('servicio_maquila_id', 9)->where('estado', 1)->get();
    }

    public function render()
    {
        return view('livewire.maquila.trabajo-porhora-orden');

        $this->dispatchBrowserEvent('initSelect1');
    }
}
