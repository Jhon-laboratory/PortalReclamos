<?php

namespace App\Http\Livewire\Maquila;

use GuzzleHttp\Client;
use Livewire\Component;
use App\Models\Cabecera;
use App\Models\Produccione;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificacionConfirmacionMaquila;
use App\Models\Compomente_picking;
use App\Models\Entregaquala_temp;
use Illuminate\Support\Arr;

class GuiaMaquilas extends Component
{
    use WithFileUploads;

    public $Inf;
    public $Api;
    public $avance;

    function mount($id)
    {
        $this->Inf = Cabecera::find(decrypt($id));

       if ($this->Inf->solicitud == "Trabajo x hora") {
        $clients = new Client();

        $url = "https://jorgemaquilawebapitst.azurewebsites.net/api/orders/RANSA_TST_RANSA_TST_SCE_PRD_0_wmwhse3/order/{$this->Inf->Picking}";

        $opciones = [
            'headers' => [
                'Content-Type' => 'application/json',
                'x-api-key' =>  '41852176-1698-4410-975b-c824775ffc11', // Ajusta según tus necesidades
            ],
        ];

        $respuesta = $clients->request('GET', $url, $opciones);
        $datosRespuesta = $respuesta->getBody()->getContents();
        $api1 = json_decode($datosRespuesta, true);
        $this->Api = $api1['ordersDetails'];
       } else {
        # code...
       }

    }

    function EntregaQuala()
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

         if ($this->Inf->supplier_id = 1) {
            Mail::to('nchango@dprissa.com')->cc('smontenegrot@ransa.net')->send(new NotificacionConfirmacionMaquila($this->Inf->id));
         } else {
            # code...
         }

         $this->emit('mensaje',"Se guardo satisfactoriamente a la base");

         return redirect()->route('adm.Guias.Maquila.index');
    }

    function GuardarComponente()
    {
      foreach ($this->Api as $values) {
        foreach ($values['lots'] as $key) {
          $fecha = $key['value'];
        }
       $Componente = Compomente_picking::create([
        'cabecera_id' => $this->Inf->id,
        'sku' => $values['sku'],
        'descripcion' => $values['description'],
        'cantidad' => $values['totalQuantity'],
        'empaque' => $values['measure'],
        'fecha_vencimiento' => $fecha,
       ]);
      }
      $guias = DB::table('guia_remicions')
      ->where('cabecera_id', $this->Inf->id)
      ->update(['user_id' => auth()->user()->id,
       'estado' => 2 ]);

      $this->emit('mensaje',"Se guardo satisfactoriamente a la base");

      if ($this->Inf->supplier_id = 1) {
      Mail::to('nchango@dprissa.com')->cc(['smontenegrot@ransa.net', 'EGananR@ransa.net'])->send(new NotificacionConfirmacionMaquila($this->Inf->id));
      }else {
        # code...
      }
       return redirect()->route('adm.Guias.Maquila.index');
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

       // correos Automaticos de proveedor
      foreach ($this->Inf->Proveedores->users as $correo) {
        $correos = $correo->email;
      }
    // correos Automaticos de Operacion
       foreach ($this->Inf->Clientes->employees as $Responsables) {
         $Operacion = $Responsables->users;
         foreach ($Operacion as $usuarios) {
            $CorreOperacion[] = $usuarios->email;
         }
       }

       $array = [$CorreOperacion, "OcortezH@ransa.net"];

      $correoCopia = Arr::flatten($array);

        Mail::to([$correos])->cc($correoCopia)->send(new NotificacionConfirmacionMaquila($this->Inf->id));

       return redirect()->route('adm.Guias.Maquila.index');
    }

    public function render()
    {
        return view('livewire.maquila.guia-maquilas');
    }
}
