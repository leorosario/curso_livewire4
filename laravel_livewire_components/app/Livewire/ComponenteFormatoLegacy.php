<?php

namespace App\Livewire;

use Livewire\Component;

class ComponenteFormatoLegacy extends Component
{
    public $mensagem = "Este é um compoente legado!";
    public function render()
    {
        return view('livewire.componente_formato_legacy');
    }
}
