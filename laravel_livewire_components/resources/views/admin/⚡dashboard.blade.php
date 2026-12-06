<?php

use Livewire\Component;

new class extends Component
{
    public $admin_id;

    public function mount($admin_id){
        $this->admin_id = $admin_id;
    }
};
?>

<div>
    <p class="text-center mt-10 text-5x1">Esta é a dashboard do Admin.</p>

    <p class="text-center mt-10 text-2x1">Esta página iria mostrar as informações do ID: <strong class="text-red-500">{{ $admin_id }}</strong></p>

    <livewire:admin.login />
    <livewire:admin.register />
</div>