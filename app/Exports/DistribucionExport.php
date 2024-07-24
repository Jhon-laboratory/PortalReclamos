<?php

namespace App\Exports;

use App\Models\Distribucion;
use Maatwebsite\Excel\Concerns\FromCollection;

class DistribucionExport implements FromCollection
{
     public $distribucion;

    public function __construct($distribuciones)
    {
      $this->distribucion = $distribuciones;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->distribucion;
    }
}
