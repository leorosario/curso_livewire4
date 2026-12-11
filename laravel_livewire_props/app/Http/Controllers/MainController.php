<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        return view('home', ['id' => '']);
    }

    public function show($id)
    {
        return view('home', ['id' => $id]);
    }

    public function bulk()
    {
        // Dados para o componente inicial
        $id = 1000;

        // dados para o componente bulk
        $info = [
            'framework' => 'Laravel',
            'package' => 'Livewire',
            'version' => '4.x'
        ];
        
        return view('home', compact('id', 'info'));
    }

    public function counter()
    {
        // Dados para o componente inicial
        $id = 1000;

        // dados para o componente bulk
        $info = [
            'framework' => 'Laravel',
            'package' => 'Livewire',
            'version' => '4.x'
        ];
        
        return view('home', compact('id', 'info'));
    }
}
