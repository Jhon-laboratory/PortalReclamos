<x-app-layout>
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Listado de Correos</h3>
                </div>

                <div class="title_right">
                    <div class="col-md-5 col-sm-5   form-group pull-right top_search">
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
                            <h2>Correo - Plataforma de Maquila </h2>

                            <div class="clearfix"></div>
                        </div>
                        <div class="">
                            <a class="btn-green-500 btn text-white btn-sm" href="{{ route('adm.Correo.clientes.create')}}">Registrar</a>

                        </div>
                        <div class="x_content">
                            <table id="reclamos" class="table text-green-500 align-middle table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>id</th>
                                        <th data-priority="1">Cliente</th>
                                        <th>Proveedor</th>
                                        <th>Correo</th>
                                        <th>Correo Copia</th>
                                        <th>Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   @foreach ($Listado_correo as $listado )
                                       <tr>
                                        <td>{{$listado->id}}</td>
                                        @if (!is_null($listado->client_id))
                                        <td>{{$listado->Cliente->social_reason}}</td>
                                        @else
                                        <td> No Dato </td>
                                        @endif
                                         @if (!is_null($listado->supplier_id))
                                         <td>{{$listado->Proveedores->social_reason}}</td>
                                         @else
                                          <td> No Dato </td>
                                         @endif
                                        <td>{{$listado->email}}</td>
                                        <td>{{$listado->email_copia}}</td>
                                        <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('adm.Correo.clientes.edit', encrypt($listado->id)) }}" class="btn btn-orange-500 text-white border" >
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                        <a href="" class="btn btn-danger text-white border" >
                                                <i class="fa fa-trash-can"></i>
                                        </a>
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
