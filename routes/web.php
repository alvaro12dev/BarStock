
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\DistribuidorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PlantillaInventarioController;
use App\Http\Controllers\AlertaExistenciasController;
use App\Http\Controllers\InformeExportController;

// Todas las rutas de BarStock requieren iniciar sesión
Route::middleware('auth')->group(function () {

    Route::get('/', [PanelController::class, 'index'])
        ->middleware('permission:ver_panel')
        ->name('panel');

    Route::resource('distribuidores', DistribuidorController::class)
        ->except(['show'])
        ->middleware('permission:gestionar_distribuidores');

    Route::resource('productos', ProductoController::class)
        ->except(['show'])
        ->middleware('permission:gestionar_productos');

    Route::resource('categorias', CategoriaController::class)
        ->except(['show'])
        ->middleware('permission:gestionar_categorias');

    Route::get('/existencias/alertas', [AlertaExistenciasController::class, 'index'])->middleware('permission:ver_alertas_existencias')->name('existencias.alertas');
    Route::get('/existencias/alertas/exportar/excel', [InformeExportController::class, 'alertasExcel'])->middleware('permission:ver_alertas_existencias')->name('informes.alertas.excel');
    Route::get('/existencias/alertas/exportar/pdf', [InformeExportController::class, 'alertasPdf'])->middleware('permission:ver_alertas_existencias')->name('informes.alertas.pdf');
    Route::resource('plantillas', PlantillaInventarioController::class)->except(['show'])->middleware('permission:gestionar_plantillas');
    Route::post('/plantillas/{plantilla}/duplicar', [PlantillaInventarioController::class, 'duplicate'])->middleware('permission:gestionar_plantillas')->name('plantillas.duplicar');

    Route::get('/inventarios', [InventarioController::class, 'index'])
        ->middleware('permission:ver_historico')
        ->name('inventarios.index');

    Route::resource('inventarios', InventarioController::class)
        ->only(['create', 'store'])
        ->middleware('permission:gestionar_inventarios');

    // Histórico y comparativas
    Route::get('/inventarios/comparativa', [InventarioController::class, 'comparativa'])
        ->middleware('permission:ver_comparativas')
        ->name('inventarios.comparativa');

    Route::post('/inventarios/comparativa', [InventarioController::class, 'comparar'])
        ->middleware('permission:ver_comparativas')
        ->name('inventarios.comparar');

    Route::get('/inventarios/comparativa/exportar/excel', [InformeExportController::class, 'comparativaExcel'])->middleware('permission:ver_comparativas')->name('informes.comparativa.excel');
    Route::get('/inventarios/comparativa/exportar/pdf', [InformeExportController::class, 'comparativaPdf'])->middleware('permission:ver_comparativas')->name('informes.comparativa.pdf');

    // Detalle y gestión de inventarios
    Route::get('/inventarios/{inventario}', [InventarioController::class, 'show'])
        ->middleware('permission:gestionar_inventarios')
        ->name('inventarios.show');

    Route::get('/inventarios/{inventario}/exportar/excel', [InformeExportController::class, 'inventarioExcel'])->middleware('permission:gestionar_inventarios')->name('informes.inventario.excel');
    Route::get('/inventarios/{inventario}/exportar/pdf', [InformeExportController::class, 'inventarioPdf'])->middleware('permission:gestionar_inventarios')->name('informes.inventario.pdf');

    Route::get('/inventarios/{inventario}/productos', [InventarioController::class, 'productos'])
        ->middleware('permission:gestionar_inventarios')
        ->name('inventarios.productos');

    Route::post('/inventarios/{inventario}/productos', [InventarioController::class, 'guardarProductos'])
        ->middleware('permission:gestionar_inventarios')
        ->name('inventarios.guardarProductos');

    Route::delete('/inventarios/{inventario}/productos/{detalle}', [InventarioController::class, 'quitarProducto'])
        ->middleware('permission:gestionar_inventarios')
        ->name('inventarios.quitarProducto');

    Route::put('/inventarios/{inventario}/cantidades', [InventarioController::class, 'actualizarCantidades'])
        ->middleware('permission:gestionar_inventarios')
        ->name('inventarios.actualizarCantidades');

    Route::patch('/inventarios/{inventario}/cerrar', [InventarioController::class, 'cerrar'])
        ->middleware('permission:gestionar_inventarios')
        ->name('inventarios.cerrar');

    Route::middleware('admin')->group(function () {
        Route::resource('usuarios', UsuarioController::class)->except(['show']);
    });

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
