<?php

namespace App\Http\Livewire\Maquila;

use App\Mail\NotificacionConfirmacionMaquila;
use App\Models\Cabecera;
use App\Models\Entregaquala_temp;
use App\Models\Produccione;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class GuiaMaquilas extends Component
{
    public $Inf;
    public $avance;

    function mount($id)
    {
        $this->Inf = Cabecera::find(decrypt($id));
    }

    function Quala()
    {
      $valor  = array_values($this->avance);
      $valor1 = array_keys($this->avance);

      for ($i=0; $i <count($this->avance) ; $i++) {
         $id = $valor1[$i];
         $cantidad = $valor[$i];
       $guardar = Entregaquala_temp::create([
         'cabecera_id' => $this->Inf->id,
         'producione_id' => $id,
         'cantidad' => $cantidad
       ]);
     }

     $tablatemple = Entregaquala_temp::where('cabecera_id', $this->Inf->id)->get();

     foreach ($tablatemple as $temporal) {
        $ids = $temporal->producione_id;
        $cantidades = $temporal->cantidad;

    //   $valor_objetivo = ;
      if (!empty(Produccione::find($ids)->cantidad)) {
        $valor_objetivo = Produccione::find($ids)->cantidad + $cantidades;
      } else {
        $valor_objetivo = $cantidades;
      }

      $valor_tabla = Produccione::find($ids)
      ->update(['cantidad' => $valor_objetivo]);
    }
      $eliminar = DB::table('entregaquala_temps')->where('cabecera_id', $this->Inf->id)->delete();

      $guias = DB::table('guia_remicions')
       ->where('cabecera_id', $this->Inf->id)
       ->update(['user_id' => auth()->user()->id,
       'estado' => 2]);

       Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionConfirmacionMaquila($this->Inf->id));

       return redirect()->route('adm.Guias.Maquila.index');

      $this->emit('mensaje',"Se guardo satisfactoriamente a la base");
    // if (condition) {
    //     # code...
    // }

    }

    function saveSignature()
    {

       $guias = DB::table('guia_remicions')
       ->where('cabecera_id', $this->Inf->id)
       ->update(['user_id' => auth()->user()->id,
        'estado' => 2 ]);

        // $cabecera = DB::table('cabeceras')
        // ->where('id', $this->Inf->id)
        // ->update(['estado' => 3]);

       $this->emit('mensaje', 'Guardado Correctamente');

        switch ($this->Inf->Proveedores->social_reason) {
            case 'DPRISSA':
            Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionConfirmacionMaquila($this->Inf->id));
                break;
            case 'SERYPROC':
            Mail::to('stevenmontorres96@gmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionConfirmacionMaquila($this->Inf->id));
                break;
            default:
                # code...
                break;
        }

       return redirect()->route('adm.Guias.Maquila.index');
    }

    public function render()
    {
        return view('livewire.maquila.guia-maquilas');
    }
}
