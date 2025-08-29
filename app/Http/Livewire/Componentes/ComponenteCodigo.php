<?php

namespace App\Http\Livewire\Componentes;

use Livewire\Component;
use App\Models\Cabecera;
use App\Models\Produccione;
use Illuminate\Support\Facades\DB;

class ComponenteCodigo extends Component
{
    public $Componente;
    public $abrir = false;
    public $Componente_edit;

    protected $rules = [
        'Componente_edit.cantidad' => 'required',
        'Componente_edit.fecha'=> 'required',
    ];

    // Consulta de los datos generales.
    public function mount($id)
    {
    $this->Componente = Cabecera::find(decrypt($id));
    }

    //Abrir el modal para editar la programacion
    function EditProgramacion(Produccione $Componente_edit)
    {
        $this->Componente_edit = $Componente_edit;

        $this->abrir = true;
    }

    //actualizar los campos requerido.
    function Update()
    {
        $this->validate();

        $this->Componente_edit->save();

        $this->reset('abrir');

       $this->emit('Actualizar', 'Se a actualizado correctamente');

       return redirect()->route('adm.Componente.editar', encrypt($this->Componente->id));
    }

  //Eliminar los compomentes para el armando de combo
    function EliminarComponentes($id)
    {
        $elimanarComponente = DB::table('producciones')->where('id', $id)->delete();

        $this->emit('Actualizar','Se a Elimnido exitosamente');

        return redirect()->route('adm.Componente.editar', encrypt($this->Componente->id));
    }

    public function render()
    {
        return view('livewire.componentes.componente-codigo');
    }
}
