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

<div class="meu-componente">
    <p class="meu-titulo">Estilo personalizado</p>
    <h1>Valor do componente <span style="color:red">{{ $count }}</span></h1>
    <button wire:click="increment" class="meu-botao">Incrementar</button>
    <p onclick="consoleLog()">Clicar aqui</p>
</div>