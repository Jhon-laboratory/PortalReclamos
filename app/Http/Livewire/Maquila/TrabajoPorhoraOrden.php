<?php

namespace App\Http\Livewire\Maquila;

use console;
use App\Models\Client;
use Livewire\Component;
use App\Models\Cabecera;
use App\Models\Supplier;
use App\Models\Tarifario;
use App\Models\Paso_a_paso;
use Illuminate\Http\Request;
use App\Models\Guia_remicion;
use Livewire\WithFileUploads;
use App\Mail\NotificacionMaquila;
use GuzzleHttp\Client AS Clientes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificacionClienteMaquila;
use App\Mail\NotificacionOperacionMaquila;

class TrabajoPorhoraOrden extends Component
{
    use WithFileUploads;

    public $clientes;
    public $Proveedor;
    public $Proveedores;
    public $actividad;
    public $actividades;
    public $Asignacion;
    public $orden_trabajo;
    public $foreo;
    public $fecha;
    public $codigos;
    public $otcliente;
    public $cliente;
    public $cabezaTrabajoxhora;
    public $Componentes;
    public $guardarproceso;
    public $descrip;
    public $Imagenes;
    public $guia;

    protected $rules = [
        'orden_trabajo' => 'required',
        'cliente' => 'required',
        'fecha' => 'required',
        'otcliente' => 'nullable',
        'Proveedores' => 'required',
        'actividad' => 'required'
    ];

     function GuardarCabecera()
    {
        $validacion = $this->validate();

        if (count($this->Proveedores) > 1) {

        for ($i=0; $i < count($this->Proveedores) ; $i++) {
        $proveedo = $this->Proveedores[$i];

        $this->cabezaTrabajoxhora = Cabecera::create([
        'codigo' => $this->orden_trabajo,
        'client_id' => $this->cliente,
        'fecha' => $this->fecha,
        'supplier_id' => $proveedo,
        'solicitud' => 'Trabajo x hora',
        'estado' => 1,
        'otcliente' => $this->otcliente
    ]);

      foreach ($this->actividad as $key => $values) {
        $this->cabezaTrabajoxhora->Tarifarios()->attach($values);
      }
      $validarCampo = $this->validate([
        'descrip' => 'required',
        'Imagenes' => ['nullable','max:3024','image','mimes:jpeg,png,jpg']
    ]);

    if (!is_null($this->Imagenes)) {
        $Imagenes = $this->Imagenes->store('public/PasoapasoTrabajoxhora');
        $validarCampo['Imagenes'] = str_replace('public/PasoapasoTrabajoxhora/',' ', $Imagenes);
        }

    $this->guardarproceso = Paso_a_paso::create([
     'cabecera_id' => $this->cabezaTrabajoxhora->id,
     'descripcion' => $validarCampo['descrip'],
     'imagen' => $validarCampo['Imagenes']
    ]);

    $this->guia = Guia_remicion::generateUniqueGuia(8);
    $datosguias = Guia_remicion::create([
    'cabecera_id' => $this->cabezaTrabajoxhora->id,
    'n_guia' => $this->guia,
    'estado' => 1,
   ]);

    $hgs = DB::table('cabeceras')
   ->where('id', $this->cabezaTrabajoxhora->id)
   ->update(['estado' => 2]);


   $cliente = new Clientes();

   $consulta = Cabecera::find($this->cabezaTrabajoxhora->id);

   $url = "https://jorgemaquilawebapitst.azurewebsites.net/api/orders/RANSA_TST_RANSA_TST_SCE_PRD_0_wmwhse3/newMaquila";

   $opciones = [
      'headers' => [
          'Content-Type' => 'application/json',
          'x-api-key' =>  '41852176-1698-4410-975b-c824775ffc11', // Ajusta según tus necesidades
      ],
  ];

  $opciones['body'] = json_encode([
      'id' => $consulta->id,
      'OT' => $consulta->codigo,
      'Cliente' => $consulta->Clientes->social_reason,
      'Proveedor' => $consulta->Proveedores->social_reason,
      'otcliente' => $consulta->otcliente,
      'solicitud' => $consulta->solicitud,
      'fecha'  => $consulta->fecha,
      'Guias' => $consulta->GuiaMaquilas->n_guia
  ]);
  try {
    $respuesta = $cliente->request('POST', $url, $opciones);
     $datosRespuesta = $respuesta->getBody()->getContents();
     $api1 = json_decode($datosRespuesta, true);

    // Proceso de guardar.
    $guardarDatos = DB::table('cabeceras')->where('id', $consulta->id)->update(['Picking' => $api1['orderkey']]);

    // Mostrar mensaje de éxito, redirigir o realizar otras acciones
} catch (\Exception $e) {
    // Maneja el POST fallido:7
    return response()->json(['error' => $e->getMessage()], 500);
}

//    $consulta = Cabecera::find($this->cabezaTrabajoxhora->id);
      switch ($consulta->Proveedores->social_reason) {
       case 'DPRISSA':
           Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionClienteMaquila($this->cabezaTrabajoxhora->id));
           Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionOperacionMaquila($this->cabezaTrabajoxhora->id));
           Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionMaquila($this->cabezaTrabajoxhora->id));
           break;
           case 'SERYPROC':
           Mail::to('stevenmontorres96@gmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionClienteMaquila($this->cabezaTrabajoxhora->id));
           Mail::to('stevenmontorres96@gmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionOperacionMaquila($this->cabezaTrabajoxhora->id));
           Mail::to('stevenmontorres96@gmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionMaquila($this->cabezaTrabajoxhora->id));
               break;
       default:

           break;
      }

    }

    }else{

        $this->cabezaTrabajoxhora = Cabecera::create([
            'codigo' => $validacion['orden_trabajo'],
            'client_id' => $validacion['cliente'],
            'fecha' => $validacion['fecha'],
            'supplier_id' => $validacion['Proveedores'][0],
            'solicitud' => 'Trabajo x hora',
            'estado' => 1,
            'otcliente' => $validacion['otcliente']
        ]);

        foreach ($this->actividad as $key => $values) {
            $this->cabezaTrabajoxhora->Tarifarios()->attach($values);
          }


        $validarCampo = $this->validate([
            'descrip' => 'required',
            'Imagenes' => ['nullable','max:3024','image','mimes:jpeg,png,jpg']
        ]);

        if (!is_null($this->Imagenes)) {
            $Imagenes = $this->Imagenes->store('public/PasoapasoTrabajoxhora');
            $validarCampo['Imagenes'] = str_replace('public/PasoapasoTrabajoxhora/',' ', $Imagenes);
            }

        $this->guardarproceso = Paso_a_paso::create([
         'cabecera_id' => $this->cabezaTrabajoxhora->id,
         'descripcion' => $validarCampo['descrip'],
         'imagen' => $validarCampo['Imagenes']
        ]);

        $this->guia = Guia_remicion::generateUniqueGuia(8);
        $datosguias = Guia_remicion::create([
        'cabecera_id' => $this->cabezaTrabajoxhora->id,
        'n_guia' => $this->guia,
        'estado' => 1,
       ]);

        $hgs = DB::table('cabeceras')
       ->where('id', $this->cabezaTrabajoxhora->id)
       ->update(['estado' => 2]);

       $cliente = new Clientes();

       $consulta = Cabecera::find($this->cabezaTrabajoxhora->id);

       $url = "https://jorgemaquilawebapitst.azurewebsites.net/api/orders/RANSA_TST_RANSA_TST_SCE_PRD_0_wmwhse3/newMaquila";

       $opciones = [
          'headers' => [
              'Content-Type' => 'application/json',
              'x-api-key' =>  '41852176-1698-4410-975b-c824775ffc11', // Ajusta según tus necesidades
          ],
      ];

      $opciones['body'] = json_encode([
          'id' => $consulta->id,
          'OT' => $consulta->codigo,
          'Cliente' => $consulta->Clientes->social_reason,
          'Proveedor' => $consulta->Proveedores->social_reason,
          'otcliente' => $consulta->otcliente,
          'solicitud' => $consulta->solicitud,
          'fecha'  => $consulta->fecha,
          'Guias' => $consulta->GuiaMaquilas->n_guia
      ]);
      try {
        $respuesta = $cliente->request('POST', $url, $opciones);
         $datosRespuesta = $respuesta->getBody()->getContents();
         $api1 = json_decode($datosRespuesta, true);
        // Proceso de guardar.
        $guardarDatos = DB::table('cabeceras')->where('id', $consulta->id)->update(['Picking' => $api1['orderKey']]);

        // Mostrar mensaje de éxito, redirigir o realizar otras acciones
    } catch (\Exception $e) {
        // Maneja el POST fallido:7
        return response()->json(['error' => $e->getMessage()], 500);
    }

          switch ($consulta->Proveedores->social_reason) {
           case 'DPRISSA':
               Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionClienteMaquila($this->cabezaTrabajoxhora->id));
               Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionOperacionMaquila($this->cabezaTrabajoxhora->id));
               Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionMaquila($this->cabezaTrabajoxhora->id));
               break;
               case 'SERYPROC':
               Mail::to('stevenmontorres96@gmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionClienteMaquila($this->cabezaTrabajoxhora->id));
               Mail::to('stevenmontorres96@gmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionOperacionMaquila($this->cabezaTrabajoxhora->id));
               Mail::to('stevenmontorres96@gmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionMaquila($this->cabezaTrabajoxhora->id));
                   break;
           default:

               break;
          }

    }

      $this->emit('mensaje', 'Se a registrado exitosamente y se enviado Correctamente');

      return redirect()->route('adm.orden.trabajoPorHora');

    }

     public function PickingComponente($id)
     {
         $value = array_values($this->Asignacion);
        $datos = [
            'componente_picking_id' => $id,
            'supplier_id' => $value[0],
            ];

        $Componente_pickings = DB::table('componente_supplier')->insert($datos);

        $this->emit('mensaje', 'Se a registrado exitosamente');

     }


    public function updatedcabezaTrabajoxhora($id)
    {
    // $this->Componentes = Componente_picking::where('cabecera_id', $id)->get();
    }

    public function mount()
    {
      $this->clientes = Client::where('estado', 1)->get();
      $this->Proveedor = Supplier::all();
      $this->actividades = Tarifario::where('servicio_maquila_id', 2)->where('estado', 1)->get();
    }

    public function EnviarSolicitud()
    {
        $this->guia = Guia_remicion::generateUniqueGuia(8);
        $datosguias = Guia_remicion::create([
        'cabecera_id' => $this->cabezaTrabajoxhora->id,
        'n_guia' => $this->guia,
        'estado' => 1,
       ]);

        $hgs = DB::table('cabeceras')
       ->where('id', $this->cabezaTrabajoxhora->id)
       ->update(['estado' => 2]);

       $cliente = new Clientes();

       $consulta = Cabecera::find($this->cabezaTrabajoxhora->id);

       $url = "https://jorgemaquilawebapitst.azurewebsites.net/api/orders/RANSA_TST_RANSA_TST_SCE_PRD_0_wmwhse3/newMaquila";

       $opciones = [
          'headers' => [
              'Content-Type' => 'application/json',
              'x-api-key' =>  '41852176-1698-4410-975b-c824775ffc11', // Ajusta según tus necesidades
          ],
      ];

      $opciones['body'] = json_encode([
          'id' => $consulta->id,
          'OT' => $consulta->codigo,
          'Cliente' => $consulta->Clientes->social_reason,
          'Proveedor' => $consulta->Proveedores->social_reason,
          'otcliente' => $consulta->otcliente,
          'solicitud' => $consulta->solicitud,
          'fecha'  => $consulta->fecha,
          'Guias' => $consulta->GuiaMaquilas->n_guia
      ]);
      try {
        $respuesta = $cliente->request('POST', $url, $opciones);
         $datosRespuesta = $respuesta->getBody()->getContents();
         $api1 = json_decode($datosRespuesta, true);

        // Proceso de guardar.
        $guardarDatos = DB::table('cabeceras')->where('id', $consulta->id)->update(['Picking' => $api1['orderkey']]);

        // Mostrar mensaje de éxito, redirigir o realizar otras acciones
    } catch (\Exception $e) {
        // Maneja el POST fallido:7
        return response()->json(['error' => $e->getMessage()], 500);
    }

       switch ($consulta->Proveedores->social_reason) {
        case 'DPRISSA':
            Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionClienteMaquila($this->cabezaTrabajoxhora->id));
            Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionOperacionMaquila($this->cabezaTrabajoxhora->id));
            Mail::to('stevemontenegro_9@hotmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionMaquila($this->cabezaTrabajoxhora->id));
            break;
            case 'SERYPROC':
            Mail::to('stevenmontorres96@gmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionClienteMaquila($this->cabezaTrabajoxhora->id));
            Mail::to('stevenmontorres96@gmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionOperacionMaquila($this->cabezaTrabajoxhora->id));
            Mail::to('stevenmontorres96@gmail.com')->cc('smontenegrot@ransa.net')->send(new NotificacionMaquila($this->cabezaTrabajoxhora->id));
                break;
        default:

            break;
       }



       $this->emit('alert', 'Enviado Satisfactoriamente');

        return redirect()->route('adm.orden.trabajoPorHora');
    }

    public function render()
    {
        // if (isset($this->cabezaTrabajoxhora->id)) {
        //   dd($this->cabezaTrabajoxhora->id);
        //   $this->Componentes = Componente_picking::where('cabecera_id', $this->cabezaTrabajoxhora->id)->get();
        //   dd($this->Componentes);
        // } else {
        //   $this->foreo = Cabecera::where('estado', 1)->where('solicitud', 'Trabajo x hora')->get();
        //   $this->cabezaTrabajoxhora = Cabecera::find($this->cabezaTrabajoxhora);
        // }


        // $this->dispatchBrowserEvent('initSelect1');
        return view('livewire.maquila.trabajo-porhora-orden');
    }
}
