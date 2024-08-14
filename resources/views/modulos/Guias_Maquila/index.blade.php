<x-app-layout>
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Guia de remicion de la Operación a Maquila</h3>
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
                            <h2>Listado Guia de remicion de la Operación a Maquila</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            </div>

                            <table id="reclamos"
                                class="text-green-500 table align-middle table-hover dt-responsive" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Orden de Trabajo</th>
                                        <th>Orden de Cliente</th>
                                        <th data-priority="1">N° Guia</th>
                                        <th >Proveedor</th>
                                        <th>Fecha de la Solicitud</th>
                                        <th>Estado</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   @foreach ($Cabecera as $Cabeceras )
                                       <tr>
                                        <td>{{ $Cabeceras->id }}</td>
                                        <td> <strong>{{ $Cabeceras->Cabecera->codigo }}</strong></td>
                                        <td><strong>{{$Cabeceras->Cabecera->otcliente}}</strong></td>
                                        <td> <strong>{{ $Cabeceras->n_guia }}</strong></td>
                                        <td>{{ $Cabeceras->Cabecera->Proveedores->social_reason }}</td>
                                        <td>{{ $Cabeceras->created_at->format('Y-m-d') }}</td>
                                        <td>
                                        @if ($Cabeceras->Cabecera->client_id == 2)
                                            @switch($Cabeceras->estado_maquila)
                                                @case(2)
                                                <span class="bg-orange-500 p-1 rounded text-white">Abierta</span>
                                                    @break
                                                    @case(1)
                                                 <span class="bg-orange-500 p-1 rounded text-white">Abierta</span>
                                                    @break
                                                @default

                                            @endswitch
                                            @else
                                            @switch($Cabeceras->estado)
                                                @case(2)
                                                <span class="bg-lead-500 p-1 rounded text-white">En confirmación</span>
                                                    @break
                                                    @case(1)
                                                 <span class="bg-orange-500 p-1 rounded text-white">Abierta</span>
                                                    @break
                                                    @case(3)
                                                    <span class="bg-green-500 p-1 rounded text-white">Cerrado</span>
                                                    @break
                                                    @case(4)
                                                    <span class="bg-green-500 p-1 rounded text-white">Recibir</span>
                                                    @break
                                                    @case(5)
                                                    <span class="bg-orange-500 p-1 rounded text-white">Recibido</span>
                                                    @break
                                                    @case(6)
                                                    <span class="bg-lead-500 p-1 rounded text-white">Reposiciones</span>
                                                    @break
                                                    @case(9)
                                                    <span class="bg-lead-500 p-1 rounded text-white">Recibir Novedades</span>
                                                    @break
                                                @default

                                            @endswitch
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">

                                                @switch($Cabeceras->estado)
                                                    @case(1)
                                                    <a href="{{ route('adm.pdf.guia.operacion', encrypt($Cabeceras->cabecera_id)) }}" target="_blank" class="btn btn-green-500 text-white border"><i class="fa fa-file-pdf"></i></a>
                                                    <a href="{{ route('adm.Operacion.Maquila', encrypt($Cabeceras->cabecera_id)) }}" class="btn btn-orange-500 text-white border"><i class="fa fa-info"></i></a>
                                                        @break
                                                        @case(4)
                                                        <a href="{{ route('adm.Confirmar.Operacion.Maquila', encrypt($Cabeceras->id)) }}" class="btn btn-orange-500 text-white border"><i class="fa fa-info"></i></a>
                                                        @break
                                                        @case(5)
                                                        <a href="{{ route('adm.Guia.confirmacion.maquila', encrypt($Cabeceras->id)) }}" target="_blank" class="btn btn-orange-500 text-white border"><i class="fa fa-file-pdf"></i></a>
                                                        @break
                                                        @case(6)
                                                        <a href="{{ route('adm.Guia.Reposicion.operacion', encrypt($Cabeceras->id)) }}" class="btn btn-orange-500 text-white border"><i class="fa fa-info"></i></a>
                                                        @break
                                                        @case(9)
                                                        <a href="{{ route('adm.Guia.Reposicion.operacion', encrypt($Cabeceras->id)) }}" class="btn btn-orange-500 text-white border"><i class="fa fa-info"></i></a>
                                                        @break
                                                    @default

                                                @endswitch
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
