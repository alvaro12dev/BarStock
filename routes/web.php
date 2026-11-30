<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanelController;

Route::get('/', [PanelController::class, 'index'])->name('panel');