<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Distribuidor;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CatalogCrudTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_distribuidores_productos_y_categorias_conservan_su_crud(): void
    {
        $this->get(route('distribuidores.index'))->assertOk();
        $this->get(route('distribuidores.create'))->assertOk();
        $this->post(route('distribuidores.store'), [
            'nombre' => 'Distribuidor CRUD', 'contacto' => 'Ana', 'telefono' => '123456',
            'observaciones' => null, 'activo' => true,
        ])->assertRedirect(route('distribuidores.index'));
        $distribuidor = Distribuidor::where('nombre', 'Distribuidor CRUD')->firstOrFail();
        $this->get(route('distribuidores.edit', $distribuidor))->assertOk();
        $this->put(route('distribuidores.update', $distribuidor), [
            'nombre' => 'Distribuidor actualizado', 'contacto' => 'Ana', 'telefono' => '123456',
            'observaciones' => null, 'activo' => true,
        ])->assertRedirect(route('distribuidores.index'));

        $this->get(route('categorias.index'))->assertOk();
        $this->get(route('categorias.create'))->assertOk();
        $this->post(route('categorias.store'), [
            'nombre' => 'Categoría CRUD', 'descripcion' => 'Prueba', 'activo' => true,
        ])->assertRedirect(route('categorias.index'));
        $categoria = Categoria::where('nombre', 'Categoría CRUD')->firstOrFail();
        $this->get(route('categorias.edit', $categoria))->assertOk();
        $this->put(route('categorias.update', $categoria), [
            'nombre' => 'Categoría actualizada', 'descripcion' => 'Actualizada', 'activo' => true,
        ])->assertRedirect(route('categorias.index'));

        $this->get(route('productos.index'))->assertOk();
        $this->get(route('productos.create'))->assertOk();
        $this->post(route('productos.store'), [
            'nombre' => 'Producto CRUD', 'distribuidor_id' => $distribuidor->id,
            'categoria_id' => $categoria->id, 'unidad_medida' => 'unidades',
            'observaciones' => null, 'activo' => true,
        ])->assertRedirect(route('productos.index'));
        $producto = Producto::where('nombre', 'Producto CRUD')->firstOrFail();
        $this->get(route('productos.edit', $producto))->assertOk();
        $this->put(route('productos.update', $producto), [
            'nombre' => 'Producto actualizado', 'distribuidor_id' => $distribuidor->id,
            'categoria_id' => $categoria->id, 'unidad_medida' => 'unidades',
            'observaciones' => 'Actualizado', 'activo' => true,
        ])->assertRedirect(route('productos.index'));
        $this->delete(route('productos.destroy', $producto))->assertRedirect(route('productos.index'));
        $this->delete(route('distribuidores.destroy', $distribuidor))->assertRedirect(route('distribuidores.index'));
        $this->delete(route('categorias.destroy', $categoria))->assertRedirect(route('categorias.index'));

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
        $this->assertDatabaseMissing('distribuidores', ['id' => $distribuidor->id]);
        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
    }
}
