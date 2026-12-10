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
}
