<?php

namespace App\Http\Livewire\Maquila;

use App\Models\Guia_remicion;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class GuiaReposicionOperacionaMaquila extends Component
{

    public $Guias_ReposisionOperacion;

    public function mount($id)
    {
       $this->Guias_ReposisionOperacion = Guia_remicion::find(decrypt($id));
    }

    public function Confirmar_Reposicion()
    {
      $cambio_esatdo = DB::table('guia_remicions')->where('id', $this->Guias_ReposisionOperacion->id)->update(['estado' => 8, 'user_id' => auth()->user()->id]);

      $this->emit('Success', 'Se ha confirmado exitosamente');

      return redirect()->route('adm.Guias.Maquila.index');
    }

    public function render()
    {
        return view('livewire.maquila.guia-reposicion-operaciona-maquila');
    }
}
