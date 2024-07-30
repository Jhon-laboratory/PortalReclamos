<div>
   <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Listado de Solicitud</h3>
                </div>
            </div>
            <div class="clearfix"></div>
         <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="x_panel">

                @livewire('distribucion.distribucions-table')
                {{-- <livewire:distribucion.distribucions-table /> --}}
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
