<?php

use Livewire\Component;

new class extends Component
{
    public $word = "Livewire";
};
?>

<div class="w-200 mt-4 p-4 rounded-lg border border-red-300">
    <input class="border border-slate-400 p-2 w-full" wire:model.live='word' type="text" placeholder="Digite algo...">
    <p class="text-4x1 mt-4">{{ $word }}</p>
</div>