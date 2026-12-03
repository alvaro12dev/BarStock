<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Distribuidor;
use App\Models\PlantillaInventario;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class PlantillaTransaccionesTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_crea_plantilla_con_varios_productos(): void
    {
        $productos = [$this->producto('Agua'), $this->producto('Zumo'), $this->producto('Café')];

        $this->post(route('plantillas.store'), [
            'nombre' => 'Bebidas',
            'descripcion' => 'Bebidas habituales',
            'productos' => array_map(fn (Producto $producto) => $producto->id, $productos),
        ])->assertRedirect(route('plantillas.index'));

        $plantilla = PlantillaInventario::where('nombre', 'Bebidas')->firstOrFail();
        $this->assertEqualsCanonicalizing(
            array_map(fn (Producto $producto) => $producto->id, $productos),
            $plantilla->productos()->allRelatedIds()->all()
        );
    }

    public function test_actualiza_plantilla_y_sustituye_sus_productos(): void
    {
        $anterior = $this->producto('Producto anterior');
        $nuevo1 = $this->producto('Producto nuevo 1');
        $nuevo2 = $this->producto('Producto nuevo 2');
        $plantilla = PlantillaInventario::create(['nombre' => 'Nombre anterior', 'descripcion' => 'Descripción anterior']);
        $plantilla->productos()->sync([$anterior->id]);

        $this->put(route('plantillas.update', $plantilla), [
            'nombre' => 'Nombre actualizado',
            'descripcion' => 'Descripción actualizada',
            'productos' => [$nuevo1->id, $nuevo2->id],
        ])->assertRedirect(route('plantillas.index'));

        $plantilla->refresh();
        $this->assertSame('Nombre actualizado', $plantilla->nombre);
        $this->assertSame('Descripción actualizada', $plantilla->descripcion);
        $this->assertEqualsCanonicalizing([$nuevo1->id, $nuevo2->id], $plantilla->productos()->allRelatedIds()->all());
    }

    public function test_fallo_al_sincronizar_durante_creacion_revierte_la_plantilla(): void
    {
        $producto = $this->producto('Producto de creación');
        $this->fallarAlInsertarRelacionPlantilla();
        $this->withoutExceptionHandling();

        $excepcion = null;
        try {
            $this->post(route('plantillas.store'), [
                'nombre' => 'Plantilla que debe revertirse',
                'productos' => [$producto->id],
            ]);
        } catch (RuntimeException $exception) {
            $excepcion = $exception;
        }
        $this->assertSame('Fallo controlado durante la sincronización.', $excepcion?->getMessage());

        $this->assertDatabaseMissing('plantillas_inventario', ['nombre' => 'Plantilla que debe revertirse']);
        $this->assertDatabaseMissing('plantilla_inventario_producto', ['producto_id' => $producto->id]);
    }

    public function test_fallo_al_sincronizar_durante_actualizacion_revierte_datos_y_productos(): void
    {
        $anterior = $this->producto('Producto conservado');
        $nuevo = $this->producto('Producto propuesto');
        $plantilla = PlantillaInventario::create(['nombre' => 'Plantilla original', 'descripcion' => 'Descripción original']);
        $plantilla->productos()->sync([$anterior->id]);
        $this->fallarAlInsertarRelacionPlantilla();
        $this->withoutExceptionHandling();

        $excepcion = null;
        try {
            $this->put(route('plantillas.update', $plantilla), [
                'nombre' => 'Nombre que debe revertirse',
                'descripcion' => 'Descripción que debe revertirse',
                'productos' => [$nuevo->id],
            ]);
        } catch (RuntimeException $exception) {
            $excepcion = $exception;
        }
        $this->assertSame('Fallo controlado durante la sincronización.', $excepcion?->getMessage());

        $plantilla->refresh();
        $this->assertSame('Plantilla original', $plantilla->nombre);
        $this->assertSame('Descripción original', $plantilla->descripcion);
        $this->assertEqualsCanonicalizing([$anterior->id], $plantilla->productos()->allRelatedIds()->all());
    }

    public function test_empleado_con_permiso_puede_crear_y_actualizar_plantillas(): void
    {
        $empleado = User::factory()->create();
        $empleado->forceFill([
            'role' => User::ROLE_EMPLOYEE,
            'permissions' => ['gestionar_plantillas' => true],
        ])->save();
        $this->actingAs($empleado);
        $producto = $this->producto('Producto con permiso');

        $this->post(route('plantillas.store'), [
            'nombre' => 'Plantilla autorizada',
            'productos' => [$producto->id],
        ])->assertRedirect(route('plantillas.index'));

        $plantilla = PlantillaInventario::where('nombre', 'Plantilla autorizada')->firstOrFail();
        $this->put(route('plantillas.update', $plantilla), [
            'nombre' => 'Plantilla autorizada editada',
            'productos' => [],
        ])->assertRedirect(route('plantillas.index'));

        $this->assertSame('Plantilla autorizada editada', $plantilla->fresh()->nombre);
        $this->assertCount(0, $plantilla->productos);
    }

    private function fallarAlInsertarRelacionPlantilla(): void
    {
        $falloProvocado = false;
        DB::connection()->beforeExecuting(function (string $query) use (&$falloProvocado): void {
            $sql = strtolower(ltrim($query));
            if (!$falloProvocado
                && str_starts_with($sql, 'insert')
                && str_contains($sql, 'plantilla_inventario_producto')) {
                $falloProvocado = true;
                throw new RuntimeException('Fallo controlado durante la sincronización.');
            }
        });
    }

    private function producto(string $nombre): Producto
    {
        $distribuidor = Distribuidor::create(['nombre' => 'Distribuidor ' . uniqid()]);
        $categoria = Categoria::create(['nombre' => 'Categoría ' . uniqid()]);

        return Producto::create([
            'nombre' => $nombre,
            'distribuidor_id' => $distribuidor->id,
            'categoria_id' => $categoria->id,
            'unidad_medida' => 'unidades',
            'activo' => true,
        ]);
    }
}
