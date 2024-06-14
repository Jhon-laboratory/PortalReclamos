<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Correo_cliente;
use App\Models\Supplier;
use Illuminate\Http\Request;

class Correo_clienteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $Listado_correo = Correo_cliente::all();
        return view('adm.Correos_clientes.index', compact('Listado_correo'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $cliente = Client::whereIn('id', [1,2,4,5])->get();

        $Proveedor = Supplier::all();

        return view('adm.Correos_clientes.create', compact('cliente', 'Proveedor'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validarEntrada = $request->validate([
        'cliente' => 'nullable',
        'proveedor' => 'nullable',
        'Correo' => 'nullable|unique:App\Models\Correo_cliente,email',
        'correo_copia' => 'nullable|unique:App\Models\Correo_cliente,email_copia',
        ]);

        $correo = Correo_cliente::create([
            'client_id' => $validarEntrada['cliente'],
            'supplier_id' => $validarEntrada['proveedor'],
            'email' => $validarEntrada['Correo'],
            'email_copia' => $validarEntrada['correo_copia']
        ]);

        return redirect()->route('adm.Correo.clientes.index');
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
       $Correo = Correo_cliente::find(decrypt($id));
       foreach ($Correo->Clientes as $value) {
          $client =  $value->social_reason;
       }
      dd($client);
       $cliente = Client::all();
       $Supplier = Supplier::all();
      return view('adm.Correos_clientes.edit', compact('Correo', 'cliente'));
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
