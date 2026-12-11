<?php

use Livewire\Component;

new class extends Component
{
    public $counter = 0;
    public $incrementValue = 1;

    public function Increment()
    {
        $this->counter += $this->incrementValue;
    }
};
?>

<div class="w-100 mt-4 p-4 rounded-lg border border-indigo-300">
    <p class="text-center text-4x1 mb-4">{{ $counter }}</p>

    <div class="text-center">
        <button wire:click='Increment' class="p-2 px-4 bg-indigo-400 text-black">Incrementar</button>
    </div>
</div>