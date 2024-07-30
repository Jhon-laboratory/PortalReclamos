<?php

namespace App\Http\Controllers;

use App\Models\Checklist_placa;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Warehouse;
use App\Models\Departament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeDistribucionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $Empleados = Employee::where('position_id', 3)->where('departament_id', 2)->where('estado', 1)->get();
        // foreach ($Empleados as $placs ) {
        //     $valor[] = $placs->Placas;
        // }
        // dd($valor);
        return view('adm.EmployeeDistribucion.index', compact('Empleados'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $warehouses = Warehouse::whereIn('id', [6,7,8,9,10,11])->get();
        $departaments = Departament::where('id',2)->get();;
        $positions = Position::where('id', 3)->get();
      return view('adm.EmployeeDistribucion.create', compact('warehouses', 'departaments', 'positions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'lastname' => 'required',
            'identification_card' => 'required|numeric|unique:App\Models\Employee,identification_card',
            'position_id' => 'required',
            'warehouse_id' => 'required',
            'departament_id' => 'required',
            'client_id' => 'nullable|array',
            'placa' => 'required',
            'employee_id' => 'nullable',
            'tipoFlota' => 'required'
        ]);

        $employee = Employee::create([
            'name' => $request->name,
            'lastname' => $request->lastname,
            'identification_card' => $request->identification_card,
            'position_id' => $request->position_id,
            'warehouse_id' => $request->warehouse_id,
            'departament_id' => $request->departament_id,
            'estado' => 1,
            'tipo_flota' => $request->tipoFlota,
            'parent_id' => $request->employee_id,
            'leader' => 0,
        ]);

      $Placa = Checklist_placa::create([
        'employee_id' => $employee->id,
        'warehouse_id' => $request->warehouse_id,
        'name' => $request->placa,
        'estado' => 1
      ]);

        return redirect()->route('adm.Empleado.Distribucion.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Employee $employee)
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
        $employee = Employee::find(decrypt($id));
        $warehouses = Warehouse::all();
        $departaments = Departament::all();
        $employees = Employee::all();
        $positions = Position::all();
        return view('adm.EmployeeDistribucion.edit', compact('employee','warehouses','departaments','positions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $employee)
    {

        $validated = $request->validate([
            'name' => 'required',
            'lastname' => 'required',
            'identification_card' => 'required|numeric',
            'warehouse_id' => 'required',
            'departament_id' => 'required',
            'position' => 'nullable|string',
            'placa' => 'required',
            'tipoFlota' => 'required'
        ]);

        DB::table('employees')
        ->where('id', $employee)
        ->update([
           'name' => $request->name,
            'lastname' => $request->lastname,
            'identification_card' => $request->identification_card,
            'position_id' => $request->position_id,
            'warehouse_id' => $request->warehouse_id,
            'departament_id' => $request->departament_id,
            'tipo_flota' =>$request->tipoFlota
        ]);

       $verificacion = Checklist_placa::where('employee_id', $employee)->get();
        if (count($verificacion) == 0 ) {
        $Placa = Checklist_placa::create([
        'employee_id' => $employee,
        'warehouse_id' => $request->warehouse_id,
        'name' => $request->placa,
        'estado' => 1
        ]);
        } else {
            DB::table('checklist_placas')
            ->where('id', $employee)
            ->update(['name' => $request->placa]);
        }

        return redirect()->route('adm.Empleado.Distribucion.index');
    }

        /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function EliminarEmpleado($id)
    {
        DB::table('employees')
        ->where('id', $id)
        ->update([
            'estado' => 0
        ]);

        return redirect()->route('adm.Empleado.Distribucion.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

    }
}
