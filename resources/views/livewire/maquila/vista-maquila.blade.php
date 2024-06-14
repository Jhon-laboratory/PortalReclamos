<div>
@push('styles')
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.0.1/dist/css/multi-select-tag.css">
@endpush
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Orden de Trabajo</h3>
                </div>

                <div class="title_right">
                    {{-- <div class="col-md-5 col-sm-5 form-group pull-right top_search">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search for...">
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button">Go!</button>
                            </span>
                        </div>
                    </div> --}}
                </div>
            </div>

            <div class="clearfix"></div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2>Actividad pendiente</h2>
                                <ul class="nav navbar-right panel_toolbox">
                                    {{-- <li>
                                        <x-jet-button type="button" data-bs-toggle="modal"
                                            data-bs-target="#exampleModal"><i class="fa fa-solid fa-eye"></i> Evidencia
                                        </x-jet-button>
                                    </li> --}}
                                </ul>
                                <div class="clearfix"></div>
                            </div>
                            <div id="previewsimg">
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
                                    @if ($Inf->solicitud == 'Trabajo x hora')
                                    <div class="col-sm-12 col-md-3">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1"
                                                class="form-label text-lead-500">Picking</label>
                                            <div class="text-orange-500 fw-bold fs-6">
                                               {{ $Inf->Picking }}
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
                            @if ($Inf->solicitud == 'Trabajo x hora')

                            @else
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
                                                <th>Fecha de vencimiento</th>
                                            </thead>
                                            <tbody>

                                                {{-- @foreach ($Inf->Componente_infor as $Componente)
                                                <tr>
                                                    <td style="color: black">
                                                     {{ $Componente->sku }}
                                                    </td>
                                                    <td style="color: black">
                                                        {{ $Componente->descripcion }}
                                                       </td>
                                                    <td style="color: black">
                                                        {{ $Componente->cantidad }}
                                                    </td>
                                                    <td style="color: black">
                                                        {{ $Componente->fecha_vencimiento }}
                                                    </td>
                                                </tr>
                                            @endforeach --}}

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
                                                        {{ $Component->fecha }}
                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                        </table>
                                        </div>
                                    </div>
                                    {{-- @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach --}}
                                </fieldset>
                                @endif

                                <fieldset class="border border-2 mt-3">
                                    <legend class="rounded w-50 d-none d-sm-block float-none bg-lead-500 text-white ps-5 ms-4">Pasos a Seguir</legend>
                                        <legend class="rounded float-none d-sm-none bg-lead-500 text-white fs-6 p-1">Pasos a Seguir</legend>
                                    <div class="ms-4">
                                        <table class="table w-100 text-green-400">
                                           <div class="row">
                                            <div class="col-sm-12 col-md-6">
                                               <p style="white-space: pre-line; color:black; font-size: 15px">{{ $Inf->Pasoapaso->descripcion }}</p>
                                            </div>
                                            <div class="col-sm-12 col-md-6">
                                            <div class="text-center rounded">
                                               @if ($Inf->solicitud == 'Trabajo x hora')
                                               @if (!is_null($Inf->Pasoapaso->imagen))
                                               <img src="{{ asset('storage/PasoapasoTrabajoxhora/'.trim($Inf->Pasoapaso->imagen)) }}" class="card-img-top"  style="width: 60%; height:60%;" alt="imagen paso a paso">
                                               @else
                                                <p>No hay Imagenes</p>
                                               @endif
                                               @else
                                              <img src="{{ asset('storage/Pasoapaso/'.trim($Inf->Pasoapaso->imagen)) }}" class="card-img-top"  style="width: 60%; height:60%;" alt="imagen paso a paso">
                                              @endif
                                            </div>
                                        </div>
                                    </div>
                                        </table>
                                    </div>
                                    {{-- @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach --}}
                                </fieldset>

                                @if ($Inf->solicitud == 'Trabajo x hora')

                                @else
                                <fieldset class="border border-2 mt-3">
                                    <legend class="rounded w-50 d-none d-sm-block float-none bg-lead-500 text-white ps-5 ms-4">Programación del Supervisor</legend>
                                        <legend class="rounded float-none d-sm-none bg-lead-500 text-white fs-6 p-1">Programación del Supervisor</legend>
                                    <div class="ms-4">
                                        <div class="table-responsive">
                                        <table class="table w-100 text-green-400">
                                            <thead>
                                            <tr>
                                                <th class="text-center">Dias</th>
                                                <th class="text-center">Cantidad programada</th>
                                                <th class="text-center">Fecha</th>
                                                <th class="text-center">Observación</th>
                                                <th class="text-center">check</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                          @foreach ($Inf->Programa as $Programacion)
                                                <tr>
                                                    <td class="text-center" style="color: black">
                                                         {{ $Programacion->dia }}
                                                    </td>
                                                    <td class="text-center" style="color: black">
                                                        {{ $Programacion->cantidad }}
                                                    </td>
                                                    <td class="text-center" style="color: black">
                                                        {{ $Programacion->fecha }}
                                                    </td>
                                                    <td class="text-center">
                                                        <p style="white-space: pre-line; color:black;">{{ $Programacion->observacion }}</p>
                                                    </td>
                                                    @if (now()->format('Y-m-d') ===  $Programacion->fecha )
                                                    <td class="ps-5">
                                                        <div class="form-check">
                                                            <input type="checkbox" wire:model="Programacion" value="{{ $Programacion->id }}"
                                                                class="form-check-input text-green-500">
                                                        </div>

                                                    </td>
                                                    @else

                                                    @endif

                                                </tr>
                                             @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    </div>
                                </fieldset>
                                @endif

                                <fieldset class="border border-2 mt-3">
                                    <legend class="rounded w-50 d-none d-sm-block float-none bg-green-500 text-white ps-5 ms-4">Reporte de Avance</legend>
                                        <legend class="rounded float-none d-sm-none bg-green-500 text-white fs-6 p-1">Reporte de Avance</legend>
                             <div class="ms-4">
                             <div class="table-responsive">
                            <table class="table w-100">
                                @if ($Inf->solicitud == 'Trabajo x hora')
                                 <tr>
                                    <th>
                                        Sku
                                    </th>
                                    <th>
                                        Descripción
                                    </th>
                                    <th>
                                        Cantidad
                                    </th>
                                    <th>
                                        Fecha de Vencimiento
                                    </th>
                                    <th>
                                        Actividades
                                    </th>
                                    <th>
                                        Avances
                                    </th>
                                 </tr>
                                 {{-- @foreach ($Inf->Componente_infor as $Componente) --}}
                                 <tr>
                                  <td>
                                    <select class="form-select rounded" style="width: auto;" wire:model="Skus" name="" id="Skus">
                                     <option value="">Seleccoinar</option>
                                     @foreach ($Inf->Componente_infor as $Componente)
                                        <option value="{{$Componente->id}}">{{$Componente->sku}}</option>
                                     @endforeach
                                    </select>
                                  </td>
                                  <td>
                                    <label for="">
                                        @if (!is_null($Skus))
                                        @foreach ( $Codigos as $Codigo )
                                        {{$Codigo->descripcion}}
                                        @endforeach
                                        @else

                                        @endif
                                    </label>
                                    {{-- {{$Componente->descripcion}} --}}
                                  </td>
                                  <td>
                                  <label for="" class="form-label">
                                        @if (!is_null($Skus))
                                        @foreach ( $Codigos as $Codigo )
                                        {{$Codigo->cantidad}}
                                        @endforeach
                                        @else

                                        @endif
                                    </label>
                                    {{-- {{$Componente->cantidad}} --}}
                                  </td>
                                  <td>
                                  <label for="" class="form-label">
                                        @if (!is_null($Skus))
                                        @foreach ( $Codigos as $Codigo )
                                        {{$Codigo->fecha_vencimiento}}
                                        @endforeach
                                        @else

                                        @endif
                                    </label>
                                    {{-- {{$Componente->fecha_vencimiento}} --}}
                                  </td>
                                  <td>
                                    <div wire:ignore>
                                    <select id="Select-multiple" wire:model.defer='Actividades' multiple>
                                     <option>Seleccionar</option>
                                     @foreach ($actividadRealizada as $realizado )
                                         <option value="{{$realizado->id}}">{{$realizado->actividad}}</option>
                                     @endforeach
                                    </select>
                                    </div>
                                  </td>
                                  <td>
                                    <input type="text" style="width: auto;" wire:model.defer='datoavance' class="form-control rounded">
                                  </td>
                                  {{-- @if ($Actividades == '36')
                                  <td>
                                    <input type="time" class="form-control rounded">
                                  </td>
                                  @else

                                  @endif --}}
                                  </tr>
                                 {{-- @endforeach --}}
                                 <div>
                                </div>
                                 </table>
                                 </div>
                                 </div>

                                 <div class="col-md-12 col-sm-6 d-flex justify-content-end">
                                <button class="btn btn-sm bg-green-500 text-white" wire:click='GuardarAvanceTrabajoxhora' wire:loading.attr='disabled' wire:target='GuardarAvanceTrabajoxhora' class="disabled:opacity-60">Guardar</button>
                                </div>
                                @else
                                <tbody>
                                @foreach ( $Avances as $index => $Avance )
                                <tr>
                                    <td class="text-center">
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('codigo') is-invalid @enderror" style="width: 180px" wire:model='Avances.{{ $index }}.cantidades' placeholder="Cantidad de avances" type="number" id="floatingInput">
                                           <label for="floatingInput" class="text-lead-500">Cantidad de avances</label>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <div class="form-floating">
                                            <select class="form-select input @error('Empaque') is-invalid @enderror" wire:model='Avances.{{ $index }}.cjun' style="width: 230px" id="floatingSelect">
                                                <option selected>Seleccionar una opcion</option>
                                                <option value="Caja">Caja</option>
                                                <option value="Unidad">Unidad</option>
                                                <option value="Display">Display</option>
                                              </select>
                                              <label for="floatingSelect" class="text-lead-900">Empaque</label>
                                        </div>
                                    </td>

                                     <td>
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('fecha') is-invalid @enderror" wire:model='Avances.{{ $index }}.fecha' style="width: 180px" placeholder="Fecha de Vencimiento" type="date" id="floatingInput">
                                           <label for="floatingInput" class="text-lead-500">Fecha de Vencimiento</label>
                                        </div>
                                    </td>

                                    <td>
                                        <button class="btn btn-sm btn-danger mt-3" wire:click.prevent='QuitarCampos({{ $index }})'>Eliminar</button>
                                    </td>
                                </tr>
                                @endforeach
                             </tbody>
                             <div>
                             </div>
                            </table>
                             </div>
                             </div>

                             <div class="col-md-6 col-sm-6">
                                <button class="btn btn-sm" wire:click.prevent='CamposAvances'><i class="fa-solid fa-plus" style="color: #27b050;"></i> Agregar campos</button>
                             </div>
                             <div class="col-md-6 col-sm-6 d-flex justify-content-end">
                                <button class="btn btn-sm bg-green-500 text-white" wire:click='GuardarAvance' wire:loading.attr='disabled' wire:target='GuardarAvance' class="disabled:opacity-60">Guardar</button>
                             </div>
                             @endif
                                </fieldset>

                                <fieldset class="border border-2 mt-3">
                                    <legend class="rounded w-50 d-none d-sm-block float-none bg-green-500 text-white ps-5 ms-4">Tabla de visualización por el dia actual</legend>
                                        <legend class="rounded float-none d-sm-none bg-green-500 text-white fs-6 p-1">Tabla de visualización por el dia actual</legend>
                                        <div class="ms-4">
                                            <div class="table-responsive">
                                           <table class="table w-100 text-center">
                                            @if ($Inf->solicitud == 'Trabajo x hora')
                                            <tr>
                                              <th>
                                                Codigos
                                              </th>
                                              <th>
                                                Descripcion
                                              </th>
                                              <th>
                                                Cantidad
                                              </th>
                                              <th>
                                                Actividades
                                            </th>
                                            <td>
                                                Cantidad Avance
                                            </td>
                                            <td>
                                                Cantidad Restante
                                            </td>
                                            </tr>
                                            @foreach ($ComponenteAvances as $Avance )
                                            @if (isset($Avance->Avances_Trabajoxhora[0]->avances) == false)

                                            @else
                                            <tr>
                                            <td>
                                            {{$Avance->sku}}
                                            </td>
                                            <td>
                                            {{$Avance->descripcion}}
                                            </td>
                                            <td>
                                            {{$Avance->cantidad}}
                                            </td>
                                            <td>
                                                @foreach ( $Avance->Tarifarios as $activi )
                                                <li>
                                                {{$activi->actividad}}
                                                </li>
                                                @endforeach
                                            </td>
                                            <td>
                                            @foreach ($Avance->Avances_Trabajoxhora as $value)
                                                @php
                                                  $total = $value->avances;

                                                  echo $total;
                                                @endphp
                                            @endforeach
                                            </td>
                                            <td>
                                               @php
                                                   $valor2 = $Avance->cantidad;
                                                   $suma = 0;
                                                   $valor = [];
                                                   foreach ($Avance->Avances_Trabajoxhora as $key) {
                                                    if (!in_array($key->avances, $valor)) {
                                                        $suma += $key->avances;
                                                    }
                                                   }
                                                 $falta = $valor2 - $suma;
                                                  echo  $falta;
                                               @endphp
                                            </td>
                                            </tr>
                                            @endif
                                            @endforeach
                                            @else

                                            <tr>
                                                <th>
                                                    Dia
                                                </th>
                                                <th>
                                                    Avance
                                                </th>
                                                <th>
                                                    fecha de Vencimiento
                                                </th>
                                                <th>
                                                    Acción
                                                </th>
                                            </tr>
                                            @if (!is_null($this->ValorPrevio))
                                                @foreach ($ValorPrevio as $Avances )
                                                <tr>
                                                    @if (now()->format('Y-m-d') == $Avances->created_at->format('Y-m-d'))
                                                    <th>
                                                        {{ $Avances->Avanceactividad->dia }}
                                                    </th>
                                                     <td>
                                                        {{ $Avances->avance_cantidad }} {{ $Avances->empaque }}
                                                    </td>
                                                    <td>
                                                        {{ $Avances->fecha_vencimiento }}
                                                    </td>
                                                    <td>
                                                      <button class="btn btn-sm btn-danger mt-3" wire:click='Eliminar_Anaces({{$Avances->id}})'>Eliminar</button>
                                                    </td>
                                                </tr>
                                                    @else

                                                    @endif
                                                </tr>
                                                @endforeach
                                                @else

                                            @endif
                                                <tr>
                                                    <th colspan="2">Saldo</th>
                                                    <td>
                                                        @if (!is_null($total))
                                                         {{ $total }}
                                                        @else

                                                        @endif

                                                    </td>
                                                </tr>

                                            @endif
                                            </table>
                                          </div>
                                        </div>

                                </fieldset>

                                <fieldset class="border border-2 mt-3">
                                    <legend class="rounded w-50 d-none d-sm-block float-none bg-green-500 text-white ps-5 ms-4">Reporte de Producctividad</legend>
                                        <legend class="rounded float-none d-sm-none bg-green-500 text-white fs-6 p-1">Reporte de Producctividad</legend>
                             <div class="ms-4">
                             <div class="table-responsive">
                            <table class="table w-100">
                             <tbody>
                             @foreach ( $Productividad as $index => $Productividads )
                                <tr>
                                    <td class="text-center">
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('hora_Inicio') is-invalid @enderror" wire:model="Productividad.{{ $index }}.hora_Inicio" placeholder="Hora de Inicio" type="time" id="floatingInput">
                                           <label for="floatingInput" class="text-lead-500">Hora de Inicio</label>
                                        </div>
                                    </td>
                                    <!-- <td class="text-center">
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('hora_pausa') is-invalid @enderror" wire:model.defer="hora_pausa" placeholder="Hora Pausa" type="time" id="floatingInput">
                                              <label for="floatingSelect" class="text-lead-900">Hora Pausa</label>
                                        </div>
                                    </td>-->
                                    <td class="text-center">
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('Hora_fin') is-invalid @enderror" wire:model="Productividad.{{ $index }}.Hora_fin" placeholder="Hora Fin" type="time" id="floatingInput">
                                              <label for="floatingSelect" class="text-lead-900">Hora fin</label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('personas1') is-invalid @enderror" wire:model="Productividad.{{ $index }}.personas1" style="width: auto" placeholder="N° de Persona" type="number" id="floatingInput">
                                           <label for="floatingInput" class="text-lead-500">N° de Persona</label>
                                        </div>
                                    </td>
                                    <!--<td>
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('avancce1') is-invalid @enderror" wire:model.defer="avance1" style="width: 400px" placeholder="Cantidad avance" type="number" id="floatingInput">
                                           <label for="floatingInput" class="text-lead-500">Cantidad avance</label>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('hora_reinicio') is-invalid @enderror" wire:model.defer="hora_reinicio"  placeholder="Hora Reinicio" type="time" id="floatingInput">
                                           <label for="floatingInput" class="text-lead-500">Hora reinicio</label>
                                        </div>
                                    </td>-->

                                    <!-- <td>
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('personal2') is-invalid @enderror" wire:model.defer="personal2" style="width: 400px" placeholder="N° de Persona" type="number" id="floatingInput">
                                           <label for="floatingInput" class="text-lead-500">N° de Persona</label>
                                        </div>
                                    </td> -->
                                    <td>
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('avancce2') is-invalid @enderror" wire:model="Productividad.{{ $index }}.avance2" style="width: auto" placeholder="Cantidad avance" type="number" id="floatingInput">
                                           <label for="floatingInput" class="text-lead-500">Cantidad avance</label>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-danger mt-3" wire:click.prevent='QuitarProductividad({{ $index }})'>Eliminar</button>
                                    </td>
                                </tr>
                                @endforeach
                             </tbody>
                            </table>
                             </div>
                             </div>
                             <div class="col-md-6 col-sm-6">
                                <button class="btn btn-sm" wire:click.prevent='CamposProductividad'><i class="fa-solid fa-plus" style="color: #27b050;"></i> Agregar campos</button>
                             </div>
                             <div class="col-md-6 col-sm-6 d-flex justify-content-end">
                                <button class="btn btn-sm bg-green-500 text-white" wire:click='GuardarProductividad' wire:loading.attr='disabled' wire:target='GuardarProductividad' class="disabled:opacity-60">Guardar</button>
                              </div>
                                </fieldset>

                                <fieldset class="border border-2 mt-3">
                                    <legend class="rounded w-50 d-none d-sm-block float-none bg-green-500 text-white ps-5 ms-4">Reporte de Muestreo</legend>
                                        <legend class="rounded float-none d-sm-none bg-green-500 text-white fs-6 p-1">Reporte de Muestreo</legend>
                             <div class="ms-4">
                                <div class="table-responsive">
                                <table class="table w-100 text-center">
                                    <div class="row">
                                    <tr>
                                        <div class="col-sm-4 col-md-4">
                                        <td>
                                            <div class="mt-3 text-center">
                                            <label class="label-control text-center">Muestra</label>
                                           </div>
                                        </td>
                                    </div>
                                        <div class="col-sm-6 col-md-6">
                                        <td>
                                            <div class="form-floating">
                                                <input class="form-control rounded @error('cantidad') is-invalid @enderror" wire:model.defer="cantidad_muestra" style="width: 200px" placeholder="Cantidad" type="number" id="floatingInput">
                                               <label for="floatingInput" class="text-lead-500">Cantidad</label>
                                            </div>
                                        </td>
                                    </div>
                                        <div class="col-sm-6 col-md-6">
                                        <td>
                                            <div class="form-floating">
                                                <select class="form-select input @error('cliente') is-invalid @enderror" wire:model.defer="empaque1" style="width: 200px" id="floatingSelect">
                                                    <option selected>Seleccionar</option>
                                                    <option value="Caja">Caja</option>
                                                    <option value="Unidad">Unidad</option>
                                                    <option value="Display">Display</option>
                                                  </select>
                                                  <label for="floatingSelect" class="text-lead-900">Empaque</label>
                                            </div>
                                        </td>
                                    </div>
                                    </tr>
                                    <tr>
                                        <div class="col-sm-6 col-md-6">
                                        <td>
                                            <div class="mt-3 text-center">
                                            <label class="label-control text-center">Aceptados</label>
                                           </div>
                                        </td>
                                    </div>
                                        <div class="col-sm-6 col-md-6">
                                        <td>
                                            <div class="form-floating">
                                                <input class="form-control rounded @error('cantidad_aceptada') is-invalid @enderror" style="width: 200px" wire:model.defer="cantidad_aceptada" placeholder="Cantidad" type="number" id="floatingInput">
                                               <label for="floatingInput" class="text-lead-500">Cantidad</label>
                                            </div>
                                        </td>
                                       </div>
                                        <div class="col-sm-6 col-md-6">
                                        <td>
                                            <div class="form-floating">
                                                <select class="form-select input @error('empaque2') is-invalid @enderror" style="width: 200px" wire:model.defer="empaque2" id="floatingSelect">
                                                    <option selected>Seleccionar</option>
                                                    <option value="Caja">Caja</option>
                                                    <option value="Unidad">Unidad</option>
                                                    <option value="Display">Display</option>
                                                  </select>
                                                  <label for="floatingSelect" class="text-lead-900">Empaque</label>
                                            </div>
                                        </td>
                                    </div>
                                    </tr>
                                    <tr>
                                        <div class="col-sm-6 col-md-6">
                                        <td>
                                            <div class="mt-3 text-center">
                                            <label class="label-control text-center">Rechazados</label>
                                           </div>
                                        </td>
                                    </div>
                                        <div class="col-sm-12 col-md-6">
                                        <td>
                                            <div class="form-floating">
                                                <input class="form-control rounded @error('cantidad_rechazo') is-invalid @enderror" style="width: 200px" wire:model.defer="cantidad_rechazo" placeholder="Cantidad" type="number" id="floatingInput">
                                               <label for="floatingInput" class="text-lead-500">Cantidad</label>
                                            </div>
                                        </td>
                                    </div>
                                        <div class="col-sm-12 col-md-6">
                                        <td>
                                            <div class="form-floating">
                                                <select class="form-select input @error('empaque3') is-invalid @enderror" style="width: 200px" wire:model.defer="empaque3" id="floatingSelect">
                                                    <option selected>Seleccionar</option>
                                                    <option value="Caja">Caja</option>
                                                    <option value="Unidad">Unidad</option>
                                                    <option value="Display">Display</option>
                                                  </select>
                                                  <label for="floatingSelect" class="text-lead-900">Empaque</label>
                                            </div>
                                        </td>
                                    </div>
                                        <div class="col-sm-12 col-md-6">
                                        <td>
                                            <div class="form-floating">
                                                <textarea class="form-control rounded" style="width: 250px" placeholder="Observación" wire:model='ObserRechazo' id="floatingTextarea"></textarea>
                                                <label for="floatingTextarea" class="text-lead-500">Observación</label>
                                            </div>
                                        </td>
                                    </div>
                                    </tr>
                                    <tr>
                                        <div class="col-sm-12 col-md-6">
                                        <td>
                                            <div class="mt-3 text-center">
                                            <label class="label-control">Reprocesados</label>
                                           </div>
                                        </td>
                                    </div>
                                        <div class="col-sm-12 col-md-6">
                                        <td>
                                            <div class="form-floating">
                                                <input class="form-control rounded @error('cantidad_reprocesado') is-invalid @enderror" style="width: 200px" wire:model.defer="cantidad_reprocesado" placeholder="Cantidad" type="number" id="floatingInput">
                                               <label for="floatingInput" class="text-lead-500">Cantidad</label>
                                            </div>
                                        </td>
                                    </div>
                                        <div class="col-sm-12 col-md-6">
                                        <td>
                                            <div class="form-floating">
                                                <select class="form-select input @error('empaque4') is-invalid @enderror" style="width: 200px" wire:model.defer="empaque4" id="floatingSelect">
                                                    <option selected>Seleccionar</option>
                                                    <option value="CJ">Caja</option>
                                                    <option value="UN">Unidad</option>
                                                    <option value="Display">Display</option>
                                                  </select>
                                                  <label for="floatingSelect" class="text-lead-900">Empaque</label>
                                            </div>

                                        </td>
                                        </div>
                                    </tr>
                                </div>
                                </table>
                              </div>
                              <div class="col-md-12 col-sm-12 d-flex justify-content-end mt-3">
                                <button class="btn btn-sm bg-green-500 text-white" wire:click='GuardarMuestreo' wire:loading.attr='disabled' wire:target='GuardarMuestreo' class="disabled:opacity-60">Guardar</button>
                              </div>
                             </div>
                                </fieldset>

                                <fieldset class="border border-2 mt-3">
                                    <legend class="rounded w-50 d-none d-sm-block float-none bg-green-500 text-white ps-5 ms-4">Reporte de Novedades</legend>
                                        <legend class="rounded float-none d-sm-none bg-green-500 text-white fs-6 p-1">Reporte de Novedades</legend>
                             <div class="ms-4">
                                <div class="table-responsive">
                                <table class="table w-100">
                                    {{--  @foreach ( $Novedades as $index=>$Novedad )  --}}
                                <tr>
                                  <td>
                                    <div class="form-floating">
                                        <select class="form-select input @error('Sku') is-invalid @enderror" wire:model.defer='Sku' style="width: 150px" id="floatingSelect">
                                            <option selected>Seleccionar</option>
                                            @if ($Inf->solicitud == 'Trabajo x hora')
                                            @foreach ($ComponenteAvances as $skus )
                                                <option value="{{ $skus->sku }}">{{ $skus->sku }}</option>
                                            @endforeach
                                            @else
                                            @foreach ($Inf->Componentes as $skus )
                                                <option value="{{ $skus->Codigos->codigo }}">{{ $skus->Codigos->codigo }}</option>
                                            @endforeach
                                            @endif
                                          </select>
                                          <label for="floatingSelect" class="text-lead-900">Sku</label>
                                    </div>
                                  </td>
                                    <td>
                                        <div class="form-floating">
                                            <input class="form-control rounded @error('cantidad') is-invalid @enderror" style="width: 120px" name="" wire:model.defer='canti' placeholder="Cantidad" type="number" id="floatingInput">
                                           <label for="floatingInput" class="text-lead-500">Cantidad</label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-floating">
                                            <select class="form-select input @error('Empaque') is-invalid @enderror" wire:model.defer='empaque' style="width: 150px" id="floatingSelect">
                                                <option selected>Seleccionar</option>
                                                <option value="CJ">Caja</option>
                                                <option value="UN">Unidad</option>
                                                <option value="Display">Display</option>
                                              </select>
                                              <label for="floatingSelect" class="text-lead-900">Empaque</label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-floating">
                                            <select class="form-select input @error('estado') is-invalid @enderror" wire:model.defer='estado' style="width: 150px" id="floatingSelect">
                                                <option selected>Seleccionar</option>
                                                <option value="Mal estado">Mal estado</option>
                                                <option value="Reprocesados">Reprocesados</option>
                                                <option value="Rechazado">Rechazado</option>
                                              </select>
                                              <label for="floatingSelect" class="text-lead-900">Estado</label>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="form-floating">
                                            <textarea class="form-control rounded" style="width: 320px" placeholder="Observación" wire:model.defer='observacion' id="floatingTextarea"></textarea>
                                            <label for="floatingTextarea" class="text-lead-500">Observación</label>
                                        </div>
                                    </td>

                                    <td>
                                        <input class="form-control rounded @error('imagenes') is-invalid @enderror" style="width: 300px" name="" wire:model='imagenes' wire:key='{{ $imagenkey }}' type="file" accept="image/*">
                                    </td>

                                    {{--  <td>
                                        <button class="btn btn-sm btn-danger mt-3" wire:click.prevent='EliminarCampo({{ $index }})'>Eliminar</button>
                                    </td>  --}}
                                </tr>
                                {{--  @endforeach  --}}
                                </table>
                                </div>
                                <div class="col-md-12 col-sm-12 d-flex justify-content-end mt-3">
                                    <button class="btn btn-sm bg-green-500 text-white" wire:click='GuardarNovedad' wire:loading.attr='disabled' wire:target='GuardarNovedad, imagenes' class="disabled:opacity-60">Guardar</button>
                                  </div>
                               </div>
                               {{--  <div class="col-md-6">
                                <button class="btn btn-sm" wire:click.prevent='CamposNovedad'><i class="fa-solid fa-plus" style="color: #27b050;"></i> Agregar campos</button>
                             </div>  --}}
                                </fieldset>
                                @if ($Inf->solicitud == 'Trabajo x hora')
                                <div class="text-center">
                                    <x-jet-button id="confirmaction" wire:click.prevent='EnviarTrabajoxhora' class="mt-4">Enviar Reportes
                                    </x-jet-button>
                                </div>
                                @else
                                <div class="text-center">
                                    <x-jet-button id="confirmaction" wire:click.prevent='EnviarYregistarguia' class="mt-4">Enviar Reportes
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
<script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.0.1/dist/js/multi-select-tag.js"></script>
<script>
  new MultiSelectTag('Select-multiple',{
      rounded: true,
      onChange: function(values) {
          // console.log(values.length);
    var element = [];
  for (let index = 0; index < values.length; index++) {
      element = element.concat(values[index].value);
  }
  //  console.log(element);
  @this.set('Actividades', element);
      }
  });
// document.addEventListener('initSelect1', function() {
//  $('.selection').on('change', function(e) {
//    @this.set('Actividades', e.target.value);
//  });
//  $(".selection").select2();
//  });
</script>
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
 Livewire.on('Error', function(message){
    Swal.fire({
  icon: "error",
  title: "Oops...",
  text: message,
});
 });
</script>
@endpush



