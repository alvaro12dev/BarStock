<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        return view('usuarios.index', [
            'usuarios' => User::orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('usuarios.form', ['usuario' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_EMPLOYEE])],
            'permissions_present' => ['required', 'accepted'],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', Rule::in(array_keys(User::PERMISSIONS))],
        ]);

        $usuario = new User([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
        ]);
        $usuario->forceFill([
            'role' => $datos['role'],
            'permissions' => $this->permissionsFrom($request),
        ])->save();

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $usuario): View
    {
        return view('usuarios.form', compact('usuario'));
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario->id)],
            'password' => ['nullable', 'string', 'confirmed', 'min:8'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_EMPLOYEE])],
            'permissions_present' => ['required', 'accepted'],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', Rule::in(array_keys(User::PERMISSIONS))],
        ]);

        DB::transaction(function () use ($request, $usuario, $datos): void {
            $objetivo = User::whereKey($usuario->id)->lockForUpdate()->firstOrFail();
            $esPropioUsuario = $objetivo->id === $request->user()->id;

            if ($esPropioUsuario && $datos['role'] !== $objetivo->role) {
                throw ValidationException::withMessages([
                    'role' => 'No puedes cambiar tu propio rol.',
                ]);
            }

            if ($objetivo->isAdmin() && $datos['role'] !== User::ROLE_ADMIN) {
                $this->ensureAnotherAdministratorExists();
            }

            $objetivo->name = $datos['name'];
            $objetivo->email = $datos['email'];
            if (filled($datos['password'] ?? null)) {
                $objetivo->password = Hash::make($datos['password']);
            }
            $objetivo->forceFill([
                'role' => $datos['role'],
                'permissions' => $this->permissionsFrom($request),
            ])->save();
        });

        return redirect()->route('usuarios.edit', $usuario)->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        DB::transaction(function () use ($request, $usuario): void {
            $objetivo = User::whereKey($usuario->id)->lockForUpdate()->firstOrFail();

            if ($objetivo->id === $request->user()->id) {
                throw ValidationException::withMessages([
                    'usuario' => 'No puedes eliminar tu propia cuenta desde esta pantalla.',
                ]);
            }

            if ($objetivo->isAdmin()) {
                $this->ensureAnotherAdministratorExists();
            }

            $objetivo->delete();
        });

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }

    private function permissionsFrom(Request $request): array
    {
        $seleccionados = $request->input('permissions', []);
        $permisos = array_fill_keys(array_keys(User::PERMISSIONS), false);

        foreach ($seleccionados as $permission) {
            if (is_string($permission) && array_key_exists($permission, User::PERMISSIONS)) {
                $permisos[$permission] = true;
            }
        }

        return $permisos;
    }

    private function ensureAnotherAdministratorExists(): void
    {
        $administradores = User::where('role', User::ROLE_ADMIN)->lockForUpdate()->get(['id'])->count();

        if ($administradores <= 1) {
            throw ValidationException::withMessages([
                'usuario' => 'No puedes eliminar ni degradar al último administrador.',
            ]);
        }
    }
}
