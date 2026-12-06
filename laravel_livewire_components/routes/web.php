<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, "index"]);

Route::livewire('/pagina', 'pages::componente_pagina');

Route::livewire('/admin/dashboard/{admin_id}', 'admin::dashboard');
