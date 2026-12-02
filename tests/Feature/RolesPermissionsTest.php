<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolesPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrador_tiene_todos_los_permisos_y_acceso_a_usuarios(): void
    {
        $admin = $this->crearUsuario(User::ROLE_ADMIN, null);

        foreach (array_keys(User::PERMISSIONS) as $permiso) {
            $this->assertTrue($admin->hasPermission($permiso));
        }

        $this->actingAs($admin);
        $this->get(route('panel'))->assertOk();
        $this->get(route('productos.index'))->assertOk();
        $this->get(route('distribuidores.index'))->assertOk();
        $this->get(route('categorias.index'))->assertOk();
        $this->get(route('inventarios.index'))->assertOk();
        $this->get(route('inventarios.comparativa'))->assertOk();
        $this->get(route('usuarios.index'))->assertOk()->assertSee('Gestión de usuarios');
        $this->get(route('usuarios.create'))->assertOk()->assertSee('Permisos del empleado');
    }

    public function test_empleado_con_permisos_explicitos_usa_barstock_pero_no_administra_usuarios(): void
    {
        $empleado = $this->crearUsuario(User::ROLE_EMPLOYEE, array_fill_keys(array_keys(User::PERMISSIONS), true));

        $this->actingAs($empleado)
            ->get(route('productos.index'))
            ->assertOk();

        $this->get(route('inventarios.comparativa'))->assertOk();
        $this->get(route('usuarios.index'))->assertForbidden();
    }

    public function test_empleado_con_permisos_null_no_tiene_permisos_ni_acceso_a_rutas_protegidas(): void
    {
        $empleado = $this->crearUsuario(User::ROLE_EMPLOYEE, null);

        foreach (array_keys(User::PERMISSIONS) as $permiso) {
            $this->assertFalse($empleado->hasPermission($permiso));
        }

        $this->actingAs($empleado)
            ->get(route('panel'))
            ->assertForbidden();

        $this->get(route('productos.index'))->assertForbidden();
        $this->get(route('inventarios.index'))->assertForbidden();
    }

    public function test_permisos_retirados_bloquean_el_acceso_directo_a_las_rutas(): void
    {
        $permisos = array_fill_keys(array_keys(User::PERMISSIONS), true);
        $permisos['gestionar_productos'] = false;
        $permisos['ver_comparativas'] = false;
        $empleado = $this->crearUsuario(User::ROLE_EMPLOYEE, $permisos);

        $this->actingAs($empleado)
            ->get(route('productos.index'))
            ->assertForbidden();

        $this->get(route('inventarios.comparativa'))->assertForbidden();
        $this->post(route('inventarios.comparar'), [])->assertForbidden();
    }

    public function test_empleado_no_puede_obtener_permisos_de_administracion_manipulando_el_json(): void
    {
        $empleado = $this->crearUsuario(User::ROLE_EMPLOYEE, [
            'gestionar_usuarios' => true,
            'administrador' => true,
        ]);

        $this->assertFalse($empleado->hasPermission('gestionar_usuarios'));
        $this->assertFalse($empleado->hasPermission('administrador'));

        $this->actingAs($empleado)->get(route('usuarios.index'))->assertForbidden();
    }

    public function test_empleado_no_puede_modificar_su_rol_ni_permisos(): void
    {
        $empleado = $this->crearUsuario(User::ROLE_EMPLOYEE, null);

        $this->actingAs($empleado)
            ->put(route('usuarios.update', $empleado), [
                'name' => 'Empleado',
                'email' => $empleado->email,
                'role' => User::ROLE_ADMIN,
                'permissions_present' => 1,
                'permissions' => [],
            ])
            ->assertForbidden();

        $this->assertSame(User::ROLE_EMPLOYEE, $empleado->fresh()->role);
        $this->assertNull($empleado->fresh()->permissions);
    }

    public function test_administrador_puede_conceder_permisos_individuales_a_un_empleado(): void
    {
        $admin = $this->crearUsuario(User::ROLE_ADMIN, []);
        $this->actingAs($admin);

        $this->post(route('usuarios.store'), [
            'name' => 'Empleado limitado',
            'email' => 'empleado-limitado@example.test',
            'password' => 'clave-segura-123',
            'password_confirmation' => 'clave-segura-123',
            'role' => User::ROLE_EMPLOYEE,
            'permissions_present' => 1,
            'permissions' => ['gestionar_categorias'],
        ])->assertRedirect(route('usuarios.index'));

        $empleado = User::where('email', 'empleado-limitado@example.test')->firstOrFail();
        $this->assertTrue($empleado->hasPermission('gestionar_categorias'));
        $this->assertFalse($empleado->hasPermission('gestionar_productos'));
        $this->assertSame(array_keys(User::PERMISSIONS), array_keys($empleado->permissions));

        $this->actingAs($admin)
            ->get(route('usuarios.edit', $empleado))
            ->assertOk()
            ->assertSee('Permisos del empleado');

        $this->actingAs($empleado);
        $this->get(route('categorias.index'))->assertOk();
        $this->get(route('productos.index'))->assertForbidden();
    }

    public function test_actualizar_empleado_guarda_mapa_explicito_aunque_no_se_envien_permisos(): void
    {
        $admin = $this->crearUsuario(User::ROLE_ADMIN, null);
        $empleado = $this->crearUsuario(User::ROLE_EMPLOYEE, null);

        $this->actingAs($admin)
            ->put(route('usuarios.update', $empleado), [
                'name' => $empleado->name,
                'email' => $empleado->email,
                'role' => User::ROLE_EMPLOYEE,
                'permissions_present' => 1,
            ])
            ->assertRedirect(route('usuarios.edit', $empleado));

        $empleadoActualizado = $empleado->fresh();
        $this->assertIsArray($empleadoActualizado->permissions);
        $this->assertSame(array_fill_keys(array_keys(User::PERMISSIONS), false), $empleadoActualizado->permissions);
        $this->assertFalse($empleadoActualizado->hasPermission('gestionar_productos'));
    }

    public function test_administrador_puede_cambiar_el_rol_y_eliminar_otro_usuario(): void
    {
        $admin = $this->crearUsuario(User::ROLE_ADMIN, []);
        $empleado = $this->crearUsuario(User::ROLE_EMPLOYEE, []);

        $this->actingAs($admin)
            ->put(route('usuarios.update', $empleado), [
                'name' => $empleado->name,
                'email' => $empleado->email,
                'role' => User::ROLE_ADMIN,
                'permissions_present' => 1,
                'permissions' => [],
            ])
            ->assertRedirect(route('usuarios.edit', $empleado));

        $this->assertSame(User::ROLE_ADMIN, $empleado->fresh()->role);
        $this->assertTrue($empleado->fresh()->hasPermission('gestionar_productos'));

        $this->delete(route('usuarios.destroy', $empleado))
            ->assertRedirect(route('usuarios.index'));
        $this->assertDatabaseMissing('users', ['id' => $empleado->id]);
    }

    public function test_ultimo_administrador_no_puede_degradarse_ni_eliminarse(): void
    {
        $admin = $this->crearUsuario(User::ROLE_ADMIN, []);
        $this->actingAs($admin);

        $datos = [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => User::ROLE_EMPLOYEE,
            'permissions_present' => 1,
            'permissions' => [],
        ];

        $this->put(route('usuarios.update', $admin), $datos)
            ->assertSessionHasErrors('role');
        $this->assertSame(User::ROLE_ADMIN, $admin->fresh()->role);

        $this->delete(route('usuarios.destroy', $admin))
            ->assertSessionHasErrors('usuario');
        $this->assertNotNull($admin->fresh());
    }

    public function test_no_se_aceptan_claves_de_permiso_que_no_estan_en_la_lista(): void
    {
        $admin = $this->crearUsuario(User::ROLE_ADMIN, []);

        $this->actingAs($admin)
            ->from(route('usuarios.create'))
            ->post(route('usuarios.store'), [
                'name' => 'Usuario inválido',
                'email' => 'invalido@example.test',
                'password' => 'clave-segura-123',
                'password_confirmation' => 'clave-segura-123',
                'role' => User::ROLE_EMPLOYEE,
                'permissions_present' => 1,
                'permissions' => ['gestionar_usuarios'],
            ])
            ->assertRedirect(route('usuarios.create'))
            ->assertSessionHasErrors('permissions.0');

        $this->assertDatabaseMissing('users', ['email' => 'invalido@example.test']);
    }

    private function crearUsuario(string $role, ?array $permissions): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role, 'permissions' => $permissions])->save();

        return $user->fresh();
    }
}
