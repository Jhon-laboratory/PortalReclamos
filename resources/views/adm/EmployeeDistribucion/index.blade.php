<x-app-layout>
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Empleados Distribución</h3>
                </div>

                <div class="title_right">
                    <div class="col-md-5 col-sm-5   form-group pull-right top_search">
                        <!-- <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search for...">
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button">Go!</button>
                            </span>
                        </div> -->
                    </div>
                </div>
            </div>

            <div class="clearfix"></div>

            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Listado de Empleados </h2>
                            {{-- <ul class="nav navbar-right panel_toolbox">
                                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                                </li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" role="button"
                                        aria-expanded="false"><i class="fa fa-wrench"></i></a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#">Settings 1</a>
                                        <a class="dropdown-item" href="#">Settings 2</a>
                                    </div>
                                </li>
                                <li><a class="close-link"><i class="fa fa-close"></i></a>
                                </li>
                            </ul> --}}

                            <div class="clearfix"></div>
                        </div>
                        <div class="">
                            <a class="btn-green-500 btn text-white btn-sm" href="{{ route('adm.Empleado.Distribucion.create') }}">Registrar</a>

                            {{-- <x-jet-button type="button" data-bs-toggle="modal" data-bs-target="#register-country">
                                Registrar
                            </x-jet-button> --}}
                        </div>
                        <div class="x_content">
                            <table id="table_Distribucion" class="table align-middle table-hover table-responsive" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>id</th>
                                        <th>Nombres</th>
                                        <th>Apellidos</th>
                                        <th>Cédula</th>
                                        <th>Cargo</th>
                                        <th>Bodega</th>
                                        <th>Área</th>
                                        <th>Placa</th>
                                        <th>Tipo de Flota</th>
                                        <th>F. creación</th>
                                        <th>F. actualización</th>
                                        <th>acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                 @foreach ($Empleados as $empleadoDistri )
                                     <tr>
                                        <td>
                                        {{ $empleadoDistri->id }}
                                        </td>
                                        <td>
                                            {{ $empleadoDistri->name }}
                                        </td>
                                        <td>
                                            {{ $empleadoDistri->lastname }}
                                        </td>
                                        <td>
                                            {{ $empleadoDistri->identification_card }}
                                        </td>
                                        <td>
                                            {{ $empleadoDistri->position->name }}
                                        </td>
                                        <td>
                                            {{ $empleadoDistri->warehouse->name }}
                                        </td>
                                        <td>
                                            {{ $empleadoDistri->departament->name }}
                                        </td>
                                        <td>
                                           @if (!is_null($empleadoDistri->Placas))
                                           {{ $empleadoDistri->Placas->name }}
                                           @else
                                             No hay datos de placa
                                           @endif
                                        </td>
                                        <td>
                                            {{ $empleadoDistri->tipo_flota }}
                                        </td>
                                        <td>
                                            {{ $empleadoDistri->created_at }}
                                        </td>
                                        <td>
                                            {{ $empleadoDistri->updated_at }}
                                        </td>
                                        <td>
                                        <div class="btn-group btn-group-sm " role="group" aria-label="">
                                            <a href="{{ route('adm.Empleado.Distribucion.edit' , encrypt($empleadoDistri->id))}}" class="btn btn-orange-500 text-white border" >
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <a href="{{ route('adm.actualizar.estado', $empleadoDistri->id) }}" class="btn btn-sm btn-danger ms-n5" ><i class="fas fa-trash-alt"></i></a>
                                            </div>
                                        </td>
                                     </tr>
                                 @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
