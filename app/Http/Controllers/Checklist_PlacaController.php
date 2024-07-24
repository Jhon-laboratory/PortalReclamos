<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Checklist_placa;
use Illuminate\Support\Facades\DB;

class Checklist_PlacaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $Placas = Checklist_placa::where('estado', 1)->get();
       return view('adm.Placas_checklist.index', compact('Placas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       return view('adm.Placas_checklist.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validar = $request->validate([
            'Placa' => 'required'
        ]);

        $Placa = Checklist_placa::create([
         'name' => $request['Placa'],
         'estado' => 1
        ]);

        return redirect()->route('adm.Placa.checklist.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Checklist_placa $checklist_placa)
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
       $Placa = Checklist_placa::find(decrypt($id));
        return view('adm.Placas_checklist.edit', compact('Placa'));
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
        $vali = $request->validate([
            'Placa' => 'required'
        ]);

        DB::table('Checklist_placas')
        ->where('id', $id)
        ->update([
            'name' => $request->Placa
        ]);

        return redirect()->route('adm.Placa.checklist.index');
    }

       /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function EliminarPlaca($id)
    {
        DB::table('Checklist_placas')
        ->where('id', decrypt($id))
        ->update([
            'estado' => 0
        ]);

        return redirect()->route('adm.Placa.checklist.index');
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
