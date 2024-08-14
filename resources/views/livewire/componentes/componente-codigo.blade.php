<div>
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Editar Componentes</h3>
                </div>

                    <div class="title_right">
                    <div class="form-group pull-right top_search">
                        {{-- <div class="input-group">
                              <button class="btn btn-green-500 text-white rounded" wire:click.prevent="$set('open_crear', true)">
                                Crear Programación
                              </button>
                       </div> --}}
                </div>
            </div>

            <div class="clearfix"></div>

            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Componentes</h2>

                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">

                                <fieldset  class="border border-2">
                                <legend class="rounded w-50 d-none d-sm-block float-none bg-lead-500 text-white ps-5 ms-4">Datos Generales</legend>
                                <legend class="rounded float-none d-sm-none bg-lead-500 text-white fs-6 p-1">Datos Generales</legend>

                                <div class="ms-4">
                                <div class="row">

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">OT</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$Componente->codigo}}
                                    </div>
                                </div>
                            </div>

                            @isset($Componente->otcliente)
                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">OT-Cliente</label>
                                    <div class="text-orange-500 fw-bold fs-6">
                                        {{ $Componente->otcliente }}
                                        </div>
                                </div>
                            </div>
                          @endisset

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Cantidad</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$Componente->cantidad}} {{$Componente->cj_un}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Proveedor</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$Componente->Proveedores->social_reason}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Cliente</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$Componente->Clientes->social_reason}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Fecha Actividad</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$Componente->fecha}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Codigo</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$Componente->CodigoF->codigo }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Actividad</label>
                                    <div class="text-orange-500" style="font-size: 13px">
                                        @foreach ( $Componente->Tarifarios as $activid )
                                            {{ $activid->actividad }}
                                        @endforeach
                                       </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Ean 13</label>
                                    <div class="text-orange-500 fs-6">
                                        {{ $Componente->ean13 }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Ean 14</label>
                                    <div class="text-orange-500 fs-6">
                                        {{ $Componente->ean14 }}
                                        </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Pvp</label>
                                    <div class="text-orange-500 fs-6">
                                       $ {{ $Componente->pvp }}
                                        </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Cantidad de Avances</label>
                                    <div class="text-orange-500 fs-6">
                                        @if ($Componente->AvancesMaquila->count() == 0)
                                         No hay Avances
                                        @else
                                        @php
                                        foreach($Componente->AvancesMaquila as $avance){
                                          $cantidad[] = $avance->Cantidad_avance;
                                          $cajas = $avance->unidades_caja;
                                        }
                                        echo array_sum($cantidad). " " .$cajas;
                                       @endphp
                                        @endif
                                        </div>
                                </div>
                            </div>

                        </div>
                     </div>
                        </fieldset>

                        <fieldset  class="border border-2 mt-3">
                            <legend class="rounded w-50 d-none d-sm-block float-none bg-green-500 text-white ps-5 ms-4">Componentes de Armado</legend>
                            <legend class="rounded float-none d-sm-none bg-green-500 text-white fs-6 p-1">Componentes de Armado</legend>
                            <div class="ms-4">
                            <div class="row">
                                    <table class="table table-striped dt-responsive">
                                        <tr>
                                            <th>
                                                Sku
                                            </th>
                                            <th>
                                                Descripcion
                                            </th>
                                            <th>
                                                Cantidad
                                            </th>
                                            <th>
                                                fecha de vencimiento
                                            </th>
                                            <th>
                                                Acción
                                            </th>
                                        </tr>
                                     @foreach ( $Componente->Componentes as $Componente_edit )
                                        <tr>
                                        <td>
                                        {{ $Componente_edit->Codigos->codigo }}
                                        </td>
                                        <td>
                                        {{ $Componente_edit->Codigos->descripcion }}
                                        </td>
                                        <td>
                                        {{ $Componente_edit->cantidad }}
                                        </td>
                                        <td>
                                        {{ $Componente_edit->fecha }}
                                        </td>
                                        <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                        <button class="btn btn-orange-500 text-white border" wire:click="EditProgramacion({{$Componente_edit}})">
                                         <i class="fa-solid fa-pen"></i>
                                       </button>
                                       <button class="btn btn-danger text-white border" wire:click="EliminarComponentes({{ $Componente_edit->id }})">
                                                <i class="fa fa-trash-can"></i>
                                       </button>
                                        </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    </table>
                              </div>
                           </div>
                      </fieldset>
                      </div>
                     </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

                  <!-- MODAL DE EDITAR PROGRAMACION -->
          <x-jet-dialog-modal wire:model="abrir">
            <x-slot name='title'>
            <h2>Editar Componente</h2>
            </x-slot>
            <x-slot name='content'>
           <div class="row">
            <div class="col-sm-12 col-md-3">
            <div class="mb-3">
            <label for="exampleFormControlInput1"
             class="form-label text-lead-500">Codigo</label>
            <div class="fs-6">
             <label for="form-label">{{ $Componente_edit->Codigos->codigo }}</label>
           <!-- <input type="text" class="form-control rounded" wire:model='Componente_edit.Codigos.codigo'> -->
            </div>
            </div>
            </div>

            <div class="col-sm-12 col-md-3">
            <div class="mb-3">
            <label for="exampleFormControlInput1"
             class="form-label text-lead-500">Descripción</label>
            <div class="fs-6">
             <label for="form-label">{{ $Componente_edit->Codigos->descripcion }}</label>
           <!-- <input type="text" class="form-control rounded" wire:model='Componente_edit.Codigos.codigo'> -->
            </div>
            </div>
            </div>

            <div class="col-sm-12 col-md-2">
            <div class="mb-3">
            <label for="exampleFormControlInput1"
             class="form-label text-lead-500">Cantidad</label>
           <div class="fs-6">
           <input type="text" class="form-control rounded" wire:model='Componente_edit.cantidad'>
           </div>
            </div>
            </div>

            <div class="col-sm-12 col-md-4">
            <div class="mb-3">
            <label for="exampleFormControlInput1"
             class="form-label text-lead-500">fecha</label>
           <div class="fs-6">
           <input type="date" class="form-control rounded" wire:model='Componente_edit.fecha'>
           </div>
            </div>
            </div>
           </div>
            </x-slot>
            <x-slot name='footer'>
                  <x-jet-secondary-button wire:click="$set('abrir', false)">
                        Cancelar
                    </x-jet-secondary-button>
                    <x-jet-danger-button wire:click.prevent="Update" >
                  Guardar
                 </x-jet-danger-button>
            </x-slot>
          </x-jet-dialog-modal>
</div>
    <!-- MODAL PARA CREAR UNA NUEVA PROGRAMACION -->
    {{-- <x-jet-dialog-modal wire:model="open_crear">
            <x-slot name='title'>
            <h2>Crear Programación</h2>
            </x-slot>
            <x-slot name='content'>
           <div class="row">
            <div class="col-sm-12 col-md-3">
            <div class="mb-3">
            <label for="exampleFormControlInput1"
             class="form-label text-lead-500">Dia</label>
            <div class="fs-6">
            <input type="text" class="form-control rounded" wire:model='dias'>
            </div>
            </div>
            </div>

            <div class="col-sm-12 col-md-3">
            <div class="mb-3">
            <label for="exampleFormControlInput1"
             class="form-label text-lead-500">Cantidad</label>
           <div class="fs-6">
           <input type="text" class="form-control rounded" wire:model='cantidads'>
           </div>
            </div>
            </div>

            <div class="col-sm-12 col-md-4">
            <div class="mb-3">
            <label for="exampleFormControlInput1"
             class="form-label text-lead-500">fecha</label>
           <div class="fs-6">
           <input type="date" class="form-control rounded" wire:model='fechas'>
           </div>
            </div>
            </div>
           </div>
            </x-slot>
            <x-slot name='footer'>
                  <x-jet-secondary-button wire:click="$set('open_crear', false)">
                        Cancelar
                    </x-jet-secondary-button>
                    <x-jet-danger-button wire:click.prevent="Crear_programacion">
                  Guardar
                 </x-jet-danger-button>
            </x-slot>
          </x-jet-dialog-modal> --}}

@push('scripts')
<script>
    Livewire.on('Actualizar', function(message){
    Swal.fire({
   position: "center",
   icon: "success",
   title: message,
   showConfirmButton: false,
   timer: 1600
 });
 });

//  Livewire.on('crear', function(message){
//     Swal.fire({
//    position: "center",
//    icon: "success",
//    title: message,
//    showConfirmButton: false,
//    timer: 1600
//  });
//  });
</script>
@endpush

