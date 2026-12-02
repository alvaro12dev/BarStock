<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'administrador';

    public const ROLE_EMPLOYEE = 'empleado';

    public const PERMISSIONS = [
        'ver_panel' => 'Ver panel',
        'gestionar_productos' => 'Gestionar productos',
        'gestionar_distribuidores' => 'Gestionar distribuidores',
        'gestionar_categorias' => 'Gestionar categorías',
        'gestionar_inventarios' => 'Gestionar inventarios',
        'ver_historico' => 'Ver histórico',
        'ver_comparativas' => 'Ver comparativas',
        'gestionar_plantillas' => 'Gestionar plantillas de inventario',
        'ver_alertas_existencias' => 'Consultar alertas de existencias',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'permissions' => 'array',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (!array_key_exists($permission, self::PERMISSIONS)) {
            return false;
        }

        $permissions = $this->permissions;

        // Usuarios anteriores a la pantalla de permisos conservan el acceso inicial completo.
        if ($permissions === null) {
            return true;
        }

        return ($permissions[$permission] ?? false) === true;
    }
}
