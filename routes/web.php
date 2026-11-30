<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\DistribuidorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;


Route::get('/', [PanelController::class, 'index'])
    ->name('panel');

Route::resource('distribuidores', DistribuidorController::class)
    ->except(['show']);

Route::resource('categorias', CategoriaController::class)
    ->except(['show']);

Route::resource('productos', ProductoController::class)
    ->except(['show']);
