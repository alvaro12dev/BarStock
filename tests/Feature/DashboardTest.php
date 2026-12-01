<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Distribuidor;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_panel_muestra_estadisticas_reales_y_carga_inventarios_sin_consultas_por_fila(): void
    {
        $usuario = User::factory()->create();
        $distribuidorActivo = Distribuidor::create(['nombre' => 'Activo', 'activo' => true]);
        Distribuidor::create(['nombre' => 'Inactivo', 'activo' => false]);
        $categoria = Categoria::create(['nombre' => 'Bebidas', 'activo' => true]);
        Categoria::create(['nombre' => 'Varios', 'activo' => true]);
        $productoActivo = Producto::create([
            'nombre' => 'Agua', 'distribuidor_id' => $distribuidorActivo->id,
            'categoria_id' => $categoria->id, 'unidad_medida' => 'unidades', 'activo' => true,
        ]);
        Producto::create([
            'nombre' => 'Refresco', 'distribuidor_id' => $distribuidorActivo->id,
            'categoria_id' => $categoria->id, 'unidad_medida' => 'unidades', 'activo' => false,
        ]);
        $inventarioCerrado = Inventario::create([
            'nombre' => 'Recuento anterior', 'fecha_inicio' => '2026-01-10',
            'fecha_cierre' => '2026-01-10', 'estado' => 'cerrado',
        ]);
        $inventarioAbierto = Inventario::create([
            'nombre' => 'Recuento actual', 'fecha_inicio' => '2026-02-10', 'estado' => 'abierto',
        ]);
        $inventarioCerrado->detalles()->create(['producto_id' => $productoActivo->id, 'cantidad' => 10]);
        $inventarioAbierto->detalles()->create(['producto_id' => $productoActivo->id, 'cantidad' => 8]);

        $selects = 0;
        DB::listen(function (QueryExecuted $query) use (&$selects): void {
            if (str_starts_with(strtolower(ltrim($query->sql)), 'select')) {
                $selects++;
            }
        });

        $response = $this->actingAs($usuario)->get(route('panel'));

        $response->assertOk()
            ->assertViewHas('productosActivos', 1)
            ->assertViewHas('distribuidoresActivos', 1)
            ->assertViewHas('totalCategorias', 2)
            ->assertViewHas('totalInventarios', 2)
            ->assertViewHas('inventariosAbiertos', 1)
            ->assertViewHas('ultimoInventario', fn ($inventario) => $inventario->id === $inventarioAbierto->id)
            ->assertViewHas('inventariosRecientes', fn ($inventarios) => $inventarios->count() === 2)
            ->assertSee('Recuento actual')
            ->assertSee('10/02/2026');

        $this->assertLessThanOrEqual(5, $selects, 'El dashboard debe usar consultas agregadas y evitar consultas por inventario.');
    }
}
