@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@2.0.1/dist/css/multi-select-tag.css">
@endpush
<div>
        <div class="right_col" role="main">
            <div class="">
                <div class="page-title">
                    <div class="title_left">
                        <h3>Orden de Trabajo por hora</h3>
                    </div>

                    <div class="title_right">
                        <div class=" form-group pull-right">
                            <div class="input-group">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-floating">
                                            <select class="form-select input " wire:model.enter='GuardarCabecera' id="floatingSelect" wire:ignore>
                                              <option selected>Seleccionar una opcion</option>
                                                {{--  @foreach ($foreot as $Guardar )
                                                    <option value="{{ $Guardar->id }}">{{ $Guardar->codigo }}</option>
                                                @endforeach  --}}
                                            </select>
                                            <label for="floatingSelect" class="text-lead-900">Codigo unico</label>
                                      </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                                    <h2>Formulario de trabajo por hora</h2>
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
                                    <fieldset class="border border-0">

                                        <legend class="rounded w-50 d-none d-sm-block float-none bg-green-500 text-white ps-5 ms-4">Datos Generales</legend>
                                            <legend class="rounded float-none d-sm-none bg-green-500 text-white fs-6 p-1">Datos Generales</legend>
                                        {{-- <div  x-data = "{cliente:'null'}"> --}}
                                      <div class="row">

                                <div class="col-sm-12 col-md-2">
                                    <div class="mb-3">
                                        <label for="floatingInput" class="text-lead-900">Orden de trabajo</label>
                                        <input class="form-control rounded input @error('orden_trabajo') is-invalid @enderror" placeholder="Orden de trabajo" wire:model="orden_trabajo" type="text" value="">
                                         @error('orden_trabajo')
                                        <small id="orden_trabajohelpId"
                                            class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3">
                                    <div class="mb-3">
                                        <label for="floatingSelect" class="text-lead-900">Cliente</label>
                                        <select class="form-select input @error('cliente') is-invalid @enderror" wire:model.defer='cliente'>
                                            <option >Seleccionar</option>
                                           @foreach ( $clientes as $clients )
                                               <option value="{{ $clients->id }}">{{ $clients->social_reason }}</option>
                                           @endforeach
                                          </select>
                                         @error('cliente')
                                        <small id="clientehelpId"
                                            class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                        @enderror
                                      </div>
                                </div>


                                <div class="col-sm-12 col-md-3">
                                    <div class="mb-3">
                                        <label for="" class="text-lead-900">Fecha</label>
                                        <input class="form-control rounded input @error('fecha') is-invalid @enderror" wire:model.defer='fecha' placeholder="Fecha" type="date" >
                                         @error('fecha')
                                        <small id="fechahelpId"
                                            class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                        @enderror
                                      </div>
                                </div>


                                <div class="col-sm-12 col-md-4">
                                    <div class="mb-3">
                                        <label for="" class="text-lead-900"> N° Picking</label>
                                            <select class="form-select select2" wire:model='codigos'>
                                                <option value="">Seleccionar</option>
                                                <option value="picking-125">picking-125</option>
                                                <option value="picking-145">picking-145</option>
                                                <option value="picking-135">picking-135</option>
                                            </select>
                                      </div>
                                </div>

                                <div class="col-sm-12 col-md-3">
                                    <div class="mb-3">
                                        <label for="" class="text-lead-900">Ot del cliente</label>
                                        <input class="form-control rounded @error('otcliente') is-invalid @enderror" wire:model.defer='otcliente' placeholder="Orden de trabajo" type="text">
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3">
                                    <div class="mb-3" wire:ignore>
                                        <label for="" class="text-lead-900">Proveedor</label>
                                        <select id="select" wire:model.defer='Proveedores' multiple>
                                        <option value="4">Seleccionar</option>
                                        @foreach ( $Proveedor as $Provee )
                                        <option value="{{ $Provee->id }}">{{ $Provee->social_reason }}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3">
                                    <div class="mb-3" wire:ignore>
                                        <label for="" class="text-lead-900">Actividades</label>
                                        <select id="select-multiple" wire:model='actividad' multiple>
                                        <option value="3">Seleccionar</option>
                                        @foreach ( $actividades as $actividad )
                                        <option value="{{ $actividad->id }}">{{ $actividad->actividad }}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3">
                                    <div class="mb-3 mt-4">
                                    <button class="btn btn-sm btn-green-500 text-white" wire:click.prevent='GuardarCabecera' wire:loading.attr='disabled' wire:target='GuardarCabecera' class="disabled:opacity-60"> Empezar
                                    </button>
                                  </div>
                                </div>
                                {{--  @endif  --}}
                                </div>

                                {{-- </div> --}}

                                </fieldset>

                                <div class="clearfix border border-1 mt-3"></div>

                                <fieldset class="border border-0 mt-4">
                                <legend class="rounded w-50 d-none d-sm-block float-none bg-green-500 text-white ps-5 ms-4">Datos del Picking</legend>
                                <legend class="rounded float-none d-sm-none bg-green-500 text-white fs-6 p-1">Datos del Picking</legend>

                                <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                        <th>
                                         Id
                                        </th>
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
                                            Proveedores
                                        </th>
                                        <th>
                                            Acción
                                        </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <tr>
                                          <td>1</td>
                                          <td>2334546</td>
                                          <td>skjbfkjbvjvfkbfjk</td>
                                          <td>400</td>
                                          <td><select name="" id="" wire:model="Asignacion.1" class="form-select" style="width: 250px">
                                            <option value="">Seleccionar</option>
                                            @foreach ($Proveedor as $asigProveedor)
                                            <option value="{{ $asigProveedor->id }}">{{ $asigProveedor->social_reason }}</option>
                                            @endforeach
                                            </select></td>
                                          <td><button class="btn btn-sm btn-green-500 text-white">Guardar
                                        </button></td>
                                       </tr>
                                       <tr>
                                        <td>2</td>
                                        <td>2334546</td>
                                        <td>skjbfkjbvjvfkbfjk</td>
                                        <td>400</td>
                                        <td><select name="" id="" class="form-select" wire:model="Asignacion.2" style="width: 250px">
                                            <option value="">Seleccionar</option>
                                            @foreach ($Proveedor as $asigProveedor)
                                            <option value="{{ $asigProveedor->id }}">{{ $asigProveedor->social_reason }}</option>
                                            @endforeach
                                            </select></td>
                                        <td><button class="btn btn-sm btn-green-500 text-white">Guardar</button></td>
                                     </tr>
                                     <tr>
                                        <td>3</td>
                                        <td>2334546</td>
                                        <td>skjbfkjbvjvfkbfjk</td>
                                        <td>400</td>
                                        <td><select name="" id="" class="form-select" wire:model="Asignacion.3" style="width: 250px">
                                            <option value="">Seleccionar</option>
                                            @foreach ($Proveedor as $asigProveedor)
                                                <option value="{{ $asigProveedor->id }}">{{ $asigProveedor->social_reason }}</option>
                                            @endforeach
                                            </select></td>
                                        <td><button class="btn btn-sm btn-green-500 text-white">Guardar</button></td>
                                     </tr>
                                     <tr>
                                        <td>4</td>
                                        <td>2334546</td>
                                        <td>skjbfkjbvjvfkbfjk</td>
                                        <td>400</td>
                                        <td><select name="" id="" class="form-select" wire:model="Asignacion.4" style="width: 250px">
                                            <option value="">Seleccionar</option>
                                            @foreach ($Proveedor as $asigProveedor)
                                            <option value="{{ $asigProveedor->id }}">{{ $asigProveedor->social_reason }}</option>
                                            @endforeach
                                            </select></td>
                                        <td><button class="btn btn-sm btn-green-500 text-white">Guardar</button></td>
                                     </tr>
                                    </tbody>
                                </table>
                            </div>
                                </fieldset>

                                <div class="clearfix border border-1 mt-3"></div>
                            <fieldset class="border border-0 mt-4">
                                <legend class="rounded w-50 d-none d-sm-block float-none bg-green-500 text-white ps-5 ms-4">Paso a paso</legend>
                                <legend class="rounded float-none d-sm-none bg-green-500 text-white fs-6 p-1">Paso a paso</legend>

                                <div class="table-responsive">
                                    <table class="table table-striped">
                                      <tr>
                                      <td>
                                       <div class="form-floating">
                                           <textarea class="form-control rounded input @error('Descripción') is-invalid @enderror" wire:model.defer='descrip' style="width: 700px; height:100px" cols="30" placeholder="Descrpción" igd="floatingInput"></textarea>
                                           <label for="floatingInput" class="text-lead-500"> Desripción</label>
                                       </div>
                                      </td>

                                      <td>
                                       <input type="file" class="form-control btn-file" accept=".png, .jpg, .jpeg" wire:model.defer="Imagenes" style="width: 320px">
                                       <div class="card">
                                           {{--  @if ($Imagenes)
                                           Preview Imagen:
                                           <img src="{{ $Imagenes->temporaryUrl() }}" class="card-img-top" width="80px" height="80px">
                                         @else

                                          @endif  --}}
                                       </div>
                                      </td>
                                      </tr>
                                    </table>
                                   </div>
                            </fieldset>
                            <div class="mt-3">
                                <button class="btn btn-md bg-orange-500 text-white" wire:click='Enviar' wire:loading.attr='disabled' wire:target='Enviar' class="disabled:opacity-60"> Enviar </button>
                            </div>
                    </div>
                 </div>
             </div>
          </div>
            </div>
        </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@2.0.1/dist/js/multi-select-tag.js"></script>
<script>
    new MultiSelectTag('select-multiple',{
    onChange: function(values) {
        // console.log(values.length);
  var element = [];
for (let index = 0; index < values.length; index++) {
    element = element.concat(values[index].value);
}
 //console.log(element);
@this.set('actividad', element);

    }
});
</script>

<script>
    new MultiSelectTag('select',{
    onChange: function(values) {
        // console.log(values.length);
  var elementos = [];
for (let index = 0; index < values.length; index++) {
    elementos = elementos.concat(values[index].value);
}
 //console.log(elementos);
@this.set('Proveedores', elementos);

    }
});

</script>
<script>
    document.addEventListener('initSelect1',  function() {
    $('.select2').select2();
    $('.select2').on('change', function(e){
    @this.set('codigos', e.target.value);
    console.log(e.target.value);
    });
    });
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
</script>
@endpush
