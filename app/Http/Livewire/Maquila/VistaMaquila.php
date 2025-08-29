<?php

namespace App\Http\Livewire\Maquila;

use Livewire\Component;
use App\Models\Cabecera;
use App\Models\Tarifario;
use Illuminate\Support\Str;
use App\Models\Guia_remicion;
use Livewire\WithFileUploads;
use App\Models\Maquila_muestreo;
use App\Mail\NotificacionMaquila;
use App\Models\Avance_xhora_temp;
use App\Models\Maquila_novedades;
use App\Models\Avance_produccione;
use App\Models\Compomente_picking;
use GuzzleHttp\Client AS Clientes;
use Illuminate\Support\Facades\DB;
use App\Models\Avance_maquila_temp;
use App\Models\Avance_trabajoxhora;
use Illuminate\Support\Facades\Mail;
use Intervention\Image\Facades\Image;
use App\Mail\NotificacionGuiasAvances;
use App\Models\Maquila_producctividade;
use App\Mail\NotificacionInformeClienteMaquila;
use Illuminate\Support\Arr;

class VistaMaquila extends Component
{
    use WithFileUploads;

    public $Avances = [
        [
         'cantidades' => '',
         'cjun' => '',
         'fecha' => '',
         ]
    ];

    // public $Novedades = [
    //     [
    //         'Sku' => '',
    //         'canti' => '',
    //         'empaque' => '',
    //         'estado' => '',
    //         'observacion' => '',
    //         'imagenes' => '',
    //     ]
    // ];

    public $Productividad = [
        [
            'hora_Inicio' => '',
            'personas1' => '',
            'avance2' => '',
            'Hora_fin' => '',
        ]
    ];

    public $guias;
    public $datosguias;
    public $Programacion;
    public $Sku;
    public $canti;
    public $empaque;
    public $estado;
    public $observacion;
    public $imagenes;
    public $imagenkey;
    public $total;
    public $ValorPrevio;
    public $Actividades;
    public $actividadRealizada;
    public $Skus;
    public $Codigos;
    public $ComponenteAvances;
    public $datoavance;
    public $fechas;
    public $avance;
    public $Guardarhoras;
    public $Guardar;
    public $guardarMuestreo;
    public $ids;


    public $Inf;
    public $Avances_id;
    // public $hora_Inicio;
    // public $hora_pausa;
    // public $personas1;
    // public $hora_reinicio;
    // public $Hora_fin;
    // public $personal2;
    // public $avance1;
    // public $avance2;

//    variables de muestreo
    public $empaque1;
    public $cantidad_muestra;
    public $cantidad_aceptada;
    public $empaque2;
    public $cantidad_rechazo;
    public $empaque3;
    public $ObserRechazo;
    public $cantidad_reprocesado;
    public $empaque4;

    // protected $rules = [
    //     'hora_Inicio'=> 'required',
    //     'hora_pausa'=> 'required',
    //     'personas1'=> 'required',
    //     'hora_reinicio'=> 'required',
    //     'Hora_fin'=> 'required',
    //     'personal2'=> 'required',
    //     'avance1'=> 'required',
    //     'avance2'=>  'required',
    // ];

    public function CamposAvances()
    {
        $this->Avances[] =
        [
            'cantidades' => '',
            'cjun' => '',
            'fecha' => '',
        ];
    }

    public function CamposProductividad()
    {
      $this->Productividad[] =
      [
        'hora_Inicio' => '',
        'personas1' => '',
        'avance2' => '',
        'Hora_fin' => '',
      ];
    }

    public function QuitarProductividad($indexs)
    {
        unset($this->Productividad[$indexs]);
    }

    public function QuitarCampos($index)
    {
        unset($this->Avances[$index]);
    }

    public function EliminarCampo($index)
    {
        unset($this->Novedades[$index]);
    }

    // public function CamposNovedad()
    // {
    //    $this->Novedades[]=
    //    [
    //         'Sku' => '',
    //         'canti' => '',
    //         'empaque' => '',
    //         'estado' => '',
    //         'observacion' => '',
    //         'imagenes' => '',
    //    ];
    // }

    public function mount($id)
    {
        $this->ids = $id;
        // $this->Inf = Cabecera::find(decrypt($id));

        $this->actividadRealizada = Tarifario::where('servicio_maquila_id', 9)->where('estado', 1)->get();
    }

    public function updatedSkus($id)
    {
       $this->Codigos = Compomente_picking::where('id', $id)->get();
    }

    public function GuardarAvanceTrabajoxhora()
    {

      $Componente = Compomente_picking::find($this->Codigos[0]->id);

      $filtro = Avance_trabajoxhora::select('fecha', 'compomente_picking_id', 'avances', 'created_at')
      ->where('compomente_picking_id', $this->Codigos[0]->id)
      ->where('fecha', now()->format('Y-m-d'))->get();

        foreach ($filtro as $value) {
            $this->fechas = $value->fecha;
            $this->avance = $value->avances;
     }

      $validarAvance = $this->validate([
        'datoavance' => 'required',
      ]);

      if ($this->fechas == null || now()->format('Y-m-d') <> $this->fechas) {
        $avancexdia = Avance_trabajoxhora::create([
          'cabecera_id' => $this->Inf->id,
          'compomente_picking_id' => $this->Codigos[0]->id,
          'avances' => $validarAvance['datoavance'],
          'fecha' => now(),
        ]);

      }else {
         $valor =  $this->avance;
         $valor1 = $validarAvance['datoavance'];
         $total = $valor + $valor1;
        $AvanceActualizar = DB::table('avance_trabajoxhoras')
        ->where('compomente_picking_id', $this->Codigos[0]->id)
        ->where('fecha', now()->format('Y-m-d'))
        ->update(['avances' => $total]);
      }

      if ($this->Actividades == null) {
        # code...
      } else {
        foreach ($this->Actividades as $key => $value) {
            $Componente->Tarifarios()->attach($value);
          }
      }

      $this->reset('Actividades', 'datoavance', 'Skus');

      $this->emit('mensaje', 'Guardado exitosamente');
    }

    public function GuardarAvance()
    {
        // $this->guias = Guia_remicion::generate_unique_guia(5);
        //  $this->datosguias = Guia_remicion::create([
        //  'cabecera_id' => $this->Inf->id,
        //  'n_guia' => $this->guias,
        //  'estado' => 0,
        // ]);
       if ($this->Programacion == null) {
        $this->emit('Error','Verificar por favor si tiene el check del dia de Programación.');
       } else {
        $Verificacion = Avance_maquila_temp::where('cabecera_id', $this->Inf->id)->where('programacion_id', $this->Programacion)->where('user_id', auth()->user()->id)->get();
        $fecha_vencimiento = null;
        foreach ($Verificacion as $validar) {
            $fecha_vencimiento[] = $validar->fecha_vencimiento;
        }
        foreach ($this->Avances as $fechas) {
            $Avances_fecha[] = $fechas['fecha'];
        }

        // Se valida las fechas de vencimiento para que recorra si hay alguna que coicida si coincide me da 1 si no queda como cero.
        $variable1 = 0;
        for ($i=0; $i <count($Avances_fecha) ; $i++) {
            if ($fecha_vencimiento == null) {
                # code...
            } else {
                for ($x=0; $x <count($fecha_vencimiento) ; $x++) {
                    if ($fecha_vencimiento[$x] == $Avances_fecha[$i]) {
                        $variable1 = 1;
                    } else {

                    }
                }
            }
        }

        if ($variable1 == 1) {
            $this->emit('Error','Verificar por favor esta ingresando un avance con la misma fecha de vencimiento anterior.');
        } else {
        foreach ($this->Avances as $Avance) {
         $this->Guardar = Avance_maquila_temp::create([
            'cabecera_id' => $this->Inf->id,
            'user_id' => auth()->user()->id,
            'programacion_id' => $this->Programacion,
            'empaque' => $Avance['cjun'],
            'avance_cantidad' => $Avance['cantidades'],
            'fecha_vencimiento' => $Avance['fecha'],
         ]);
        }
       $actualizar = DB::table('programaciones')->where('id', $this->Programacion)->update(['datacheck' => now()]);

        $this->emit('mensaje', 'Se Guardo exitosamente');

        // return redirect()->bank();

        }
    }
    }

    public function Eliminar_Anaces($Avances_id)
    {
      DB::table('avance_maquila_temps')->where('id', $Avances_id)->delete();

      $this->emit('mensaje','Se elimino Correctamente');

    //   return redirect()->route('adm.Maquila.Actividad', encrypt($this->Inf->id));
    }

    // public function GuardarAvances()
    // {
    //    $Nguias = Guia_remicion::where('cabecera_id', $this->Inf->id)->whereDate('created_at',  '=' , now()->toDateString())->get();
    //    $this->datosguias = $Nguias[0];

    //     foreach ($this->Avances as $Avance) {
    //         $Guardar = Avance_produccione::create([
    //            'cabecera_id' => $this->Inf->id,
    //            'guia_remicion_id' => $this->datosguias->id,
    //            'programacione_id' => $this->Programacion,
    //            'unidades_caja' => $Avance['cjun'],
    //            'cantidad_avance' => $Avance['cantidades'],
    //            'fecha_vencimiento' => $Avance['fecha'],
    //            // 'lote' => $Avance['lotes']
    //         ]);
    //        }

    //        $this->emit('render()');

    //        $this->emit('mensaje', 'Se Guardo exitosamente');
    // }


    public function GuardarProductividad()
    {
        // $CamposProductividad = $this->validate();
     if ($this->Inf->solicitud == "Trabajo x hora") {
        foreach ($this->Productividad as $Productividads) {
            $this->Guardarhoras = Maquila_producctividade::create([
                'cabecera_id'=> $this->Inf->id,
                // 'programacione_id' => $this->Programacion,
                'hora_inicio' =>$Productividads['hora_Inicio'],
                // 'hora_pausa' =>$Productividads['hora_pausa'],
                'n_persona_1' =>$Productividads['personas1'],
                // 'avance1' => $Productividads['avance1'],
                // 'hora_reinicio' =>$Productividads['hora_reinicio'],
                'hora_fin'=>$Productividads['Hora_fin'],
                // 'n_persona_2' =>$CamposProductividad['personal2'],
                 'avance2' => $Productividads['avance2'],
            ]);
        }

            $this->emit('mensaje', 'Se Guardo exitosamente');

            // return redirect()->bank();

     } else {

      if ($this->Programacion == null) {
        $this->emit('Error','Verificar por favor si tiene el check del dia de Programación.');
      } else {
        foreach ($this->Productividad as $Productividads) {
        $this->Guardarhoras = Maquila_producctividade::create([
            'cabecera_id'=> $this->Inf->id,
            'programacione_id' => $this->Programacion,
            'hora_inicio' =>$Productividads['hora_Inicio'],
            // 'hora_pausa' =>$Productividads['hora_pausa'],
            'n_persona_1' =>$Productividads['personas1'],
            // 'avance1' => $Productividads['avance1'],
            // 'hora_reinicio' =>$Productividads['hora_reinicio'],
            'hora_fin'=>$Productividads['Hora_fin'],
            // 'n_persona_2' =>$CamposProductividad['personal2'],
             'avance2' => $Productividads['avance2'],
        ]);
    }
        $this->emit('mensaje', 'Se Guardo exitosamente');

        // return redirect()->bank();
    //    }
      }

     }
    }

    public function GuardarMuestreo()
    {
        $camposMuestro = $this->validate([
            'empaque1'=> 'nullable',
            'cantidad_muestra' => 'nullable',
            'cantidad_aceptada' => 'nullable',
            'empaque2' => 'nullable',
            'cantidad_rechazo' => 'nullable',
            'empaque3' => 'nullable',
            'ObserRechazo' => 'nullable',
            'cantidad_reprocesado' => 'nullable',
            'empaque4' => 'nullable'

        ]);
        if ($this->Programacion == null) {
            $this->emit('Error','Verificar por favor si tiene el check del dia de Programación.');
          } else {
        $this->guardarMuestreo = Maquila_muestreo::create([
         'cabecera_id'=> $this->Inf->id,
         'programacione_id' => $this->Programacion,
         'cantidad_muestra' => $camposMuestro['cantidad_muestra'],
         'cj_un_muestra' => $camposMuestro['empaque1'],
         'cantidad_aceptado' => $camposMuestro['cantidad_aceptada'],
         'cj_un_aceptado' => $camposMuestro['empaque2'],
         'cantidad_rechazado'=> $camposMuestro['cantidad_rechazo'],
         'cj_un_rechazado'=> $camposMuestro['empaque3'],
         'obervacion_rechazado'=> $camposMuestro['ObserRechazo'],
         'cantidad_reprocesado'=> $camposMuestro['cantidad_reprocesado'],
         'cj_un_reprocesado' => $camposMuestro['empaque4'],
        ]);

        $this->emit('mensaje', 'Se Guardo exitosamente');
    }
    }

    public function GuardarNovedad()
    {
          $validarNovedad = $this->validate([
           'imagenes' => 'image|nullable',
           'Sku' => 'required',
           'canti' => 'required',
           'empaque' => 'required',
           'estado' => 'required',
          ]);

          if ($this->Programacion == null) {
            $this->emit('Error','Verificar por favor si tiene el check del dia de Programación.');
          } else {

            if (!is_null($this->imagenes)) {
                $imagen = $this->imagenes->store('public/NovedadMaquila');
                $imagene = str_replace('public/NovedadMaquila/','', $imagen);
              };
            $guardar = Maquila_novedades::create([
            'cabecera_id' => $this->Inf->id,
            'programacione_id' => $this->Programacion,
             'sku' => $validarNovedad['Sku'],
             'cantidad' => $validarNovedad['canti'],
             'caj_uni' => $validarNovedad['empaque'],
             'estado' => $validarNovedad['estado'],
             'observacion' => $this->observacion,
             'imagen'=> $imagene ?? null
        ]);
        // }

        $this->reset('Sku','canti', 'empaque', 'estado', 'observacion', 'imagenes');

        $this->imagenkey = rand();

        $this->emit('mensaje', 'Se Guardo exitosamente');
    }
    }

    function EnviarTrabajoxhora()
    {
       $this->guias = Guia_remicion::generateUniqueGuia(8);
       $this->datosguias = Guia_remicion::create([
       'cabecera_id' => $this->Inf->id,
       'n_guia' => $this->guias,
       'estado' => 4,
       'client_id' => $this->Inf->client_id,
       ]);

    $GuiasRemi = Compomente_picking::select('at.*')
    ->join('avance_trabajoxhoras as at', 'compomente_pickings.id', '=', 'at.compomente_picking_id')
    ->where('compomente_pickings.cabecera_id', $this->Inf->id)
    ->where('at.fecha', now()->format('Y-m-d'))->get();

    foreach ($GuiasRemi as $value) {
        $ids[] = $value->id;
    }

    $actu = DB::table('avance_trabajoxhoras')
         ->whereIn('id', $ids)
         ->update(['guia_remicion_id' => $this->datosguias->id]);

         $cliente = new Clientes();

         $Guis = Guia_remicion::find($this->datosguias->id);

         $url = "https://jorgemaquilawebapitst.azurewebsites.net/api/asn/RANSA_TST_RANSA_TST_SCE_PRD_0_wmwhse3/newMaquila";

         $opciones = [
        'headers' => [
            'Content-Type' => 'application/json',
            'x-api-key' =>  '41852176-1698-4410-975b-c824775ffc11', // Ajusta según tus necesidades
        ],
       ];
       // se crea una variable vacia para y se pone un array_push para hacer un apen si agregar todo los campos
       $detalle = [];
       foreach ( $Guis->xhoras_avances as $key) {
        array_push($detalle, [
           'codigo' => $key->ComponentedeAvances->sku,
           'cantidad' => $key->avances,
           'fechaVencimiento' => $key->ComponentedeAvances->fecha_vencimiento,
           'medida' => $key->ComponentedeAvances->empaque,
        ]);

        //$opciones['receiptDetails'][] = $detalle;
        }
       $opciones['body'] = json_encode([
        'ot' => $Guis->Cabecera->codigo,
        'cliente' => $Guis->Cabecera->Clientes->social_reason,
        'codigoProveedor' => $Guis->Cabecera->Proveedores->social_reason,
        'fechaRecepcion' => now()->format('Y-m-d'),
        'guia' => $Guis->n_guia,
        'receiptDetails' =>  $detalle
        ]);

       try {
          $respuesta = $cliente->request('POST', $url, $opciones);
        //   dd($respuesta);
           $datosRespuesta = $respuesta->getBody()->getContents();
           $api1 = json_decode($datosRespuesta, true);
          // Proceso de guardar.
          $guardarDatos = DB::table('guia_remicions')->where('id', $this->datosguias->id)->update(['asn' => $api1['receiptKey']]);

          // Mostrar mensaje de éxito, redirigir o realizar otras acciones
      } catch (\Exception $e) {
          // Maneja el POST fallido:7
        //   dd($e);
           return response()->json(['error' => $e->getMessage()], 500);
       }

     $consultar = Compomente_picking::where('cabecera_id', $this->Inf->id)->get();

     foreach ($consultar as $value) {
        $valor2[] = $value->cantidad;

        foreach ($value->Avances_Trabajoxhora as $avance) {
            $valor1[] = $avance->avances;
        }

     }

     if (array_sum($valor2) == array_sum($valor1)) {
        $actu = DB::table('guia_remicions')
         ->where('id',$this->datosguias->id)
         ->update(['estado' => 4,
           'user_id_confirmar' => auth()->user()->id]);

        $actucabe = DB::table('cabeceras')
         ->where('id', $this->Inf->id)
         ->update(['estado' => 5]);

         Mail::to('stevemontenegro_9@hotmail.com')->cc(['smontenegrot@ransa.net'])->send(new NotificacionInformeClienteMaquila($this->Inf->id));
         Mail::to('stevenmontorres96@gmail.com')->cc(['smontenegrot@ransa.net'])->send(new NotificacionGuiasAvances($this->Inf->id));

         $this->emit('mensaje', 'Enviado sastifactoriamente');

         return redirect()->route('adm.vista.Maquila.index');
     } else {
        $actu = DB::table('guia_remicions')
        ->where('id', $this->datosguias->id)
        ->update(['estado' => 4 ,
          'user_id_confirmar' => auth()->user()->id]);

          $actucabe = DB::table('cabeceras')
          ->where('id', $this->Inf->id)
          ->update(['estado' => 4]);

          Mail::to('stevemontenegro_9@hotmail.com')->cc(['smontenegrot@ransa.net'])->send(new NotificacionInformeClienteMaquila($this->Inf->id));
          Mail::to('stevenmontorres96@gmail.com')->cc(['smontenegrot@ransa.net'])->send(new NotificacionGuiasAvances($this->Inf->id));

          $this->emit('mensaje', 'Enviado sastifactoriamente');

          return redirect()->route('adm.vista.Maquila.index');
    }
}

  // guar los avances de las maquilas
    function EnviarYregistarguia()
    {
        if ($this->Programacion == null) {
            $this->emit('Error','Verificar por favor si tiene el check del dia de Programación.');
          } else {
        $datosAvance = Avance_maquila_temp::where('programacion_id', $this->Programacion)->where('cabecera_id', $this->Inf->id)->where('user_id', auth()->user()->id)->get();
        $Avance = null;
        foreach ($datosAvance as $value1) {
        $Avance = $value1->id;
        }
        if ($Avance == null) {
          $this->emit('Error','No Tienes ningun Avance por favor registrar uno.');
        } else {
          $datosProductividad = Maquila_producctividade::where('programacione_id', $this->Programacion)->where('cabecera_id', $this->Inf->id)->get();
          $Productividades = null;
          foreach ($datosProductividad as $value2) {
            $Productividades = $value2->id;
          }
          if ($Productividades == null) {
            $this->emit('Error','No ha registrado ningun corte.');
          } else {
            $datosMuestreos = Maquila_muestreo::where('programacione_id', $this->Programacion)->where('cabecera_id', $this->Inf->id)->get();
            $Muestreo = null;
            foreach ($datosMuestreos as $value3) {
              $Muestreo = $value3->id;
            }
            if ($Muestreo == null) {
              $this->emit('Error','No ha registrado el Reporte de Muestreo.');
            } else {
            // Guias de reposiciones
          $datoNovedades = Maquila_novedades::where('programacione_id', $this->Programacion)->where('cabecera_id', $this->Inf->id)->get();
          $Novedades = null;
          foreach ($datoNovedades as $value4) {
           $Novedades[]= $value4->id;
          }
        if ($Novedades == null) {

        }else {

        $datosCrearGuias = Maquila_novedades::whereIn('id', $Novedades)->whereIn('estado', ["Mal estado","Buen estado"])->whereDate('created_at', now()->format('Y-m-d'))->get();
            if (isset($datosCrearGuias)) {
        $this->guias = Guia_remicion::generateUniqueGuia(8);
        $datosguiasNovedades = Guia_remicion::create([
        'cabecera_id' => $this->Inf->id,
        'n_guia' => $this->guias,
        'estado' => 9,
        'client_id' => $this->Inf->client_id,
        'user_id' => auth()->user()->id,
       ]);

       foreach ($datosCrearGuias as $value11) {
        $ids[] = $value11->id;
       }

       $ActualizarNovedades = DB::table('maquila_novedades')
          ->whereIn('id', $ids)
          ->update(['guia_remicion_id' => $datosguiasNovedades->id]);

       }

       $datosCrearGuia = Maquila_novedades::whereIn('id', $Novedades)->whereIn('estado', ["Sobrante","Faltante"])->whereDate('created_at', now()->format('Y-m-d'))->get();

    //    dd($datosCrearGuia);

       if (isset($datosCrearGuia)) {
        $this->guias = Guia_remicion::generateUniqueGuia(8);
        $datosguiasNovedad = Guia_remicion::create([
        'cabecera_id' => $this->Inf->id,
        'n_guia' => $this->guias,
        'estado' => 6,
        'client_id' => $this->Inf->client_id,
       ]);

       foreach ($datosCrearGuia as $value10) {
        $idst[] = $value10->id;
       }

       $updateNovedades = DB::table('maquila_novedades')
          ->whereIn('id', $idst)
          ->update(['guia_remicion_id' => $datosguiasNovedad->id]);
       }

       // crear los corres para las guias de resposicon.

        //     dd($datosCrearGuias);

        //     $GuiasNovedad = Maquila_novedades::select('*')
        //     ->where('cabecera_id', $this->Inf->id)
        //     ->where('programacione_id', $this->Programacion)
        //     ->whereDate('created_at', now()->format('Y-m-d'))->get();

        //   foreach ($GuiasNovedad as $value) {
        //       $ids[] = $value->id;
        //   }

        }

    $tablaTemp = Avance_maquila_temp::where('cabecera_id', $this->Inf->id)->where('user_id', auth()->user()->id)->get();

    foreach ($tablaTemp as $temp) {
     $id[] = $temp->id;
     $todo[] = $temp->cabecera_id;
     $todo1[] = $temp->programacion_id;
     $todo2[] =$temp->avance_cantidad;
     $todo3[] = $temp->empaque;
     $toda4[] = $temp->fecha_vencimiento;
    }

    $tablaTemps = Avance_produccione::where('cabecera_id', $this->Inf->id)->get();
     $suma = 0;
     $valor = [];
        foreach ($tablaTemps as $Avances) {
         if (!in_array( $Avances->Cantidad_avance, $valor)) {
            $suma += $Avances->Cantidad_avance;
         }
           }

    $cantidadTemps = array_sum($todo2);
    $total_cantidad = $cantidadTemps + $suma;

    if ($total_cantidad > $this->Inf->cantidad) {

    $this->emit('Error','Verificar por favor estas ingresando un valor mas alto que el inicial.');

    } else {

      $this->guias = Guia_remicion::generateUniqueGuia(8);
      $this->datosguias = Guia_remicion::create([
      'cabecera_id' => $this->Inf->id,
      'n_guia' => $this->guias,
      'estado' => 4,
      'client_id' => $this->Inf->client_id,
     ]);

    for ($i=0; $i <count($todo) ; $i++) {
       $cabecera_id = $todo[$i];
       $programacione_id = $todo1[$i];
       $cantidad_avance = $todo2[$i];
       $unidades_caja = $todo3[$i];
       $fecha_vencimiento = $toda4[$i];

    $datoAvances = Avance_produccione::create([
     'cabecera_id' => $cabecera_id,
     'guia_remicion_id' => $this->datosguias->id,
     'programacione_id' => $programacione_id,
     'cantidad_avance' => $cantidad_avance,
     'unidades_caja' => $unidades_caja,
     'fecha_vencimiento' => $fecha_vencimiento,
    ]);

    }

    DB::table('avance_maquila_temps')->whereIn('id', $id)->where('cabecera_id', $this->Inf->id)->where('user_id', auth()->user()->id)->delete();

     $consultar = Cabecera::find($this->Inf->id);
     $valor1 = $consultar->cantidad;
     foreach ($consultar->AvancesMaquila as  $value) {
        $valor2[] = $value->Cantidad_avance;
     }
    //  dd($valor1, array_sum($valor2));
     if ($valor1 == array_sum($valor2)) {
        $actu = DB::table('guia_remicions')
         ->where('id',$this->datosguias->id)
         ->update(['estado' => 4,
           'user_id_confirmar' => auth()->user()->id]);

        $actucabe = DB::table('cabeceras')
         ->where('id', $this->Inf->id)
         ->update(['estado' => 5]);

            // aqui le debe llegar ah la operacion, proveedor, cliente.
            foreach ($this->Inf->Proveedores->users as $correo) {
                $correos = $correo->email;
            }
            foreach ($this->Inf->Clientes->employees as $Responsables) {
                $Operacion = $Responsables->users;
                foreach ($Operacion as $usuarios) {
                $CorreOperacion[] = $usuarios->email;
                }
            }
            $array = [$CorreOperacion];

            $correoCopia = Arr::flatten($array);
        // Mail::to('stevemontenegro_9@hotmail.com')->cc($correoCopia)->send(new NotificacionInformeClienteMaquila($this->Inf->id));
         Mail::to([$correos])->cc($correoCopia)->send(new NotificacionGuiasAvances($this->datosguias->id));

         $this->emit('mensaje', 'Enviado sastifactoriamente');

         return redirect()->route('adm.vista.Maquila.index');
     } else {
        $actu = DB::table('guia_remicions')
        ->where('id', $this->datosguias->id)
        ->update(['estado' => 4 ,
          'user_id_confirmar' => auth()->user()->id]);

          $actucabe = DB::table('cabeceras')
          ->where('id', $this->Inf->id)
          ->update(['estado' => 4]);

            // aqui le debe llegar ah la operacion, proveedor, cliente.
            foreach ($this->Inf->Proveedores->users as $correo) {
                $correos = $correo->email;
            }
            foreach ($this->Inf->Clientes->employees as $Responsables) {
                $Operacion = $Responsables->users;
                foreach ($Operacion as $usuarios) {
                $CorreOperacion[] = $usuarios->email;
                }
            }
            $array = [$CorreOperacion];

            $correoCopia = Arr::flatten($array);

          // Mail::to('stevemontenegro_9@hotmail.com')->cc($correoCopia)->send(new NotificacionInformeClienteMaquila($this->Inf->id));
          Mail::to([$correos])->cc($correoCopia)->send(new NotificacionGuiasAvances($this->datosguias->id));

          $this->emit('mensaje', 'Enviado sastifactoriamente');

          return redirect()->route('adm.vista.Maquila.index');
     }
    }
   }
   }
  }
  }
    }

    public function render()
    {
        $this->Inf = Cabecera::find(decrypt($this->ids));

        // dd($this->Programacion);
        if (isset($this->Programacion)) {
        $this->ValorPrevio = Avance_maquila_temp::where('cabecera_id', $this->Inf->id)->where('programacion_id', $this->Programacion)->get();
        foreach ($this->ValorPrevio as $value) {
         $dias = $value->Avanceactividad->cantidad;
         $valores[] = $value->avance_cantidad;
        }
         if (empty($valores)) {
            $valor[] = 0;
         }else {
            $valor = $valores;
            // dd($dias);
        $this->total = (array_sum($valor) - $dias);
         }
        }else {
            $this->total = 0;
        }

        $this->ComponenteAvances = Compomente_picking::where('cabecera_id', $this->Inf->id)->get();

        // $this->ComponenteAvances = Avance_xhora_temp::select('avance_xhora_temps.*','cp.*')
        // ->join('compomente_pickings as cp', 'avance_xhora_temps.compomente_picking_id', '=', 'cp.id')
        // ->where('avance_xhora_temps.cabecera_id', $this->Inf->id)
        // ->where('avance_xhora_temps.user_id', auth()->user()->id)->get();
        // ->where('avance_xhora_temps.fecha', now()->format('Y-m-d'))


        return view('livewire.maquila.vista-maquila');
    }
}
