<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\DistribuidorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InventarioController;


Route::get('/', [PanelController::class, 'index'])
    ->name('panel');

Route::resource('distribuidores', DistribuidorController::class)
    ->except(['show']);

Route::resource('categorias', CategoriaController::class)
    ->except(['show']);

Route::resource('productos', ProductoController::class)
    ->except(['show']);

Route::resource('inventarios', InventarioController::class)
    ->except(['show', 'edit', 'update', 'destroy']);

Route::get('/inventarios/comparativa', [InventarioController::class, 'comparativa'])
    ->name('inventarios.comparativa');

Route::post('/inventarios/comparativa', [InventarioController::class, 'comparar'])
    ->name('inventarios.comparar');

Route::get('/inventarios/{inventario}', [InventarioController::class, 'show'])
    ->name('inventarios.show');

Route::get('/inventarios/{inventario}/productos', [InventarioController::class, 'productos'])
    ->name('inventarios.productos');

Route::post('/inventarios/{inventario}/productos', [InventarioController::class, 'guardarProductos'])
    ->name('inventarios.guardarProductos');

Route::put('/inventarios/{inventario}/cantidades', [InventarioController::class, 'actualizarCantidades'])
    ->name('inventarios.actualizarCantidades');

Route::patch('/inventarios/{inventario}/cerrar', [InventarioController::class, 'cerrar'])
    ->name('inventarios.cerrar');
