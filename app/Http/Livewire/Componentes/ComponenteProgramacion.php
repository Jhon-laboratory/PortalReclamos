<?php

namespace App\Http\Livewire\Componentes;

use Livewire\Component;
use App\Models\Cabecera;
use App\Models\Programacione;
use Illuminate\Support\Facades\DB;

class ComponenteProgramacion extends Component
{
    public $cantidads, $fechas, $dias;
    public $Edit_Programacion;
    public $Programa_edit;
    public $abrir = false;
    public $open_crear = false;

    protected $rules = [
        'Programa_edit.dia' => 'required',
        'Programa_edit.cantidad' => 'required',
        'Programa_edit.fecha'=> 'required',
    ];

    public function mount($id)
    {
    $this->Edit_Programacion = Cabecera::find(decrypt($id));
    }

    public function open_crear()
    {
     $this->open_crear = true;
    }

    function EditProgramacion(Programacione $Programa_edit)
    {
        $this->Programa_edit = $Programa_edit;

        $this->abrir = true;
    }
    // Botton que elimina el Dia de Programacion que se requiere.
    function EliminarProgramacion($id)
    {
        $elimanarProgrmacion = DB::table('programaciones')->where('id', $id)->delete();

        $this->emit('crear','Se a Elimnido el dia Programcion Correctamente');

        return redirect()->route('adm.Programacion.Produccion', encrypt($this->Edit_Programacion->id));
    }

    public function Crear_programacion()
    {
        $validar = $this->validate([
            'dias' => 'required',
            'cantidads' => 'required',
            'fechas' => 'required'
        ]);

        $creaProgramacion = Programacione::create([
          'cabecera_id' => $this->Edit_Programacion->id,
          'dia' => 'Dia'." ".$validar['dias'],
          'cantidad' => $validar['cantidads'],
          'fecha' => $validar['fechas'],
        ]);

        $this->emit('crear','Se a creado correctamente');

        return redirect()->route('adm.Programacion.Produccion', encrypt($this->Edit_Programacion->id));

    }

    function Update()
    {
        $this->validate();

        $this->Programa_edit->save();

        $this->reset('abrir');

       $this->emit('Actualizar', 'Se a actualizado correctamente');

       return redirect()->route('adm.Programacion.Produccion', encrypt($this->Edit_Programacion->id));
    }



    public function render()
    {
        return view('livewire.componentes.componente-programacion');
    }
}
