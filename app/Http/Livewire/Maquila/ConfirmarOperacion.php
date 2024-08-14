<?php

namespace App\Http\Livewire\Maquila;

use GuzzleHttp\Client;
use Livewire\Component;
use App\Models\Guia_remicion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificacionGuiasAvances;

class ConfirmarOperacion extends Component
{
   public $Maquila;
   public $Observacion;

    public function mount($id)
    {
        $this->Maquila = Guia_remicion::find(decrypt($id));
    }

    public function Confirmar_operacion()
    {
        if ($this->Maquila->Cabecera->solicitud == 'Trabajo x hora') {
            $clients = new Client();

            $url = "https://jorgemaquilawebapitst.azurewebsites.net/api/asn/RANSA_TST_RANSA_TST_SCE_PRD_0_wmwhse3/{$this->Maquila->asn}";

            $opciones = [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'x-api-key' =>  '41852176-1698-4410-975b-c824775ffc11', // Ajusta según tus necesidades
                ],
            ];

            $respuesta = $clients->request('GET', $url, $opciones);
            $datosRespuesta = $respuesta->getBody()->getContents();
            $api1 = json_decode($datosRespuesta, true);
            $estado = $api1['status'];
            if ($estado == 15) {
              $this->emit('mensaje', 'Validado correctamente.');
              return redirect()->route('adm.Guias.Maquila.index');
            } else {
              $this->emit('Errores', 'Debe terminar de validar en el Infor.');
            }

          } else {

          $Actualizar = DB::table('guia_remicions')
          ->where('id', $this->Maquila->id)
          ->update(['user_id' => auth()->user()->id,
            'observacion' => $this->Observacion,
            'estado' => 5]);

            foreach ($this->Maquila->Cabecera->Clientes->users as $correoCliente) {
                $Cliente[] = $correoCliente->email;
              }

            //Generar un aviso de correo de las guias ya firmada para el cliente y proveedor y operacion.
            Mail::to($Cliente)->cc('SMontenegroT@ransa.net')->send(new NotificacionGuiasAvances($this->Maquila->id));

            return redirect()->route('adm.Guias.Maquila.index');
        }

    }

    public function render()
    {
        return view('livewire.maquila.confirmar-operacion');
    }
}
