<?php

namespace App\Livewire;

use App\Models\Usuarios;
use Livewire\Component;

class Dashboard extends Component
{

    

    public function render()
    {
         $usuario = Usuarios::all();
        return view('livewire.dashboard', compact('usuario'));
    }
}
