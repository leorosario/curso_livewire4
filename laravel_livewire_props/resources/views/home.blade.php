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

    @php
        $message = "Olá, este é um exemplo de mensagem passada para o componente";
    @endphp
    <livewire:meu-componente created_at="2000-12-25" :message="$message" value='teste' />    

    @livewireScripts
</body>
</html>
