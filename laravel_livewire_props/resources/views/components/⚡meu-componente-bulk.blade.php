<?php

use Livewire\Component;

new class extends Component
{
    public $framework;
    public $package;
    public $version;

    public function mount($info){
        // $this->framework = $info['framework'];
        // $this->package = $info['package'];
        // $this->version = $info['version'];

        $this->fill($info);
    }
};
?>

<div class="w-200 mt-4 p-4 rounded-lg border border-yellow-300">
    <p>Framework: {{ $framework }}</p>
    <p>Package: {{ $package }}</p>
    <p>Version: {{ $version }}</p>
</div>