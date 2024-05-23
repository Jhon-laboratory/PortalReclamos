<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class apiMaquilaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
       return [
        'ot' => $this->Cabecera->codigo,
        'cliente' => $this->Cabecera->Clientes->social_reason,
        'proveedor' => $this->Cabecera->Proveedores->social_reason,
        'n_guia' => $this->n_guia,
        'attributes' => function (){
            $comentario = [];
          foreach ($this->Trabajoxhora_avances as $comentario) {
            $comentario[] = $comentario->avances;
          }
          return $comentario;
        },
         //'sku' => $this->Trabajoxhora_avances->ComponentedeAvances->sku,
         //'cantidad' => $this->Trabajoxhora_avances->avances,
            //   'fecha_vencimiento'  => $this->Trabajoxhora_avances->ComponentedeAvances->fecha_vencimiento,
            //   'empaque' => $this->Trabajoxhora_avances->ComponentedeAvances->avances->empaque,

       ];

    }
}
