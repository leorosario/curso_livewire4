<?php

use Livewire\Component;

new class extends Component
{
    public $todos = [];
    public $todo_text = "";

    public function addTodo(){
        // 1. forma de adicionar o texto à coleção e limpar o conteúdo do input
        // $this->todos[] = $this->todo_text;
        // $this->todo_text = '';

        // 2. forma de adicionar o texto à coleção e limpar o conteúdo do input
        // $this->todos[] = $this->todo_text;
        // $this->reset('todo_text');

        // 3. forma de adicionar o texto à coleção e limpar o conteúdo do input
        $this->todos[] = $this->pull('todo_text');
        
    }

    public function render()
    {
        return $this->view()->layout('layouts::todo_layout');
    }
};
?>

<div class="w-200 rounded-x1 border border-cyan-600 p-8">
    <div class="mb-4 text-end">
        <input wire:model='todo_text' type="text" class="w-full rounded-md bg-slate-600 p-2 mb-4">
        <button wire:click='addTodo' class="p-2 px-4 bg-slate-600 rounded hover:bg-cyan-700 cursor-pointer">Adicionar Tarefa</button>
    </div>

    <div class="text-start">
        @if (count($todos) == 0)
            <p class="text-center text-gray-400">Nenhuma tarefa na lista</p> 
        @else
            <ul>
                @foreach ($todos as $tarefa)
                    <li class="mb-1 bg-cyan-950 p-1">{{ $tarefa }}</li>
                @endforeach
            </ul>
        @endif
    </div>
</div>