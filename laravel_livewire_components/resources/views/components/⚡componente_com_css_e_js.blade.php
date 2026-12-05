<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div class="text-center mt-6 text-white">
    <p class="cor-do-texto">Este componente vai ter CSS e JS próprios</p>
</div>


{{-- CSS --}}

<style>
    .cor-do-texto{
        color: orange;
    }
</style>

{{-- JS --}}
<script>
    console.log('Componente com CSS e JS a funcionar!');
</script>