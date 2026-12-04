<?php

use Livewire\Component;

new class extends Component
{
    public $count = 0;

    public function increment(){
        $this->count++;
    }
};
?>

<div>
    <h1>Valor do componente <span style="color:red">{{ $count }}</span></h1>
    <button wire:click="increment">Incrementar</button>
</div>