<x-app-layout>
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Actualizar Correo</h3>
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
                            <h2>Actualización de Correo</h2>

                            <div class="clearfix"></div>
                        </div>
                        <div class="">
                            <a class="btn-orange-500 btn text-white btn-sm" href=""><i
                                    class="fa fa-solid fa-arrow-left"></i>
                                Regresar</a>
                        </div>
                        <div class="x_content">
                            <form action="" method="post">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="mb-3 col-sm-12 col-md-4">
                                        <label for="" class="form-label fs-6 text-lead-500">Cliente</label>
                                        <select type="text" class="form-select @error('sku_quala') is-invalid @enderror"
                                            name="sku_quala" id="sku_quala" aria-describedby="sku_qualahelpId"
                                            placeholder="Nuevo Sku Quala" value="{{ old('sku_quala') }}">
                                            @foreach ( $Correo as $Correos)
                                                <option @selected($Correos->Clientes->social_reason == $cliente->social_reason) value="{{ $Correos->client_id }}">{{ $Correos->Clientes->social_reason}}</option>
                                            @endforeach
                                        </select>
                                            @error('sku_quala')
                                                <small id="sku_qualahelpId"
                                                    class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-sm-12 col-md-4">
                                            <label for="" class="form-label fs-6 text-lead-500">Proveedor</label>
                                           <input type="text" class="form-control @error('sku_unilever') is-invalid @enderror"
                                            name="sku_unilever" id="sku_unilever"  aria-describedby="sku_unileverhelpId"
                                            placeholder="Nuevo Sku Unilever" value="{{ old('sku_unilever') }}">
                                            @error('sku_unilever')
                                                <small id="sku_unileverhelpId"
                                                    class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-sm-12 col-md-4">
                                            <label for="" class="form-label fs-6 text-lead-500">Correo</label>
                                           <input type="text" class="form-control @error('correo') is-invalid @enderror"
                                            name="correo" id="correo"  aria-describedby="correohelpId"
                                            placeholder="Nuevo correo" value="{{ old('correo', $Correo->email) }}">
                                            @error('correo')
                                                <small id="correohelpId"
                                                    class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-sm-12 col-md-4">
                                            <label for="" class="form-label fs-6 text-lead-500">Correo copia</label>
                                           <input type="text" class="form-control @error('cliente') is-invalid @enderror"
                                            name="cliente" id="cliente"  aria-describedby="clientehelpId"
                                            placeholder="Nuevo Cliente" value="{{ old('cliente') }}">
                                            @error('cliente')
                                                <small id="clientehelpId"
                                                    class="form-text text-muted invalid-feedback">{{ $message }}</small>
                                            @enderror
                                        </div>

                                </div>
                                <x-jet-button type="submit">Modificar</x-jet-button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
