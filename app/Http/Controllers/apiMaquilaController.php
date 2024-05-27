<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use App\Models\Cabecera;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use App\Http\Resources\ApiMaquilaCollection;
use App\Models\Compomente_picking;
use App\Models\Guia_remicion;

class ApiMaquilaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         $Guias = Guia_remicion::find(69);


           $api = [
             'ot' => $Guias->Cabecera->codigo,
             'cliente' => $Guias->Cabecera->Clientes->social_reason,
             'codigoproveedor' => $Guias->Cabecera->Proveedores->social_reason,
             'fechaRecepcion' => now()->format('Y-m-d'),
             'guia' => $Guias->n_guia,
             'receiptDetails' =>[]
           ];
         // se crea el array para poder iterar y obtener lso datos obtenidos.
           foreach ($Guias->Trabajoxhora_avances as $key) {
            $detalle = [
           'codigo' => $key->ComponentedeAvances->sku,
           'cantidad' => $key->avances,
           'fechaVencimiento' => $key->ComponentedeAvances->fecha_vencimiento,
           'medida' => $key->ComponentedeAvances->empaque,
            ];

            $api['receiptDetails'][] = $detalle;
     }

         return response()->json([$api]);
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

    public function tiggerdeEvento()
    {
     Event::listen('controllerEvent', [$this, 'store']);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $url = "https://jorgemaquilawebapitst.azurewebsites.net/api/orders/RANSA_TST_RANSA_TST_SCE_PRD_0_wmwhse3/newMaquila";

        $cliente = new Client();

         $datos = Cabecera::find($request->id);
         $opciones = [
            'headers' => [
                'Content-Type' => 'application/json',
                'x-api-key' =>  '41852176-1698-4410-975b-c824775ffc11', // Ajusta según tus necesidades
            ],
        ];

        $opciones['body'] = json_encode([
            'id' => $datos->id,
            'OT' => $datos->codigo,
            'Cliente' => $datos->Clientes->social_reason,
            'Proveedor' => $datos->Proveedores->social_reason,
            'otcliente' => $datos->otcliente,
            'solicitud' => $datos->solicitud,
            'fecha'  => $datos->fecha,
            'Guias' => $datos->GuiaMaquilas->n_guia
        ]);

        try {
            $respuesta = $cliente->request('POST', $url, $opciones);
            $datosRespuesta = $respuesta->getBody()->getContents();

            // Procesa los datos de la respuesta (decodifica JSON si es necesario)
            $api1 = json_decode($datosRespuesta, true);

            // dd($api1);

            $guardarDatos = DB::table('cabeceras')->where('id', $datos->id)->update(['Picking' => $api1['orderkey']]);
            // Proceso de guardar.
            return response()->json(['Datos Guardados']);
        } catch (\Exception $e) {
            // Maneja excepciones durante la solicitud
            return response()->json(['error' => $e->getMessage()], 500);
        }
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
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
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
