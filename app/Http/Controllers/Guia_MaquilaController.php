<?php

namespace App\Http\Controllers;

use PDF;
use GuzzleHttp\Client;
use App\Events\MyEvent;
use App\Models\Cabecera;
use Illuminate\Http\Request;
use App\Models\Guia_remicion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Console\View\Components\Alert;

class Guia_MaquilaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //filtro por cliente para la solicitud de maquila.
        $clients = auth()->user()->Employee->clients;
        foreach ($clients as $value) {
            $cliente[] = $value->id;
        }
       $Cabecera = Guia_remicion::whereIn('client_id', $cliente)->whereIn('estado', [1,2,4,6,9])->orWhereIn('estado_maquila', [1,2,3])->get();

       return view('modulos.Guias_Maquila.index', compact('Cabecera'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function ConfirmaOperacion($id)
    {
    //   $Maquila = Cabecera::find(decrypt($id));
      $Maquila = Guia_remicion::find(decrypt($id));
    //   foreach ($Avance as $key ) {
    //     $hola = $key->Trabajoxhora_avances[0];
    //   }
    //   dd($Avance);
      return view('modulos.Maquila_confirmacion.confirmaOperacion', compact('Maquila'));
    }
     /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function GuiaRemicion($id)
    {
        $pdf = Cabecera::find(decrypt($id));

        $pdfs = PDF::loadView('pdf.GuiaRemicion_operacion', compact('pdf'));

        return $pdfs->stream($pdf->GuiaMaquilas->n_guia.".pdf");
    }


       /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function ReporteMuestreo($id)
    {
        $rm = Cabecera::find(decrypt($id));

        $pdf = PDF::loadView('pdf.ReporteMuestreo', compact('rm'));

        return $pdf->stream("$rm->codigo.pdf");
    }


        /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function InformeAvance($id)
    {
        $ia = Cabecera::find(decrypt($id));

        $comp = Cabecera::select('cp.sku', 'cp.empaque', 'cp.cantidad', 'atr.avances', 'atr.fecha', 'gr.n_guia')
                 ->join('guia_remicions as gr', 'cabeceras.id', '=', 'gr.cabecera_id')
                 ->join('avance_trabajoxhoras as atr', 'gr.id', '=', 'atr.guia_remicion_id')
                 ->join('compomente_pickings as cp', 'atr.compomente_picking_id', '=', 'cp.id')
                 ->whereIn('gr.estado', [4,5])
                 ->where('cabeceras.id', $ia->id)->get();

        $ipdf = PDF::loadView('pdf.InformeAvance', compact('ia', 'comp'));

        return $ipdf->stream($ia->codigo.".pdf");
    }


  /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function GuiaoperacionConfirmar($id)
    {
        $Go = Guia_remicion::find(decrypt($id));
        // dd($Go);

        $opdf = PDF::loadView('pdf.GuiaMaquilaOperacion', compact('Go'));

        return $opdf->stream($Go->n_guia.".pdf");
    }

     /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function GuiaReposicion($id)
    {
      $Reposicion = Guia_remicion::find(decrypt($id));

      $Repopdf = PDF::loadView('pdf.GuiaReposicion', compact('Reposicion'));

      return $Repopdf->stream("$Reposicion->n_guia.pdf");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $solicitud = Cabecera::find(decrypt($id));

        return view('modulos.Listado_avanceMaquila.cierre', compact('solicitud'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function CerrarActividad(Request $request,$id)
    {
        $validated = $request->validate([
        'argumento' => 'required',
        'imagen'=> 'image|mimes:png,jpg|nullable'
        ]);

        if (!is_null($request->imagen)) {
        $Imagenes = $request->imagen->store('public/Sustento');
        $validated['imagen'] = str_replace('public/Sustento/',' ', $Imagenes);
        }

       $Cierre = DB::table('cabeceras')
       ->where('id', $id)
       ->update(['sustento_cierre'=> $request->argumento,
       'imagen_sustento'=> $validated['imagen'],
       'estado' => 5]);

       return redirect()->route('adm.Cierre.informe');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
