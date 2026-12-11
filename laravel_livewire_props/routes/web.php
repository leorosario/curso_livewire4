<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');

Route::get('/show/{id}', [MainController::class, 'show'])->name('show');

Route::livewire('/componente/{name}', 'meu-componente-dois')->name('componente-dois');

Route::get('/bulk', [MainController::class, 'bulk'])->name('bulk');

Route::get('/counter', [MainController::class, 'counter'])->name('counter');

Route::livewire('/todo', 'todo-list')->name('todo-list');