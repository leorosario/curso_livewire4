<?php

use Livewire\Component;

new class extends Component
{
    protected $surname = 'Rosário';
    public $complete_name;

    public function mount($name){
        $this->complete_name = $name . ' ' . $this->surname;
    }
};
?>

<div>
    <p class="text-2x1">O meu nome é <strong>{{ $complete_name }}</strong></p>
</div>