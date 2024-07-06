<div>
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Plataforma de Maquila</h3>
                </div>

                <div class="title_right">
                    <div class="col-md-5 col-sm-5 form-group pull-right top_search">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search for...">
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button">Go!</button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="clearfix"></div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2>Guia de Remisión Confirmación Operación a Maquila .</h2>
                                <div class="clearfix"></div>
                            </div>

                            <div class="x_content">
                                <fieldset class="border border-2 mt-3">
                                    <legend class="rounded w-50 d-none d-sm-block float-none bg-lead-500 text-white ps-5 ms-4">Datos Generales</legend>
                                        <legend class="rounded float-none d-sm-none bg-lead-500 text-white fs-6 p-1">Datos Generales</legend>
                                    <div class="ms-4">
                                <div class="row">
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Orden de trabajo</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                              {{ $Maquila->Cabecera->codigo }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">N° de Guia</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                              {{ $Maquila->n_guia }}
                                            </div>
                                        </div>
                                    </div>

                                    @if ($Maquila->Cabecera->solicitud == 'Trabajo x hora')
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Orden Infor</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                               {{ $Maquila->Cabecera->Picking}}
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Cantidad</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                               {{ $Maquila->Cabecera->cantidad }} {{ $Maquila->Cabecera->cj_un }}
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Proveedor</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                 {{ $Maquila->Cabecera->proveedores->social_reason }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Fechas de la Actividad</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                    {{ $Maquila->Cabecera->fecha }}
                                                </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500"> Cliente</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Maquila->Cabecera->Clientes->social_reason }}
                                               </div>
                                        </div>
                                    </div>

                                    @isset($Maquila->Cabecera->otcliente)
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">OT-Cliente</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Maquila->Cabecera->otcliente }}
                                                </div>
                                        </div>
                                    </div>
                                    @endisset

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Actividad</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                @foreach ( $Maquila->Cabecera->Tarifarios as $activid )
                                                    <li>{{ $activid->actividad }}</li>
                                                @endforeach
                                               </div>
                                        </div>
                                    </div>

                                     @isset($Maquila->asn)
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">N° ASN</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                               {{ $Maquila->asn}}
                                            </div>
                                        </div>
                                    </div>
                                     @endisset

                                    @if ($Maquila->Cabecera->solicitud == 'Trabajo x hora')
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Solicitud</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Maquila->Cabecera->solicitud }}
                                                </div>
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Codigo a crear</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Maquila->Cabecera->CodigoF->codigo }}
                                                </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Descripción</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Maquila->Cabecera->CodigoF->descripcion }}
                                                </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Ean 13</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Maquila->Cabecera->ean13 }}
                                                </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Ean 14</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Maquila->Cabecera->ean14 }}
                                                </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Pvp</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                $ {{ $Maquila->Cabecera->pvp }}
                                                </div>
                                        </div>
                                    </div>

                                    @endif
                                 </div>
                                </fieldset>
                            {{-- <form action="{{ route('adm.Guias.Maquila.update', $Maquila->id) }}" method="POST">
                                @method('PUT')
                                @csrf --}}
                                <fieldset class="border border-2 mt-3">
                                    <legend class="rounded w-50 d-none d-sm-block float-none bg-lead-500 text-white ps-5 ms-4">Detalles de compomentes</legend>
                                        <legend class="rounded float-none d-sm-none bg-lead-500 text-white fs-6 p-1">Detalles de compomentes</legend>
                                    <div class="ms-4">

                                        <table class="table w-100 text-green-400">
                                               @if ($Maquila->Cabecera->solicitud == 'Trabajo x hora')
                                               <thead>
                                                <th>Sku</th>
                                                <th>Descripción</th>
                                                <th>Cantidad Avances</th>
                                            </thead>
                                            <tbody>
                                                @foreach ($Maquila->xhoras_avances as $xhoras )
                                                <tr>
                                                    <td style="color: black">
                                                    {{ $xhoras->ComponentedeAvances->sku }}
                                                    </td>
                                                    <td style="color: black">
                                                    {{ $xhoras->ComponentedeAvances->descripcion }}
                                                    </td>
                                                    <td style="color: black">
                                                      {{ $xhoras->avances }}
                                                    </td>
                                                </tr>
                                               @endforeach
                                               @else
                                               <thead>
                                                <th>Cantidad</th>
                                                <th>Empaque</th>
                                                <th>Fecha de vencimiento</th>
                                            </thead>
                                            <tbody>
                                             @foreach ($Maquila->Avances_Maquila as $Maquilas)
                                                <tr>
                                                    <td style="color: black">
                                                     {{ $Maquilas->Cantidad_avance }}
                                                    </td>
                                                    <td style="color: black">
                                                        {{ $Maquilas->unidades_caja }}
                                                       </td>
                                                    <td style="color: black">
                                                        {{ $Maquilas->fecha_vencimiento }}
                                                    </td>

                                                </tr>
                                            @endforeach
                                            @endif
                                        </tbody>
                                        </table>
                                        <div class="col-sm-12 col-md-12 pb-2">
                                            <label class="form-label text-orange-500">Observaciones:</label>
                                            <textarea name="Observacion" id="" class="form-control"></textarea>
                                        </div>

                                    </div>
                                </fieldset>
                                <div class="text-center">
                                    <x-jet-button wire:click="Confirmar_operacion" wire:loading.attr='disabled' wire:target='Confirmar_operacion' class="disabled:opacity-60" class="mt-4">
                                     <div wire:loading>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    <span >Loading...</span>
                                    </div>
                                    <div wire:loading.remove>
                                       Confirmar Acciones
                                    </div>
                                    </x-jet-button>
                                </div>
                            <!-- </form> -->

                    </div>
        </div>
    </div>
    </div>
    </div>
    </div>
</div>
@push('scripts')
<script>
Livewire.on('Errores', function(message){
   Swal.fire({
   position: "center",
   icon: "error",
   title: message,
   showConfirmButton: false,
   timer: 2600
 });
});
 </script>
@endpush

