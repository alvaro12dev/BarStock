<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Distribuidor;
use App\Models\Inventario;
use App\Models\PlantillaInventario;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ExistenciasYPlantillasTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_alertas_usan_el_ultimo_inventario_cerrado_y_no_el_abierto(): void
    {
        $producto = $this->producto('Sin stock', 5);
        $cerrado = $this->inventario('2026-01-01', 'cerrado');
        $abierto = $this->inventario('2026-02-01', 'abierto');
        $cerrado->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 3]);
        $abierto->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 0]);
        $pendiente = $this->producto('Pendiente');

        $this->get(route('existencias.alertas'))->assertOk()->assertSee('Por debajo del mínimo')->assertSee('Pendiente de control')
            ->assertViewHas('alertas', fn ($alertas) => $alertas->count() === 2
                && $alertas->firstWhere('producto.id', $producto->id)['tipo'] === 'bajo_minimo'
                && $alertas->firstWhere('producto.id', $pendiente->id)['tipo'] === 'pendiente');
    }

    public function test_crea_inventario_con_productos_de_plantilla_en_cero(): void
    {
        $producto = $this->producto('Agua');
        $plantilla = PlantillaInventario::create(['nombre' => 'Bebidas']);
        $plantilla->productos()->attach($producto);

        $this->post(route('inventarios.store'), [
            'nombre' => 'Recuento de prueba', 'fecha_inicio' => '2026-12-01', 'plantilla_id' => $plantilla->id,
        ])->assertRedirect(route('inventarios.index'));

        $inventario = Inventario::where('nombre', 'Recuento de prueba')->firstOrFail();
        $this->assertDatabaseHas('detalles_inventario', ['inventario_id' => $inventario->id, 'producto_id' => $producto->id, 'cantidad' => 0]);
    }

    public function test_empleado_sin_permiso_no_puede_abrir_alertas_ni_plantillas(): void
    {
        $empleado = User::factory()->create();
        $empleado->forceFill(['role' => User::ROLE_EMPLOYEE, 'permissions' => ['ver_alertas_existencias' => false, 'gestionar_plantillas' => false]])->save();
        $this->actingAs($empleado);
        $this->get(route('existencias.alertas'))->assertForbidden();
        $this->get(route('plantillas.index'))->assertForbidden();
    }

    private function producto(string $nombre, ?float $minimo = null): Producto
    {
        $d = Distribuidor::create(['nombre' => 'Distribuidor '.uniqid()]);
        $c = Categoria::create(['nombre' => 'Categoría '.uniqid()]);
        return Producto::create(['nombre' => $nombre, 'distribuidor_id' => $d->id, 'categoria_id' => $c->id, 'unidad_medida' => 'unidades', 'stock_minimo' => $minimo, 'activo' => true]);
    }

    private function inventario(string $fecha, string $estado): Inventario
    {
        return Inventario::create(['nombre' => 'Inventario '.uniqid(), 'fecha_inicio' => $fecha, 'fecha_cierre' => $estado === 'cerrado' ? $fecha : null, 'estado' => $estado]);
    }
}
