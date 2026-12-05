<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('componente_multi_file')
        ->assertStatus(200);
});
