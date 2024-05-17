<?php

namespace App\Http\Livewire\Reclamo;

use PDF;
use Livewire\Component;
use App\Models\Solicitude;
use App\Exports\keyuserReclamoExport;

class Solicitudes extends Component
{
    // public $estado;
    public $valores;

    // Se hace la consulta de todo los datos de solicitudes para que se muestre en la vista.
    public function render()
    {
        $solicitudes = Solicitude::select('solicitudes.*')
        ->join('sedes as s', 'solicitudes.sede_id', '=', 's.id')
        ->join('cities as c', 's.city_id', '=', 'c.id')
        ->join('countries as cu', 'c.country_id', '=', 'cu.id')
        ->where('cu.id', auth()->user()->Employee->warehouse->city->country->id)
        ->whereIn('estado', [1,2,3,4,5])->get();
        return view('livewire.reclamo.solicitudes', compact('solicitudes'));
    }

    public function ReclamoPdf($id)
    {
        $Solicitudes = Solicitude::find(decrypt($id));

        $pdfs = PDF::loadView('pdf.informe_pdf', compact('Solicitudes'));

        return $pdfs->stream("$Solicitudes->codigo_generado.pdf");
    }

    function DescargarReclamo(){
     $valores = [2,3,4,5];
      return (new keyuserReclamoExport($valores))->download('Reclamo Cliente.xlsx');
    }

}
