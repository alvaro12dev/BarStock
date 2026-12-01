<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\DetalleInventario;
use App\Models\Distribuidor;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InventarioHistoricoYComparativaTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_historico_filtra_por_estado_ano_y_mes_y_muestra_el_conteo(): void
    {
        $enero = $this->crearInventario(['nombre' => 'Enero 2025', 'fecha_inicio' => '2025-01-15']);
        $febrero = $this->crearInventario([
            'nombre' => 'Febrero 2025',
            'fecha_inicio' => '2025-02-15',
            'estado' => 'cerrado',
            'fecha_cierre' => '2025-02-20',
        ]);
        $this->crearInventario(['nombre' => 'Febrero 2024', 'fecha_inicio' => '2024-02-15']);
        $producto = $this->crearProducto();
        $enero->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 3]);

        $response = $this->get(route('inventarios.index', [
            'estado' => 'abierto', 'anio' => 2025, 'mes' => 1,
        ]));

        $response->assertOk()
            ->assertSee('Comparativas')
            ->assertSee('Enero 2025')
            ->assertDontSee('Febrero 2025')
            ->assertDontSee('Febrero 2024')
            ->assertSee('>1</td>', false);

        $all = $this->get(route('inventarios.index'));
        $all->assertOk()->assertSeeInOrder(['Febrero 2025', 'Enero 2025', 'Febrero 2024']);
    }

    public function test_filtro_invalido_vuelve_al_historico_sin_bucle_de_redireccion(): void
    {
        $this->get(route('inventarios.index', ['mes' => 13]))
            ->assertRedirect(route('inventarios.index'))
            ->assertSessionHasErrors('mes');

        $this->get(route('inventarios.index'))
            ->assertOk()
            ->assertSee('The mes field must be between 1 and 12.');
    }

    public function test_comparativa_solo_ofrece_cerrados_y_calcula_variaciones_y_faltantes(): void
    {
        $primero = $this->crearInventario(['estado' => 'cerrado', 'fecha_cierre' => '2025-01-31']);
        $segundo = $this->crearInventario(['estado' => 'cerrado', 'fecha_cierre' => '2025-02-28']);
        $abierto = $this->crearInventario(['nombre' => 'No debe aparecer']);

        $aumenta = $this->crearProducto('Aumenta');
        $disminuye = $this->crearProducto('Disminuye');
        $ceroConstante = $this->crearProducto('Cero constante');
        $ceroConExistencia = $this->crearProducto('Base cero');
        $soloPrimero = $this->crearProducto('Solo primero');
        $soloSegundo = $this->crearProducto('Solo segundo');
        $mismoNombreKg = $this->crearProducto('Producto con otra unidad', 'kg');
        $mismoNombreG = $this->crearProducto('Producto con otra unidad', 'g');

        $this->crearDetalle($primero, $aumenta, 10);
        $this->crearDetalle($segundo, $aumenta, 15);
        $this->crearDetalle($primero, $disminuye, 10);
        $this->crearDetalle($segundo, $disminuye, 5);
        $this->crearDetalle($primero, $ceroConstante, 0);
        $this->crearDetalle($segundo, $ceroConstante, 0);
        $this->crearDetalle($primero, $ceroConExistencia, 0);
        $this->crearDetalle($segundo, $ceroConExistencia, 4);
        $this->crearDetalle($primero, $soloPrimero, 2);
        $this->crearDetalle($segundo, $soloSegundo, 7);
        $this->crearDetalle($primero, $mismoNombreKg, 1);
        $this->crearDetalle($segundo, $mismoNombreG, 1000);

        $this->get(route('inventarios.comparativa'))
            ->assertOk()
            ->assertSee('Comparar')
            ->assertSee($primero->nombre)
            ->assertSee($segundo->nombre)
            ->assertDontSee($abierto->nombre);

        $this->post(route('inventarios.comparar'), [
            'inventario_1' => $primero->id,
            'inventario_2' => $segundo->id,
        ])->assertOk()
            ->assertSee('Diferencia absoluta')
            ->assertSee('Variación porcentual')
            ->assertSee('Primer inventario: ' . $primero->nombre)
            ->assertSee('Segundo inventario: ' . $segundo->nombre)
            ->assertSee($aumenta->distribuidor->nombre)
            ->assertSee($aumenta->categoria->nombre)
            ->assertViewHas('filas', function ($filas) use (
                $aumenta,
                $disminuye,
                $ceroConstante,
                $ceroConExistencia,
                $soloPrimero,
                $soloSegundo,
                $mismoNombreKg,
                $mismoNombreG
            ) {
                $porProducto = $filas->keyBy(fn ($fila) => $fila['producto']->id);
                $aumento = $porProducto->get($aumenta->id);
                $disminucion = $porProducto->get($disminuye->id);
                $ceros = $porProducto->get($ceroConstante->id);
                $baseCero = $porProducto->get($ceroConExistencia->id);
                $primeroSolo = $porProducto->get($soloPrimero->id);
                $segundoSolo = $porProducto->get($soloSegundo->id);
                $unidadKg = $porProducto->get($mismoNombreKg->id);
                $unidadG = $porProducto->get($mismoNombreG->id);

                return $aumento['variacion'] === 5.0
                    && $aumento['porcentaje'] === 50.0
                    && $aumento['estado'] === 'aumento'
                    && $disminucion['variacion'] === -5.0
                    && $disminucion['porcentaje'] === -50.0
                    && $disminucion['estado'] === 'disminucion'
                    && $ceros['variacion'] === 0.0
                    && $ceros['porcentaje'] === 0.0
                    && $ceros['estado'] === 'sin_cambios'
                    && $baseCero['variacion'] === 4.0
                    && $baseCero['porcentaje'] === null
                    && $primeroSolo['cantidad2'] === null
                    && $primeroSolo['variacion'] === null
                    && $primeroSolo['estado'] === 'solo_uno'
                    && $segundoSolo['cantidad1'] === null
                    && $segundoSolo['variacion'] === null
                    && $segundoSolo['estado'] === 'solo_uno'
                    && $unidadKg['variacion'] === null
                    && $unidadKg['estado'] === 'solo_uno'
                    && $unidadG['variacion'] === null
                    && $unidadG['estado'] === 'solo_uno';
            });
    }

    public function test_comparativa_rechaza_inventarios_abiertos_o_identicos(): void
    {
        $cerrado = $this->crearInventario(['estado' => 'cerrado', 'fecha_cierre' => '2025-01-31']);
        $abierto = $this->crearInventario();

        $this->from(route('inventarios.comparativa'))
            ->post(route('inventarios.comparar'), [
                'inventario_1' => $cerrado->id,
                'inventario_2' => $cerrado->id,
            ])->assertRedirect(route('inventarios.comparativa'))
            ->assertSessionHasErrors('inventario_2');

        $this->from(route('inventarios.comparativa'))
            ->post(route('inventarios.comparar'), [
                'inventario_1' => $cerrado->id,
                'inventario_2' => $abierto->id,
            ])->assertRedirect(route('inventarios.comparativa'))
            ->assertSessionHasErrors('inventario_2');

        $this->from(route('inventarios.comparativa'))
            ->post(route('inventarios.comparar'), [
                'inventario_1' => $cerrado->id,
                'inventario_2' => 999999,
            ])->assertRedirect(route('inventarios.comparativa'))
            ->assertSessionHasErrors('inventario_2');
    }

    public function test_inventario_cerrado_no_permite_edicion_de_cantidades_o_productos(): void
    {
        $inventario = $this->crearInventario(['estado' => 'cerrado', 'fecha_cierre' => '2025-01-31']);
        $producto = $this->crearProducto();
        $productoNuevo = $this->crearProducto('No añadir al inventario cerrado');
        $detalle = $this->crearDetalle($inventario, $producto, 5);

        $this->get(route('inventarios.productos', $inventario->id))
            ->assertRedirect(route('inventarios.show', $inventario->id));

        $this->post(route('inventarios.guardarProductos', $inventario->id), [
            'productos' => [$productoNuevo->id],
        ])->assertRedirect(route('inventarios.show', $inventario->id))
            ->assertSessionHas('error', 'No puedes modificar un inventario cerrado.');

        $this->put(route('inventarios.actualizarCantidades', $inventario->id), [
            'cantidades' => [$detalle->id => 99],
        ])->assertRedirect(route('inventarios.show', $inventario->id));

        $this->assertDatabaseHas('detalles_inventario', [
            'id' => $detalle->id,
            'cantidad' => '5.000',
        ]);
        $this->assertDatabaseMissing('detalles_inventario', [
            'inventario_id' => $inventario->id,
            'producto_id' => $productoNuevo->id,
        ]);

        $this->get(route('inventarios.show', $inventario->id))
            ->assertOk()
            ->assertDontSee('name="cantidades[' . $detalle->id . ']"', false)
            ->assertDontSee('action="' . route('inventarios.actualizarCantidades', $inventario->id) . '"', false);
    }

    public function test_cierre_desde_detalle_cierra_el_inventario(): void
    {
        $inventario = $this->crearInventario();

        $this->patch(route('inventarios.cerrar', $inventario->id))
            ->assertRedirect(route('inventarios.show', $inventario->id));

        $this->assertDatabaseHas('inventarios', [
            'id' => $inventario->id,
            'estado' => 'cerrado',
        ]);
    }

    public function test_inventario_se_crea_se_le_anade_un_producto_y_se_actualiza_la_cantidad(): void
    {
        $producto = $this->crearProducto('Flujo de inventario');

        $this->post(route('inventarios.store'), [
            'nombre' => 'Inventario de flujo',
            'fecha_inicio' => '2025-03-01',
            'observaciones' => null,
        ])->assertRedirect(route('inventarios.index'));

        $inventario = Inventario::where('nombre', 'Inventario de flujo')->firstOrFail();
        $this->get(route('inventarios.create'))->assertOk();
        $this->get(route('inventarios.productos', $inventario))->assertOk();
        $this->post(route('inventarios.guardarProductos', $inventario), [
            'productos' => [$producto->id],
        ])->assertRedirect(route('inventarios.show', $inventario));

        $detalle = $inventario->detalles()->where('producto_id', $producto->id)->firstOrFail();
        $this->put(route('inventarios.actualizarCantidades', $inventario), [
            'cantidades' => [$detalle->id => 8.5],
        ])->assertRedirect(route('inventarios.show', $inventario));
        $this->assertDatabaseHas('detalles_inventario', ['id' => $detalle->id, 'cantidad' => '8.500']);
        $this->get(route('inventarios.show', $inventario))->assertOk();
    }

    public function test_no_se_puede_cambiar_unidad_de_producto_con_historial(): void
    {
        $inventario = $this->crearInventario(['estado' => 'cerrado', 'fecha_cierre' => '2025-01-31']);
        $producto = $this->crearProducto();
        $this->crearDetalle($inventario, $producto, 5);

        $this->from(route('productos.edit', $producto->id))
            ->put(route('productos.update', $producto->id), [
                'nombre' => $producto->nombre,
                'distribuidor_id' => $producto->distribuidor_id,
                'categoria_id' => $producto->categoria_id,
                'unidad_medida' => 'g',
                'observaciones' => null,
                'activo' => true,
            ])->assertRedirect(route('productos.edit', $producto->id))
            ->assertSessionHasErrors('unidad_medida');

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'unidad_medida' => 'kg',
        ]);
    }

    public function test_comparativa_usa_carga_eager_y_evitan_consultas_por_producto(): void
    {
        $primero = $this->crearInventario(['estado' => 'cerrado', 'fecha_cierre' => '2025-01-31']);
        $segundo = $this->crearInventario(['estado' => 'cerrado', 'fecha_cierre' => '2025-02-28']);

        for ($indice = 0; $indice < 15; $indice++) {
            $producto = $this->crearProducto('Producto ' . $indice);
            $this->crearDetalle($primero, $producto, $indice);
            $this->crearDetalle($segundo, $producto, $indice + 1);
        }

        $selects = 0;
        DB::listen(function (QueryExecuted $query) use (&$selects) {
            if (str_starts_with(strtolower(ltrim($query->sql)), 'select')) {
                $selects++;
            }
        });

        $this->post(route('inventarios.comparar'), [
            'inventario_1' => $primero->id,
            'inventario_2' => $segundo->id,
        ])->assertOk();

        $this->assertLessThanOrEqual(10, $selects);
    }

    private function crearInventario(array $atributos = []): Inventario
    {
        return Inventario::create(array_merge([
            'nombre' => 'Inventario ' . uniqid(),
            'fecha_inicio' => '2025-01-01',
            'estado' => 'abierto',
        ], $atributos));
    }

    private function crearProducto(string $nombre = 'Producto', string $unidad = 'kg'): Producto
    {
        $distribuidor = Distribuidor::create(['nombre' => 'Distribuidor ' . uniqid()]);
        $categoria = Categoria::create(['nombre' => 'Categoría ' . uniqid()]);

        return Producto::create([
            'nombre' => $nombre,
            'distribuidor_id' => $distribuidor->id,
            'categoria_id' => $categoria->id,
            'unidad_medida' => $unidad,
            'activo' => true,
        ]);
    }

    private function crearDetalle(Inventario $inventario, Producto $producto, int|float $cantidad): DetalleInventario
    {
        return $inventario->detalles()->create([
            'producto_id' => $producto->id,
            'cantidad' => $cantidad,
        ]);
    }
}
