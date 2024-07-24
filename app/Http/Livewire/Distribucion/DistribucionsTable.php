<?php

namespace App\Http\Livewire\Distribucion;

use App\Exports\DistribucionExport;
use App\Models\Warehouse;
use App\Models\Distribucion;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\LinkColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Columns\ButtonGroupColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateFilter;

class DistribucionsTable extends DataTableComponent
{
    // protected $model = Distribucion::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
        $this->setBulkActions([
        'deleteSelected' => 'Eliminar',
        'exportSelected' => 'Exportar'
        ]);
    }

    public function filters(): array
    {
        return [
         SelectFilter::make('Almacen')
         ->options([
            '' => 'Todos',
            Warehouse::query()->whereIn('id', [6,7,8,9,10,11])->get()->keyBy('id')->map(fn($warehose) => $warehose->name)
         ])
         ->filter(function($query, $value){
        if ($value != '') {
        $query->where('distribucions.warehouse_id', $value);
        }
         }),

         DateFilter::make('Hasta')
         ->filter(function($query, $value){
         $query->whereDate('distribucions.fecha','>=', $value);
         }),

         DateFilter::make('Desde')
         ->filter(function($query, $value){
         $query->whereDate('distribucions.fecha','<=', $value);
         }),
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),
            Column::make("Fecha", "fecha")
                ->sortable()
                ->searchable(),
            Column::make("Centro de Distribucion", "Almacen.name")
                ->sortable()
                ->searchable(),
            Column::make("Tipo de check", "tipo_check")
                ->sortable()
                ->searchable(),
            Column::make("Tipo de flota", "tipo_flota")
                ->sortable()
                ->searchable(),
            Column::make("Placa del camion", "Placa.name")
                ->collapseOnMobile()
                ->searchable(),
               Column::make('Contuctor', 'Empleado.name')
                ->collapseOnMobile()
                ->searchable(),
            Column::make("Created at", "created_at")
                ->collapseOnMobile(),
             ButtonGroupColumn::make('Action')
             ->buttons([
         LinkColumn::make('Action')
             ->title(fn() => '')
            //  ->icon()
             ->location(fn($row) => route('adm.Distribucion.pdf',['id' => encrypt($row->id)]))
             ->attributes(function() {
                 return [
                     'target' => '_blank',
                     'class' => 'fa fa-file-pdf btn btn-sm btn-danger',

                 ];
             }),
             ])
             ->collapseOnMobile(),
        ];
    }

    public function builder(): builder
    {
      return Distribucion::where('distribucions.estado', 1);
    }

    public function deleteSelected()
    {
        if ($this->getSelected()) {
            $Eliminar = DB::table('distribucions')->whereIn('id', $this->getSelected())->update([
                'estado' => 0
            ]);

            $this->clearSelected();
        } else {
            $this->emit('error', 'No hay registro Seleccionados');
        }
    }

    public function exportSelected()
    {
        if ($this->getSelected()) {
        $distribucion = Distribucion::whereIn('id', $this->getSelected())->get();
        $this->clearSelected();
          return Excel::download(new DistribucionExport($distribucion), 'Solicitides-Distribucion.xlsx');
        } else {
           return Excel::download(new DistribucionExport($this->getRows()), 'Solicitides-Distribucion.xlsx');
        }
    }

}
