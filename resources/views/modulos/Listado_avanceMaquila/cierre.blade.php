<x-app-layout>
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Cierre de Actividad</h3>
                </div>

                <div class="title_right">
                    <div class="col-md-5 col-sm-5 form-group pull-right top_search">
                        {{--  <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search for...">
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button">Go!</button>
                            </span>
                        </div>  --}}
                    </div>
                </div>
            </div>

            <div class="clearfix"></div>

            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Actividad</h2>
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
                                      {{$solicitud->codigo}}
                                    </div>
                                </div>
                            </div>

                            @isset($solicitud->otcliente)
                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">OT-Cliente</label>
                                    <div class="text-orange-500 fw-bold fs-6">
                                        {{ $solicitud->otcliente }}
                                        </div>
                                </div>
                            </div>
                          @endisset

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Cantidad</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$solicitud->cantidad}} {{$solicitud->cj_un}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Proveedor</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$solicitud->Proveedores->social_reason}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Cliente</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$solicitud->Clientes->social_reason}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Fecha Actividad</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$solicitud->fecha}}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Codigo</label>
                                    <div class="text-orange-500 fs-6">
                                      {{$solicitud->CodigoF->codigo }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Actividad</label>
                                    <div class="text-orange-500" style="font-size: 13px">
                                        @foreach ( $solicitud->Tarifarios as $activid )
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
                                        {{ $solicitud->ean13 }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Ean 14</label>
                                    <div class="text-orange-500 fs-6">
                                        {{ $solicitud->ean14 }}
                                        </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Pvp</label>
                                    <div class="text-orange-500 fs-6">
                                       $ {{ $solicitud->pvp }}
                                        </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-3">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1"
                                        class="form-label text-lead-500">Cantidad de Avances</label>
                                    <div class="text-orange-500 fs-6">
                                        @php
                                        foreach($solicitud->AvancesMaquila as $avance){
                                          $cantidad[] = $avance->Cantidad_avance;
                                          $cajas = $avance->unidades_caja;
                                        }
                                        echo array_sum($cantidad). " " .$cajas;
                                       @endphp
                                        </div>
                                </div>
                            </div>

                        </div>
                     </div>
                        </fieldset>

                        <fieldset  class="border border-2 mt-3">
                            <legend class="rounded w-50 d-none d-sm-block float-none bg-green-500 text-white ps-5 ms-4">Justificación del cierre</legend>
                            <legend class="rounded float-none d-sm-none bg-green-500 text-white fs-6 p-1">Justificación del cierre</legend>

                          <form action="{{route('adm.Sustento.cierre', $solicitud->id)}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="ms-2">
                            <div class="row">

                                    <table class="table table-striped dt-responsive">
                                        <tr>
                                        <td>
                                            <div class="form-floating">
                                                <textarea class="form-control @error('argumento') is-invalid @enderror" name="argumento" cols="30" placeholder="ARGUMENTO" id="floatingTextarea"></textarea>
                                                <label for="floatingTextarea">ARGUMENTO</label>
                                                 @error('argumento')
                                                <small id="argumentohelpId"
                                                    class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                                @enderror
                                              </div>
                                        </td>
                                        <td>
                                            <input type="file" name="imagen" class="btn btn-sm btn-warning form-control-sm" accept="image/.png, .jpg" multiple>
                                        </td>
                                    </tr>
                                    </table>
                        <div class="text-center">
                            <x-jet-button type="submit" class="mt-4">Cerrar
                            </x-jet-button>
                        </div>

                    </div>
                    </div>
                   </form>
                 </div>
                    </fieldset>
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
