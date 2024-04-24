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
          'id' => $this->id,
          'OT' => $this->codigo,
          'Cliente' => $this->Clientes->social_reason,
          'Proveedor' => $this->Proveedores->social_reason,
          'otcliente' => $this->otcliente,
          'solicitud' => $this->solicitud,
          'fecha'  => $this->fecha,
          'Guias' => $this->GuiaMaquilas->n_guia
        ];
    }
}
