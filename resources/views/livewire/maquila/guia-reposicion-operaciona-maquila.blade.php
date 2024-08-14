<div>
<div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Plataforma de Maquila - Reposiciones/Novedades</h3>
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
                                <h2>Guia de Reposicion de Operacion a Maquila.</h2>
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
                                              {{ $Guias_ReposisionOperacion->Cabecera->codigo }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">N° de Guia</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                              {{ $Guias_ReposisionOperacion->n_guia }}
                                            </div>
                                        </div>
                                    </div>

                                    @if ($Guias_ReposisionOperacion->Cabecera->solicitud == 'Trabajo x hora')
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Orden Infor</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                               {{ $Guias_ReposisionOperacion->Cabecera->Picking}}
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Cantidad</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                               {{ $Guias_ReposisionOperacion->Cabecera->cantidad }} {{ $Guias_ReposisionOperacion->Cabecera->cj_un }}
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Proveedor</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                 {{ $Guias_ReposisionOperacion->Cabecera->proveedores->social_reason }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Fechas de la Actividad</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                    {{ $Guias_ReposisionOperacion->Cabecera->fecha }}
                                                </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500"> Cliente</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Guias_ReposisionOperacion->Cabecera->Clientes->social_reason }}
                                               </div>
                                        </div>
                                    </div>

                                    @isset($Guias_ReposisionOperacion->Cabecera->otcliente)
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">OT-Cliente</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Guias_ReposisionOperacion->Cabecera->otcliente }}
                                                </div>
                                        </div>
                                    </div>
                                    @endisset

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Actividad</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                @foreach ( $Guias_ReposisionOperacion->Cabecera->Tarifarios as $activid )
                                                    <li>{{ $activid->actividad }}</li>
                                                @endforeach
                                               </div>
                                        </div>
                                    </div>

                                    @if ($Guias_ReposisionOperacion->Cabecera->solicitud == 'Trabajo x hora')
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">N° ASN</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                               {{ $Guias_ReposisionOperacion->asn}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Solicitud</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Guias_ReposisionOperacion->Cabecera->solicitud }}
                                                </div>
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Codigo a crear</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Guias_ReposisionOperacion->Cabecera->CodigoF->codigo }}
                                                </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Ean 13</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Guias_ReposisionOperacion->Cabecera->ean13 }}
                                                </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Ean 14</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Guias_ReposisionOperacion->Cabecera->ean14 }}
                                                </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Pvp</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                $ {{ $Guias_ReposisionOperacion->Cabecera->pvp }}
                                                </div>
                                        </div>
                                    </div>

                                    @endif
                                 </div>
                                </fieldset>
                                <fieldset class="border border-2 mt-3">
                                    <legend class="rounded w-50 d-none d-sm-block float-none bg-lead-500 text-white ps-5 ms-4">Detalles de compomentes</legend>
                                        <legend class="rounded float-none d-sm-none bg-lead-500 text-white fs-6 p-1">Detalles de compomentes</legend>
                                    <div class="ms-4">
                                     <div class="table-responsive">
                                        <table class="table w-100 text-green-400">
                                               <thead>
                                                <th>Sku</th>
                                                <th>Cantidad</th>
                                                <th>Empaque</th>
                                                <th>Estado</th>
                                                <th>Fecha de Reporte</th>
                                            </thead>
                                            <tbody>
                                                @foreach ( $Guias_ReposisionOperacion->ReposicionesNovedades as $Reposicion )
                                                <tr>
                                                    <td style="color: black">
                                                     {{ $Reposicion->sku }}
                                                    </td>
                                                    <td style="color: black">
                                                    {{ $Reposicion->cantidad }}
                                                    </td>
                                                    <td style="color: black">
                                                    {{ $Reposicion->caj_uni }}
                                                    </td>
                                                   <td style="color: black">
                                                    {{ $Reposicion->estado }}
                                                   </td>
                                                   <td style="color: black">
                                                    {{ $Reposicion->created_at->format('Y-m.d') }}
                                                   </td>
                                                </tr>
                                                @endforeach
                                        </tbody>
                                        </table>
                                        </div>
                                        </div>
                                        <!-- <div class="col-sm-12 col-md-12 pb-2">
                                            <label class="form-label text-orange-500">Observaciones:</label>
                                            <textarea name="Observacion" id="" class="form-control"></textarea>
                                        </div> -->
                                </fieldset>
                                <div class="text-center">
                                    <x-jet-button wire:click="Confirmar_Reposicion" wire:loading.attr='disabled' wire:target='Confirmar_Reposicion' class="disabled:opacity-60" class="mt-4">
                                     <div wire:loading>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    <span >Loading...</span>
                                    </div>
                                    <div wire:loading.remove>
                                       Confirmar Acciones
                                    </div>
                                    </x-jet-button>
                                </div>

                    </div>
        </div>
    </div>
    </div>
    </div>
    </div>
</div>
@push('scripts')
<script>
Livewire.on('Success', function(message){
   Swal.fire({
   position: "top-end",
   icon: "success",
   title: message,
   showConfirmButton: false,
   timer: 1200
 });
 });
 </script>
@endpush
