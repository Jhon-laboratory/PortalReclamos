<div>
   <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Listado de Solicitud</h3>
                </div>
                <!-- <div class="title_right">
                    <div class="col-md-5 col-sm-5   form-group pull-right top_search">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search for...">
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button">Go!</button>
                            </span>
                        </div>
                    </div>
                </div> -->
            </div>
            <div class="clearfix"></div>
         <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="x_panel">
                    <!-- <div class="x_title"> -->
                        <!-- <div class="mb-2">
                        <div class="clearfix"></div>
                </div> -->
                @livewire('distribucion.distribucions-table')
                {{-- <livewire:distribucion.distribucions-table /> --}}
            {{-- <table id="table_Distribucion" class="text-green-500 table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th data-priority="1">Fechas</th>
                        <th>Nombre del Transportista</th>
                        <th>Tipo de flota</th>
                        <th data-priority="1">Tipo de checklist</th>
                        <th data-priority="1">Sede</th>
                        <th data-priority="1">Placa</th>
                        <th data-priority="1">Kilometraje</th>
                        <th data-priority="2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                  @foreach ( $Solicitud_checklist as $Solicitudes )
                    <tr>
                        <td>
                        {{ $Solicitudes->id }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table> --}}
            <!-- </div> -->
         </div>
       </div>
      </div>
    </div>
  </div>
</div>
@push('scripts')
 <script>
    Livewire.on('error', function(messages){
    Swal.fire({
  icon: "error",
  title: "Oops...",
  text: messages,
});
 });
 </script>
@endpush
