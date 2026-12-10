<?php

use Livewire\Component;

new class extends Component
{
    // propriedades públicas do componente    
    public $id;
};
?>

<div class="w-200 p-4 rounded-lg border border-sky-700">
    <p class="text-white">Este texto está dentro do componente</p>
   <p>O ID é: <span class="text-amber-500">{{ $id }}</span></p>
</div>