<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Distribuidor;
use App\Models\Inventario;
use App\Models\PlantillaInventario;
use App\Models\Producto;
use App\Models\User;
use App\Services\ReportDataService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class StockIndicatorsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_productos_muestran_rojo_naranja_verde_neutro_sin_existencias_y_pendiente(): void
    {
        $below = $this->producto('Debajo', 5);
        $equal = $this->producto('Igual', 5);
        $above = $this->producto('Encima', 5);
        $noMinimum = $this->producto('Sin mínimo', null);
        $zero = $this->producto('Vacío', 5);
        $pending = $this->producto('Sin recuento', 5);
        $closed = $this->inventario('2026-10-01', 'cerrado');
        foreach ([[$below, 4], [$equal, 5], [$above, 6], [$noMinimum, 2], [$zero, 0]] as [$product, $quantity]) {
            $closed->detalles()->create(['producto_id' => $product->id, 'cantidad' => $quantity]);
        }

        $this->get(route('productos.index'))->assertOk()
            ->assertSee('Por debajo del mínimo')->assertSee('En el mínimo')->assertSee('Por encima del mínimo')
            ->assertSee('Sin mínimo configurado')->assertSee('Sin existencias')->assertSee('Pendiente de control')
            ->assertSee('bg-rose-100', false)->assertSee('bg-orange-100', false)->assertSee('bg-emerald-100', false);

        $this->get(route('existencias.alertas'))->assertOk()
            ->assertSee('Sin existencias')->assertSee('Por debajo del mínimo')->assertSee('Pendiente de control')
            ->assertDontSee('En el mínimo')->assertDontSee('Por encima del mínimo');
    }

    public function test_un_inventario_abierto_no_cambia_el_stock_confirmado_en_recuento_y_comparativa(): void
    {
        $producto = $this->producto('Existencia', 5);
        $closed1 = $this->inventario('2026-10-01', 'cerrado');
        $closed2 = $this->inventario('2026-11-01', 'cerrado');
        $open = $this->inventario('2026-12-01', 'abierto');
        $closed1->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 3]);
        $closed2->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 4]);
        $openDetail = $open->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 0]);

        $this->get(route('inventarios.show', $open))->assertOk()
            ->assertSee('Stock confirmado')->assertSee('Por debajo del mínimo')
            ->assertSee('name="cantidades['.$openDetail->id.']"', false);
        $this->post(route('inventarios.comparar'), ['inventario_1' => $closed1->id, 'inventario_2' => $closed2->id])
            ->assertOk()->assertSee('Stock actual confirmado')->assertSee('Por debajo del mínimo');
    }

    public function test_pantallas_de_seleccion_y_plantillas_muestran_estado_actual_confirmado(): void
    {
        $producto = $this->producto('Plantilla debajo', 10);
        $closed = $this->inventario('2026-11-01', 'cerrado');
        $closed->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 2]);
        $open = $this->inventario('2026-12-01', 'abierto');
        $onlyOpenProduct = $this->producto('Solo recuento abierto', 5);
        $open->detalles()->create(['producto_id' => $onlyOpenProduct->id, 'cantidad' => 0]);
        $plantilla = PlantillaInventario::create(['nombre' => 'Recuento rápido']);
        $plantilla->productos()->attach($producto);

        $this->get(route('inventarios.productos', $open))->assertOk()->assertSee('Stock confirmado')->assertSee('Por debajo del mínimo');
        $this->get(route('productos.index'))->assertOk()->assertSee('Solo recuento abierto')->assertSee('Pendiente de control');
        $this->get(route('plantillas.edit', $plantilla))->assertOk()->assertSee('Por debajo del mínimo');
    }

    public function test_panel_alertas_e_informes_comparten_el_ultimo_stock_cerrado(): void
    {
        $productoEmpate = $this->producto('Empate por ID', 5);
        $productoCero = $this->producto('Stock cero', 5);
        $productoPendiente = $this->producto('Solo abierto', 3);
        $productoSinMinimo = $this->producto('Sin mínimo', null);
        $productoEnMinimo = $this->producto('En mínimo', 5);

        $anterior = $this->inventario('2026-01-01', 'cerrado');
        $empateMenorId = $this->inventario('2026-02-01', 'cerrado');
        $empateMayorId = $this->inventario('2026-02-01', 'cerrado');
        $abiertoPosterior = $this->inventario('2026-03-01', 'abierto');
        $cierre = $this->inventario('2026-02-15', 'cerrado');

        $anterior->detalles()->create(['producto_id' => $productoEmpate->id, 'cantidad' => 2]);
        $empateMenorId->detalles()->create(['producto_id' => $productoEmpate->id, 'cantidad' => 6]);
        $empateMayorId->detalles()->create(['producto_id' => $productoEmpate->id, 'cantidad' => 4]);
        $abiertoPosterior->detalles()->create(['producto_id' => $productoEmpate->id, 'cantidad' => 0]);
        $cierre->detalles()->create(['producto_id' => $productoCero->id, 'cantidad' => 0]);
        $abiertoPosterior->detalles()->create(['producto_id' => $productoPendiente->id, 'cantidad' => 2]);
        $cierre->detalles()->create(['producto_id' => $productoSinMinimo->id, 'cantidad' => 6]);
        $cierre->detalles()->create(['producto_id' => $productoEnMinimo->id, 'cantidad' => 5]);

        $this->get(route('panel'))->assertOk()
            ->assertViewHas('productosActivos', 5)
            ->assertViewHas('sinExistencias', 1)
            ->assertViewHas('bajoMinimo', 1)
            ->assertViewHas('pendientesInventario', 1);

        $this->get(route('existencias.alertas'))->assertOk()
            ->assertViewHas('alertas', function ($alertas) use ($productoEmpate, $productoCero, $productoPendiente) {
                return $alertas->count() === 3
                    && $alertas->firstWhere('producto.id', $productoEmpate->id)['cantidad'] == 4
                    && $alertas->firstWhere('producto.id', $productoEmpate->id)['tipo'] === 'bajo_minimo'
                    && $alertas->firstWhere('producto.id', $productoCero->id)['tipo'] === 'sin_existencias'
                    && $alertas->firstWhere('producto.id', $productoPendiente->id)['tipo'] === 'pendiente';
            });

        $stocks = app(ReportDataService::class)->currentStocks([
            $productoEmpate->id,
            $productoCero->id,
            $productoPendiente->id,
        ]);
        $this->assertSame(4.0, (float) $stocks->get($productoEmpate->id)->cantidad);
        $this->assertNull($stocks->get($productoPendiente->id));

        $this->get(route('informes.alertas.pdf'))->assertOk();
    }

    private function producto(string $nombre, ?float $minimo): Producto
    {
        $distribuidor = Distribuidor::create(['nombre' => 'Distribuidor '.uniqid()]);
        $categoria = Categoria::create(['nombre' => 'Categoría '.uniqid()]);
        return Producto::create(['nombre' => $nombre, 'distribuidor_id' => $distribuidor->id, 'categoria_id' => $categoria->id,
            'unidad_medida' => 'kg', 'stock_minimo' => $minimo, 'activo' => true]);
    }

    private function inventario(string $fecha, string $estado): Inventario
    {
        return Inventario::create(['nombre' => 'Inventario '.uniqid(), 'fecha_inicio' => $fecha,
            'fecha_cierre' => $estado === 'cerrado' ? $fecha : null, 'estado' => $estado]);
    }
}
