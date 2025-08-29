<?php

namespace App\Http\Livewire\Guest;

use Livewire\Component;

class FormularioDePrueba extends Component
{
    public function render()
    {
        return view('livewire.guest.formulario-de-prueba')->layout('layouts.guest2');
    }
}
