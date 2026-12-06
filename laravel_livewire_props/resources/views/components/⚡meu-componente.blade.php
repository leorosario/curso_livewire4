<?php

use Livewire\Component;

new class extends Component
{
    // propriedades públicas do componente
    public $title = 'Titulo do componente';
    public $author = 'Leonardo Rosário';

    public $created_at;

    public $message;

    public $valor = 100;
    
    public function mount($value)
    {
        $this->valor = $value;
    }
};
?>

<div class="w-200 p-4 rounded-lg border border-sky-700">
    <p class="text-white">Este texto está dentro do componente</p>
    <p>O título do componente é: <span class="text-amber-500">{{ $title }}</span></p>
    <p>O autor deste componente é: <span class="text-amber-500">{{ $author }}</span></p>
    <p>Data de criação: <span class="text-amber-500">{{ $created_at }}</span></p>
    <p>Mensagem recebida: <span class="text-amber-500">{{ $message }}</span></p>
    <p>Valor: <span class="text-amber-500">{{ $valor }}</span></p>
</div>