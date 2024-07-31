<?php

namespace App\Http\Livewire\Guest;

use App\Models\Checklist_distribucion;
use App\Models\Checklist_distribucion_auto;
use App\Models\Checklist_distribucion_auxil;
use App\Models\Checklist_distribucion_herram;
use App\Models\Checklist_distribucion_limpie;
use App\Models\Checklist_distribucion_luce;
use App\Models\Checklist_distribucion_sonido;
use App\Models\Checklist_placa;
use App\Models\Distribucion;
use App\Models\Employee;
use App\Models\Warehouse;
use Livewire\Component;

class ChecklistDistribucion extends Component
{
    // Variables de Generalidades
    public $fecha;
    public $CentroDistribucion;
    public $tipocheck;
    public $tipoflota;
    public $placa;
    public $Nombre;
    public $km;
    public $EstadoParabrisa;
    public $retrovisorderecho;
    public $retrovisorizquierdo;
    public $puntociegod;
    public $puntociegoi;
    public $estadofuncionalidad;
    public $cajafuerte;

    //variables de luces
    public $lucesbaja;
    public $neblinero;
    public $direccionalD;
    public $direccionalI;
    public $luceparqueo;
    public $lucefreno;
    public $lucesreflectiva;
    public $faroDerecho;
    public $faroIzquierdo;

    //mecanica del automotor
    public $frenos;
    public $frenoemergencia;
    public $frenoliquido;
    public $aceite;
    public $refrigerante;
    public $balloneta;

     //Sonido de alerta
     public $bocina;
     public $alarmareto;


     //herramienta y accesorio
     public $llanta;
     public $gata;
     public $cinturonseguridad;
     public $extintor;
     public $velocimetro;
     public $triangulotranca;
     public $conoseguridad;
     public $linterna;
     public $martilloseguridad;


     //Limpieza y orden del vehículo
     public $lavadotecho;
     public $lavadocarpa;
     public $furgonsinbasura;
     public $Interiorlimpio;
     public $InteriorOrdenada;


     //Equipo de Primeros Auxilios
     public $botiquin;

     //Resposabilidad del conductor
     public $vehiculo;

     //Variable para consulta
     public $Cd;
     public $filtorporcd;
     public $filtroflota;
     public $filtroPlaca;
    //  public $Placa;
     public $placasxcd;

    public $totalStep = 8;
    public $currentStep = 1;

    public $playAudio;

    public function mount()
    {
        $this->currentStep = 1;

        $this->Cd = Warehouse::whereIn('id', [6,7,8,9,10,11])->get();
    }

    public function playAudio() {
        $this->emit('playAudio');
    }

    public function playchecks()
    {
       $this->emit('playchecks');
    }

    public function playCD()
    {
       $this->emit('playCD');
    }

    public function playConductor()
    {
       $this->emit('playConductor');
    }

    public function playPlaca()
    {
       $this->emit('playPlaca');
    }

    public function playKm()
    {
       $this->emit('playKm');
    }

    public function playParabrisa()
    {
       $this->emit('playParabrisa');
    }

    public function playRetrovisor()
    {
       $this->emit('playRetrovisor');
    }

    public function playLimpiaparabrisa()
    {
       $this->emit('playLimpiaparabrisa');
    }

    public function playCajaFuerte()
    {
       $this->emit('playCajaFuerte');
    }

    public function playLucesBajas()
    {
       $this->emit('playLucesBajas');
    }

    public function playNeblineros()
    {
       $this->emit('playNeblineros');
    }

    public function playLucesDirecciones()
    {
       $this->emit('playLucesDirecciones');
    }

    public function playLucesParqueo()
    {
       $this->emit('playLucesParqueo');
    }

    public function playLucesFreno()
    {
       $this->emit('playLucesFreno');
    }

    public function playLucesReflectivos()
    {
       $this->emit('playLucesReflectivos');
    }

    public function playFaros()
    {
       $this->emit('playFaros');
    }

    public function playFrenos()
    {
       $this->emit('playFrenos');
    }

    public function playFrenosEmergencia()
    {
       $this->emit('playFrenosEmergencia');
    }

    public function playLiquidoFreno()
    {
       $this->emit('playLiquidoFreno');
    }

    public function playAceiteMotor()
    {
       $this->emit('playAceiteMotor');
    }

    public function playLiquidoRefrigernate()
    {
       $this->emit('playLiquidoRefrigernate');
    }

    public function playBalloneta()
    {
       $this->emit('playBalloneta');
    }

    public function playBocina()
    {
       $this->emit('playBocina');
    }

    public function playRetro()
    {
        $this->emit('playRetro');
    }

    public function playLlantaEmergencia()
    {
        $this->emit('playLlantaEmergencia');
    }

    public function playHidraulica()
    {
        $this->emit('playHidraulica');
    }

    public function playCinturonSeguridad()
    {
        $this->emit('playCinturonSeguridad');
    }

    public function playExtintor()
    {
        $this->emit('playExtintor');
    }

    public function playVelocimetro()
    {
        $this->emit('playVelocimetro');
    }

    public function playTriangulo()
    {
        $this->emit('playTriangulo');
    }

    public function playCono()
    {
        $this->emit('playCono');
    }

    public function playLinterna()
    {
        $this->emit('playLinterna');
    }

    public function playMartillo()
    {
      $this->emit('playMartillo');
    }

    public function playLimpiezaFurgon()
    {
        $this->emit('playLimpiezaFurgon');
    }

    public function playLimpiezaCabina()
    {
        $this->emit('playLimpiezaCabina');
    }

    public function playBotiquin()
    {
        $this->emit('playBotiquin');
    }

    public function playResponsabilidad()
    {
        $this->emit('playResponsabilidad');
    }

    public function increaseStep()
    {
        $this->resetErrorBag();
        $this->ValidateDatos();
        $this->currentStep++;
        if ($this->currentStep > $this->totalStep) {
            $this->currentStep = $this->totalStep;
        }
    }

    public function decreaseStep()
    {
        $this->resetErrorBag();
        $this->currentStep--;
        if ($this->currentStep < 1) {
            $this->currentStep = 1;
        }
    }

    public function updatedCentroDistribucion($id)
      {
         if (!is_null($id || $this->filtroflota[0]['tipo_flota'])) {
          $this->filtorporcd = Employee::where('warehouse_id', $id)->where('tipo_flota', $this->filtroflota[0]['tipo_flota'])->get();
         }
         $this->placasxcd = Checklist_placa::where('warehouse_id', $id)->get();
      }


    public function updatedNombre($id)
    {
      $this->filtroPlaca = Employee::where('id', $id)->get();
    }


    public function ValidateDatos()
    {
      if ($this->currentStep == 1) {
        $this->validate([
            // 'fecha' => 'required|date',
            'CentroDistribucion' => 'required|numeric',
            'tipocheck' => 'required|regex:/^[\pL\s\-]+$/u',
            'tipoflota' => 'required|regex:/^[\pL\s\-]+$/u',
            'placa' => 'required|numeric',
            'Nombre' => 'required|numeric',
            'km' => 'required|numeric',
            'EstadoParabrisa' => 'required|regex:/^[\pL\s\-]+$/u',
            'retrovisorderecho' => 'required|regex:/^[\pL\s\-]+$/u',
            'retrovisorizquierdo' => 'required|regex:/^[\pL\s\-]+$/u',
            'puntociegod' => 'required|regex:/^[\pL\s\-]+$/u',
            'puntociegoi' => 'required|regex:/^[\pL\s\-]+$/u',
            'estadofuncionalidad' => 'required|regex:/^[\pL\s\,:\d]+$/u',
            'cajafuerte' => 'required|regex:/^[\pL\s\-]+$/u',
        ]);
      }elseif ($this->currentStep == 2) {
        $this->validate([
            'lucesbaja' => 'required|regex:/^[\pL\s\-]+$/u',
            'neblinero' => 'required|regex:/^[\pL\s\-]+$/u',
            'direccionalD' => 'required|regex:/^[\pL\s\-]+$/u',
            'direccionalI' => 'required|regex:/^[\pL\s\-]+$/u',
            'luceparqueo' => 'required|regex:/^[\pL\s\-]+$/u',
            'lucefreno' => 'required|regex:/^[\pL\s\-]+$/u',
            'lucesreflectiva' => 'required|regex:/^[\pL\s\-]+$/u',
            'faroDerecho' => 'required|regex:/^[\pL\s\-]+$/u',
            'faroIzquierdo' => 'required|regex:/^[\pL\s\-]+$/u',
        ]);
      }elseif ($this->currentStep == 3) {
        $this->validate([
        'frenos' => 'required|regex:/^[\pL\s\.]+$/u',
        'frenoemergencia' => 'required||regex:/^[\pL\s\.]+$/u',
        'frenoliquido' => 'required|regex:/^[\pL\s\(\)]+$/u',
        'aceite' => 'required|regex:/^[\pL\s\(\)]+$/u',
        'refrigerante' => 'required|regex:/^[\pL\s\(\)]+$/u',
        'balloneta' => 'required|regex:/^[\pL\s\.]+$/u',
      ]);
      }elseif ($this->currentStep == 4) {
        $this->validate([
            'bocina' => 'required|regex:/^[\pL\s\-]+$/u',
            'alarmareto' => 'required|regex:/^[\pL\s\-]+$/u',
        ]);
      }elseif ($this->currentStep == 5) {
        $this->validate([
            'llanta' => 'required|regex:/^[\pL\s\.]+$/u',
            'gata' => 'required|regex:/^[\pL\s\.]+$/u',
            'cinturonseguridad' => 'required|regex:/^[\pL\s\(\)]+$/u',
            'extintor' => 'required|regex:/^[\pL\s\.]+$/u',
            'velocimetro' => 'required|regex:/^[\pL\s\.]+$/u',
            'triangulotranca' => 'required|regex:/^[\pL\s\(\)]+$/u',
            'conoseguridad' => 'required|regex:/^[\pL\s\.]+$/u',
            'linterna' => 'required|regex:/^[\pL\s\.]+$/u',
            'martilloseguridad' => 'required|regex:/^[\pL\s\.]+$/u',
        ]);
      }elseif ($this->currentStep == 6) {
        $this->validate([
            'lavadotecho' => 'required|regex:/^[\pL\s\(\)]+$/u',
            'lavadocarpa' => 'required|regex:/^[\pL\s\(\)]+$/u',
            'furgonsinbasura' => 'required|regex:/^[\pL\s\(\)]+$/u',
            'Interiorlimpio' => 'required|regex:/^[\pL\s\(\)]+$/u',
            'InteriorOrdenada' => 'required|regex:/^[\pL\s\(\)\/]+$/u'
        ]);
      }elseif ($this->currentStep == 7) {
        $this->validate([
         'botiquin' => 'required|regex:/^[\pL\s\.]+$/u',
        ]);
      }
    }

    public function GuardarCampos()
    {
        $this->resetErrorBag();
        if ($this->currentStep == 8) {
            $this->validate([
              'vehiculo' => 'required|regex:/^[\pL\s\.]+$/u',
            ]);
        }
       $ValidarCampos = $this->ValidateDatos();

       try {
        //code...
       $checklist_Distribucion = Distribucion::create([
        //   'fecha' => $this->fecha,
          'warehouse_id' => $this->CentroDistribucion,
          'tipo_check' => $this->tipocheck,
          'tipo_flota' => $this->tipoflota,
          'checklist_placa_id' => $this->placa,
          'employee_id' => $this->Nombre,
          'km' => $this->km,
          'parabrisa' => $this->EstadoParabrisa,
          'Retrovisor_derecho' => $this->retrovisorderecho,
          'Retrovisor_izquierdo' => $this->retrovisorizquierdo,
          'puntoCiego_derecho' => $this->puntociegod,
          'puntoCiego_izquierdo' => $this->puntociegoi,
          'limpiaparabrisa' => $this->estadofuncionalidad,
          'caja_fuerte' => $this->cajafuerte,
          'estado' => 1
         ]);

         $checklist_luces = Checklist_distribucion_luce::create([
         'distribucion_id' => $checklist_Distribucion->id,
         'luces_baja' => $this->lucesbaja,
         'neblinero' => $this->neblinero,
         'direccional_derecho' => $this->direccionalD,
         'direccional_izquierdo' => $this->direccionalI,
         'luces_parqueo' => $this->luceparqueo,
         'luces_freno' => $this->lucefreno,
         'luces_reflectivo' => $this->lucesreflectiva,
         'faro_derecho' => $this->faroDerecho,
         'faro_izquierdo' => $this->faroIzquierdo,
         ]);

         $checklist_automor = Checklist_distribucion_auto::create([
         'distribucion_id'=> $checklist_Distribucion->id,
         'frenos'=> $this->frenos,
         'freno_emergente'=> $this->frenoemergencia,
         'liquido_freno'=> $this->frenoliquido,
         'aceite_motor'=> $this->aceite,
         'liquido_refrigerante'=> $this->refrigerante,
         'balloneta'=> $this->balloneta,
         ]);

        $checklist_alert = Checklist_distribucion_sonido::create([
        'distribucion_id'=> $checklist_Distribucion->id,
        'bocina' => $this->bocina,
        'retro' => $this->alarmareto
        ]);

        $checklist_accesorios = Checklist_distribucion_herram::create([
        'distribucion_id'=> $checklist_Distribucion->id,
        'llanta_emergencia' => $this->llanta,
        'hidraulica' => $this->gata,
        'cinturon_seguridad' => $this->cinturonseguridad,
        'extintor' => $this->extintor,
        'velocimetro' => $this->velocimetro,
        'traba_llantas' => $this->triangulotranca,
        'cono_seguridad' => $this->conoseguridad,
        'linterna_emergencia' => $this->linterna,
        'martillo_emergencia' => $this->martilloseguridad,
        ]);

        $checklist_orden_limpieza = Checklist_distribucion_limpie::create([
         'distribucion_id'=> $checklist_Distribucion->id,
         'techo_lavado' => $this->lavadotecho,
         'carpa_lavado' => $this->lavadocarpa,
         'furgon_sinbasura' => $this->furgonsinbasura,
         'interior_cabina' => $this->Interiorlimpio,
         'interior_cabina_orden' => $this->InteriorOrdenada,
        ]);

        $checklist_auxilios = Checklist_distribucion_auxil::create([
          'distribucion_id'=> $checklist_Distribucion->id,
          'validacion_botiquin'=> $this->botiquin,
          'carpa_salida'=> $this->vehiculo
        ]);

         $this->emit('Guardado', 'Sea Guardado Exitosamente');

         return redirect()->route('Checklist.Distribucion');

        } catch (\Exception $e) {

         $this->emit('Errors', $e->getMessage());

        }

    }

    public function render()
    {
        if (isset($this->tipoflota)) {
         $this->filtroflota = Employee::where('tipo_flota', $this->tipoflota)->get();
        }

        return view('livewire.guest.checklist-distribucion')->layout('layouts.guest2');
    }
}
