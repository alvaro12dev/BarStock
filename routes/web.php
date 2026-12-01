
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\DistribuidorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProfileController;

// Todas las rutas de BarStock requieren iniciar sesión
Route::middleware('auth')->group(function () {

    Route::get('/', [PanelController::class, 'index'])->name('panel');

    Route::resource('distribuidores', DistribuidorController::class)
        ->except(['show']);

    Route::resource('productos', ProductoController::class)
        ->except(['show']);

    Route::resource('categorias', CategoriaController::class)
        ->except(['show']);

    Route::resource('inventarios', InventarioController::class)
        ->except(['show', 'edit', 'update', 'destroy']);

    // Histórico y comparativas
    Route::get('/inventarios/comparativa', [InventarioController::class, 'comparativa'])
        ->name('inventarios.comparativa');

    Route::post('/inventarios/comparativa', [InventarioController::class, 'comparar'])
        ->name('inventarios.comparar');

    // Detalle y gestión de inventarios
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

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Autenticación Breeze
require __DIR__ . '/auth.php';
