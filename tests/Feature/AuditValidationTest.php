<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Distribuidor;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuditValidationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_cantidades_se_validan_segun_la_unidad_y_los_rechazos_no_alteran_el_recuento(): void
    {
        $inventario = Inventario::create([
            'nombre' => 'Inventario validación cantidades',
            'fecha_inicio' => '2026-12-01',
            'estado' => 'abierto',
        ]);

        $unidades = $this->producto('Producto unidades', 'unidades');
        $kg = $this->producto('Producto kg', 'kg');
        $litros = $this->producto('Producto litros', 'L');
        $detalleUnidades = $inventario->detalles()->create(['producto_id' => $unidades->id, 'cantidad' => 6]);
        $detalleKg = $inventario->detalles()->create(['producto_id' => $kg->id, 'cantidad' => 1.125]);
        $detalleLitros = $inventario->detalles()->create(['producto_id' => $litros->id, 'cantidad' => 2]);

        $this->put(route('inventarios.actualizarCantidades', $inventario), [
            'cantidades' => [
                $detalleUnidades->id => '7',
                $detalleKg->id => '1.250',
                $detalleLitros->id => '2.500',
            ],
        ])->assertRedirect(route('inventarios.show', $inventario));

        $this->assertDatabaseHas('detalles_inventario', ['id' => $detalleUnidades->id, 'cantidad' => '7.000']);
        $this->assertDatabaseHas('detalles_inventario', ['id' => $detalleKg->id, 'cantidad' => '1.250']);
        $this->assertDatabaseHas('detalles_inventario', ['id' => $detalleLitros->id, 'cantidad' => '2.500']);

        $this->from(route('inventarios.show', $inventario))
            ->put(route('inventarios.actualizarCantidades', $inventario), [
                'cantidades' => [$detalleUnidades->id => '7.5'],
            ])->assertRedirect(route('inventarios.show', $inventario))
            ->assertSessionHasErrors(["cantidades.{$detalleUnidades->id}"]);
        $this->assertDatabaseHas('detalles_inventario', ['id' => $detalleUnidades->id, 'cantidad' => '7.000']);

        $this->put(route('inventarios.actualizarCantidades', $inventario), [
            'cantidades' => [$detalleKg->id => '-0.5'],
        ])->assertSessionHasErrors(["cantidades.{$detalleKg->id}"]);
        $this->assertDatabaseHas('detalles_inventario', ['id' => $detalleKg->id, 'cantidad' => '1.250']);
    }

    public function test_productos_validan_nombre_unico_por_distribuidor_al_crear_y_editar(): void
    {
        $distribuidor = Distribuidor::create(['nombre' => 'Distribuidor duplicados']);
        $otroDistribuidor = Distribuidor::create(['nombre' => 'Otro distribuidor duplicados']);
        $categoria = Categoria::create(['nombre' => 'Categoría duplicados']);
        $existente = $this->producto('Cerveza única', 'kg', $distribuidor, $categoria);

        $this->from(route('productos.create'))
            ->post(route('productos.store'), $this->atributosProducto('Cerveza única', $distribuidor, $categoria))
            ->assertRedirect(route('productos.create'))
            ->assertSessionHasErrors('nombre');

        $otro = $this->producto('Cerveza única', 'kg', $otroDistribuidor, $categoria);
        $this->assertDatabaseHas('productos', ['id' => $otro->id, 'distribuidor_id' => $otroDistribuidor->id]);

        $this->put(route('productos.update', $existente), $this->atributosProducto('Cerveza única', $distribuidor, $categoria))
            ->assertRedirect(route('productos.index'));

        $ocupado = $this->producto('Nombre ocupado', 'kg', $distribuidor, $categoria);
        $this->from(route('productos.edit', $existente))
            ->put(route('productos.update', $existente), $this->atributosProducto('Nombre ocupado', $distribuidor, $categoria))
            ->assertRedirect(route('productos.edit', $existente))
            ->assertSessionHasErrors('nombre');

        $this->assertDatabaseHas('productos', ['id' => $existente->id, 'nombre' => 'Cerveza única']);
        $this->assertDatabaseHas('productos', ['id' => $ocupado->id, 'nombre' => 'Nombre ocupado']);
    }

    private function producto(string $nombre, string $unidad, ?Distribuidor $distribuidor = null, ?Categoria $categoria = null): Producto
    {
        $distribuidor ??= Distribuidor::create(['nombre' => 'Distribuidor ' . uniqid()]);
        $categoria ??= Categoria::create(['nombre' => 'Categoría ' . uniqid()]);

        return Producto::create([
            'nombre' => $nombre,
            'distribuidor_id' => $distribuidor->id,
            'categoria_id' => $categoria->id,
            'unidad_medida' => $unidad,
            'activo' => true,
        ]);
    }

    private function atributosProducto(string $nombre, Distribuidor $distribuidor, Categoria $categoria): array
    {
        return [
            'nombre' => $nombre,
            'distribuidor_id' => $distribuidor->id,
            'categoria_id' => $categoria->id,
            'unidad_medida' => 'kg',
            'observaciones' => null,
            'activo' => true,
        ];
    }
}
