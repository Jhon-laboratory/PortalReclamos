<?php

namespace App\Http\Livewire\Distribucion;

use App\Models\Checklist_distribucion;
use App\Models\Distribucion;
use Illuminate\Support\Facades\DB;
use PDF;
use Livewire\Component;

class Solicitudes extends Component
{
    // protected $listeners = ['render' => 'render'];

    public function render()
    {
        return view('livewire.distribucion.solicitudes');
    }

    public function PdfDistribucion($id)
    {
       $checklist = Distribucion::find(decrypt($id));
    //    dd($checklist->checklistLuces->luces_baja);
        $pdfs = PDF::loadView('pdf.Checklist_Distribucion', compact('checklist'));

        return $pdfs->stream("Reporte Inspección.pdf");
    }

    public function EliminarRegistro($id){

    $Eliminar = DB::table('distribucions')->where('id', decrypt($id))->update([
        'estado' => 0
    ]);

    return redirect()->back();

    }
}
