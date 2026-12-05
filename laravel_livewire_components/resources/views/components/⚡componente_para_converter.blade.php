<?php

use Livewire\Component;

new class extends Component
{
    public $title = "Componente para converter";
};
?>

<div>
    <p>Título: {{ $title }}</p>
</div>