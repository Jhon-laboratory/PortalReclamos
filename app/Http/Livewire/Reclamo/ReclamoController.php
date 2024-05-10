<?php

namespace App\Http\Livewire\Reclamo;

use App\Exports\keyuserReclamoExport;
use App\Models\User;
use Livewire\Component;
use App\Models\solicitude;
use PDF;
use App\Models\Investigacion;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;


class ReclamoController extends Component
{


     public $solicitudes;
     public $date;
     public $estado;
     public $valores;
     public $open = false;

      public function mount()
      {

       $this->solicitudes = solicitude::select('solicitudes.*')
       ->join('sedes as s', 'solicitudes.sede_id', '=', 's.id')
       ->join('cities as c', 's.city_id', '=', 'c.id')
       ->join('countries as cu', 'c.country_id', '=', 'cu.id')
       ->where('cu.id', auth()->user()->Employee->warehouse->city->country->id)->get();
    //    dd($this->solicitudes);
      }


    public function render()
    {
         if (empty($this->estado)) {
             $solicitudes = Solicitude::where('estado', $this->estado)->get();
            }else{
            $solicitudes = Solicitude::where('estado', $this->estado)->get();
         //    dd($this->estado);
            }
            $this->emit('select2');
        return view('livewire.reclamo.index');
    }

     public function download($id)
     {
         $registro = solicitude::find($id);

             if (!$registro->investigacion->archivo) {
                  return;
              }
                 $archivo = $registro->investigacion->archivo;

            return response()->download(storage_path('app/public/Reclamos/Analisis/'.trim($archivo)));
    }

    function DescargarReclamo()
    {
       $valores = [2,3];
      return (new keyuserReclamoExport($valores))->download('Reclamo Cliente.xlsx');
    }

    public function ReclamoPdf($id)
    {
        $Solicitudes = solicitude::find(decrypt($id));

        $pdfs = PDF::loadView('pdf.informe_pdf', compact('Solicitudes'));

        return $pdfs->stream("$Solicitudes->codigo_generado.pdf");
    }
}
