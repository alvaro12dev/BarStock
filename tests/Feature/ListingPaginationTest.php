<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Distribuidor;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ListingPaginationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_catalogos_y_productos_se_paginan_y_muestran_totales_globales(): void
    {
        for ($i = 1; $i <= 16; $i++) {
            Distribuidor::create(['nombre' => sprintf('Distribuidor %02d', $i), 'activo' => true]);
            Categoria::create(['nombre' => sprintf('Categoría %02d', $i), 'activo' => true]);
        }

        $distribuidor = Distribuidor::create(['nombre' => 'Distribuidor productos', 'activo' => true]);
        $categoria = Categoria::first();
        for ($i = 1; $i <= 16; $i++) {
            Producto::create([
                'distribuidor_id' => $distribuidor->id,
                'categoria_id' => $categoria->id,
                'nombre' => sprintf('Producto %02d', $i),
                'unidad_medida' => 'unidades',
                'activo' => true,
            ]);
        }

        $this->get(route('distribuidores.index'))->assertOk()->assertSee('Mostrando 1–15 de 17 resultados');
        $this->get(route('distribuidores.index', ['page' => 2]))->assertOk()->assertSee('Mostrando 16–17 de 17 resultados');
        $this->get(route('categorias.index'))->assertOk()->assertSee('Mostrando 1–15 de 16 resultados');
        $this->get(route('categorias.index', ['page' => 2]))->assertOk()->assertSee('Mostrando 16–16 de 16 resultados');
        $this->get(route('productos.index'))->assertOk()->assertSee('Mostrando 1–15 de 16 resultados');
        $this->get(route('productos.index', ['page' => 2]))->assertOk()->assertSee('Mostrando 16–16 de 16 resultados')->assertSee('Producto 16');
    }

    public function test_inventarios_conservan_filtros_al_navegar_y_cuentan_solo_resultados_filtrados(): void
    {
        for ($i = 1; $i <= 16; $i++) {
            Inventario::create([
                'nombre' => sprintf('Inventario %02d', $i),
                'fecha_inicio' => sprintf('2026-%02d-01', (($i - 1) % 12) + 1),
                'estado' => 'cerrado',
            ]);
        }
        Inventario::create(['nombre' => 'Inventario abierto', 'fecha_inicio' => '2026-03-20', 'estado' => 'abierto']);

        $this->get(route('inventarios.index', ['estado' => 'cerrado', 'anio' => 2026]))
            ->assertOk()->assertSee('Mostrando 1–15 de 16 resultados')->assertSee('estado=cerrado');
        $this->get(route('inventarios.index', ['estado' => 'cerrado', 'anio' => 2026, 'page' => 2]))
            ->assertOk()->assertSee('Mostrando 16–16 de 16 resultados')->assertSee('estado=cerrado')->assertSee('anio=2026');
        $this->get(route('inventarios.index', ['estado' => 'abierto', 'anio' => 2025]))
            ->assertOk()->assertSee('Mostrando 0 de 0 resultados')->assertSee('Todavía no hay inventarios registrados.');
    }

    public function test_listados_vacios_y_permisos_se_conservan(): void
    {
        $this->get(route('productos.index'))->assertOk()->assertSee('Todavía no hay productos registrados.')->assertSee('Mostrando 0 de 0 resultados');
        $this->get(route('distribuidores.index'))->assertOk()->assertSee('Todavía no hay distribuidores registrados.');
        $this->get(route('categorias.index'))->assertOk()->assertSee('Todavía no hay categorías registradas.');
        $this->get(route('inventarios.index'))->assertOk()->assertSee('Todavía no hay inventarios registrados.');

        $empleadoSinPermisos = User::factory()->create();
        $empleadoSinPermisos->forceFill(['role' => User::ROLE_EMPLOYEE, 'permissions' => null])->save();
        $this->actingAs($empleadoSinPermisos)->get(route('productos.index'))->assertForbidden();
        $this->get(route('inventarios.index'))->assertForbidden();
    }
}
