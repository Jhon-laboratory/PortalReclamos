{{-- @push('styles')
    <link rel="stylesheet" href="{{ asset('css/Firma.css') }}">
@endpush --}}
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
                                <h2>Guia de Remisión Operacion a Maquila</h2>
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
                                              {{ $Inf->codigo }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">N° de Guia</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                              {{ $Inf->GuiaMaquilas->n_guia }}
                                            </div>
                                        </div>
                                    </div>

                                    @if ($Inf->solicitud == 'Trabajo x hora')
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">N° de orden Infor</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                              {{$Inf->Picking}}
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Cantidad</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                               {{ $Inf->cantidad }} {{ $Inf->cj_un }}
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Proveedor</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                 {{ $Inf->proveedores->social_reason }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Fechas de la Actividad</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                    {{ $Inf->fecha }}
                                                </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500"> Cliente</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Inf->Clientes->social_reason }}
                                               </div>
                                        </div>
                                    </div>

                                    @isset($Inf->otcliente)
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">OT-Cliente</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Inf->otcliente }}
                                                </div>
                                        </div>
                                    </div>
                                    @endisset

                                    @if ($Inf->solicitud == 'Trabajo x hora')
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Solicitud</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Inf->solicitud }}
                                                </div>
                                        </div>
                                    </div>
                                    @else

                                    @endif

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Actividad</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                @foreach ( $Inf->Tarifarios as $activid )
                                                    <li>{{ $activid->actividad }}</li>
                                                @endforeach
                                               </div>
                                        </div>
                                    </div>


                                    @if ($Inf->solicitud == 'Trabajo x hora')

                                    @else
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Codigo a crear</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Inf->CodigoF->codigo }}
                                                </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Descripción</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Inf->CodigoF->descripcion }}
                                                </div>
                                        </div>
                                    </div>
                                     @endif



                                    @if ($Inf->solicitud == 'Trabajo x hora')

                                    @else
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Ean 13</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Inf->ean13 }}
                                                </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Ean 14</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                                {{ $Inf->ean14 }}
                                                </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Pvp</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                               $ {{ $Inf->pvp }}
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
                                                <th>Descripción</th>
                                                <th>Cantidad</th>
                                                <td>Empaque</td>
                                                <th>Fecha de vencimiento</th>
                                            </thead>
                                            <tbody>
                                                @if ($Inf->solicitud == "Trabajo x hora")
                                                 @foreach ($Api as $api)
                                            <tr>
                                                    <td style="color: black">
                                                     {{ $api['sku'] }}
                                                    </td>
                                                    <td style="color: black">
                                                    {{ $api['description'] }}
                                                       </td>
                                                    <td style="color: black">
                                                    {{ $api['totalQuantity'] }}
                                                    </td>
                                                    <td style="color: black">
                                                    {{ $api['measure'] }}
                                                    </td>
                                                    <td style="color: black">
                                                    @foreach ( $api['lots'] as $fecha )
                                                        {{ $fecha['value'] }}
                                                    @endforeach
                                                    </td>
                                                </tr>
                                             @endforeach
                                             @if ($Inf->Clientes->social_reason == "QUALA")
                                            @foreach ($Inf->Componentes as $Component)
                                            <tr>
                                                <td style="color: black">
                                                    {{ $Component->Codigos->codigo }}
                                                </td>
                                                <td style="color: black">
                                                    {{ $Component->Codigos->descripcion }}
                                                 </td>
                                                 <td style="color: black">
                                                    <input type="number" class="form-control rounded" wire:model.defer="avance.{{ $Component->id }}">
                                                 </td>
                                                 <td style="color: black">
                                                    {{ $Component->fecha }}
                                                </td>
                                            </tr>
                                            @endforeach
                                            @endif
                                            @else
                                            @foreach ($Inf->Componentes as $Component)
                                                <tr>
                                                    <td style="color: black">
                                                     {{ $Component->Codigos->codigo }}
                                                    </td>
                                                    <td style="color: black">
                                                        {{ $Component->Codigos->descripcion }}
                                                       </td>
                                                    <td style="color: black">
                                                        {{ $Component->cantidad }}
                                                    </td>
                                                    <td style="color: black">
                                                      {{ $Component->empaque }}
                                                    </td>
                                                    <td style="color: black">
                                                        {{ $Component->fecha }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                           @endif
                                        </tbody>
                                        </table>
                                        </div>
                                    </div>
                                </fieldset>
                                @if ($Inf->solicitud == "Trabajo x hora")
                                <div class="text-center">
                                    <x-jet-button wire:click='GuardarComponente' wire:loading.attr='disabled' wire:target='GuardarComponente' class="disabled:opacity-60" class="mt-4">Confirmar Acciones
                                    </x-jet-button>
                                </div>
                                @if ($Inf->Clientes->social_reason == "QUALA ECUADOR S.A.")
                                <div class="text-center">
                                    <x-jet-button wire:click='EntregaQuala' wire:loading.attr='disabled' wire:target='EntregaQuala' class="disabled:opacity-60" class="mt-4">Confirmar Acción
                                    </x-jet-button>
                                </div>
                                @endif
                                @else
                                <div class="text-center">
                                    <x-jet-button wire:click='saveSignature' wire:loading.attr='disabled' wire:target='saveSignature' class="disabled:opacity-60" class="mt-4">Confirmar Acciones
                                    </x-jet-button>
                                </div>
                                @endif

                            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
</div>
@push('scripts')
<script>
   Livewire.on('mensaje', function(message){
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

