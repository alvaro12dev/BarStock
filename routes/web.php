<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\DistribuidorController;

Route::get('/', [PanelController::class, 'index'])
    ->name('panel');

Route::resource('distribuidores', DistribuidorController::class)
    ->except(['show']);
