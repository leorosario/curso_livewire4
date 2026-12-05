<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LABORATÓRIO DE COMPONENTES</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="bg-slate-900 text-slate-400 m-5">
    <p class="text-red-500">TESTE</p>

    <p class="text-2x1 text-center mb-2">LABORATÓRIO DE COMPONENTES</p>
    <hr class="mb-2">
    
    <livewire:counter />
    <livewire:user.login />
    <livewire:admin.login />
    <livewire:admin.register />

    {{-- componente multi-file --}}
    <livewire:componente_multi_file />

    {{-- componente padrão com css e js --}}
    <livewire:componente_com_css_e_js />

    {{-- Componente usado para conversões --}}
    <livewire:componente_para_converter />

    {{-- componente legacy --}}
    <livewire:componente_formato_legacy />

    @livewireScripts
</body>
</html>
