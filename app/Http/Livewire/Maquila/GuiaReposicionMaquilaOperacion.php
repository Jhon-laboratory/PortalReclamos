<?php

namespace App\Http\Livewire\Maquila;

use Livewire\Component;
use App\Models\Guia_remicion;
use Illuminate\Support\Facades\DB;

class GuiaReposicionMaquilaOperacion extends Component
{

    public $GuiaReposiconesMaquila;

    public function mount($id)
    {
       $this->GuiaReposiconesMaquila = Guia_remicion::find(decrypt($id));
    }

    public function ConfirmaEntregaReposicion()
    {
      $ConfirmacionMaquila = DB::table('Guia_remicions')->where('id', $this->GuiaReposiconesMaquila->id)->update(['estado' => 9, 'user_id_confirmar' => auth()->user()->id]);

      $this->emit('Success','Se a confirmado correctamente');

      return redirect()->route('adm.Guias.confirmacion.maquila.index');
    }

    public function render()
    {
        return view('livewire.maquila.guia-reposicion-maquila-operacion');
    }
}
