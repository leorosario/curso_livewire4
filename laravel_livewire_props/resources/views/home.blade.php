<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LIVEWIRE PROPERTIES</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="flex flex-col items-center justify-center h-screen bg-slate-900 text-white">

    <livewire:meu-componente :id="$id" />

    <livewire:meu-componente-bulk :info="$info" />

    <livewire:meu-componente-data-binding />


    <div class="flex gap-4 mt-4">
        <livewire:counter-variable-increment incrementValue="1" />
        <livewire:counter-variable-increment incrementValue="10" />
        <livewire:counter-variable-increment incrementValue="100" />
    </div>

    @livewireScripts
</body>

</html>
