<x-app-layout>
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Correos</h3>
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
                            <h2>Registro de Nuevo Correos</h2>

                            <div class="clearfix"></div>
                        </div>
                        <div class="">
                            <a class="btn-orange-500 btn text-white btn-sm" href="{{ route('adm.Correo.clientes.index') }}"><i
                                    class="fa fa-solid fa-arrow-left"></i>
                                Regresar</a>
                        </div>
                        <div class="x_content">
                            <form action="{{ route('adm.Correo.clientes.store') }}" method="post">
                              @csrf
                                <div class="row">
                                    <div class="mb-3 col-sm-12 col-md-4">
                                        <label for="" class="form-label fs-6 text-lead-500">Cliente</label>
                                        <select type="text" class="form-select @error('cliente') is-invalid @enderror"
                                            name="cliente" id="cliente" aria-describedby="clientehelpId"
                                            placeholder="Nuevo Sku Quala" value="{{ old('cliente') }}">
                                            <option value="">Seleccionar</option>
                                            @foreach ( $cliente as $client )
                                                <option value="{{$client->id}}">{{$client->social_reason}}</option>
                                            @endforeach
                                        </select>
                                            @error('cliente')
                                                <small id="clientehelpId"
                                                    class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-sm-12 col-md-4">
                                            <label for="" class="form-label fs-6 text-lead-500">Proveedor</label>
                                           <select type="text" class="form-select @error('proveedor') is-invalid @enderror"
                                            name="proveedor" id="proveedor"  aria-describedby="proveedorhelpId"
                                            placeholder="Nuevo Sku Unilever" value="{{ old('proveedor') }}">
                                            <option value="">Seleccionar</option>
                                            @foreach ( $Proveedor as $Prove )
                                                <option value="{{$Prove->id}}">{{$Prove->social_reason}}</option>
                                            @endforeach
                                           </select>
                                            @error('proveedor')
                                                <small id="proveedorhelpId"
                                                    class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-sm-12 col-md-4">
                                            <label for="" class="form-label fs-6 text-lead-500">Correo</label>
                                           <input type="email" class="form-control @error('Correo') is-invalid @enderror"
                                            name="Correo" id="Correo"  aria-describedby="CorreohelpId"
                                            placeholder="Nuevo Correo" value="{{ old('Correo') }}">
                                            @error('Correo')
                                                <small id="CorreohelpId"
                                                    class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-sm-12 col-md-4">
                                            <label for="" class="form-label fs-6 text-lead-500">Correo Copia</label>
                                           <input type="email" class="form-control @error('correo_copia') is-invalid @enderror"
                                            name="correo_copia" id="correo_copia"  aria-describedby="correo_copiahelpId"
                                            placeholder="Nueva correo_copia" value="{{ old('correo_copia') }}">
                                            @error('correo_copia')
                                                <small id="correo_copiahelpId"
                                                    class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                            @enderror
                                        </div>


                                </div>
                                <x-jet-button type="submit">Registrar</x-jet-button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
