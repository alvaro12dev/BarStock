<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold text-slate-900">Gestión de usuarios</h1>
                <p class="mt-1 text-sm text-slate-600">Crea cuentas y administra roles y permisos.</p>
            </div>
            <a href="{{ route('usuarios.create') }}" class="rounded-lg bg-[#172554] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">Crear usuario</a>
        </div>
    </x-slot>

    <main class="mx-auto max-w-7xl space-y-4 px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr><th class="px-5 py-3">Usuario</th><th class="px-5 py-3">Rol</th><th class="px-5 py-3">Permisos concedidos</th><th class="px-5 py-3 text-right">Acciones</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($usuarios as $usuario)
                            <tr>
                                <td class="px-5 py-4"><div class="font-medium text-slate-900">{{ $usuario->name }}</div><div class="text-slate-500">{{ $usuario->email }}</div></td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $usuario->isAdmin() ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">{{ ucfirst($usuario->role) }}</span></td>
                                <td class="px-5 py-4 text-slate-600">{{ $usuario->isAdmin() ? 'Todos' : collect(\App\Models\User::PERMISSIONS)->keys()->filter(fn ($permiso) => $usuario->hasPermission($permiso))->count() . ' de ' . count(\App\Models\User::PERMISSIONS) }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('usuarios.edit', $usuario) }}" class="font-semibold text-blue-900 hover:underline">Editar</a>
                                    @if ($usuario->id !== auth()->id())
                                        <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar esta cuenta?')">
                                            @csrf @method('DELETE')
                                            <button class="font-semibold text-red-700 hover:underline" type="submit">Eliminar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Todavía no hay usuarios.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $usuarios->links() }}</div>
        </div>
    </main>
</x-app-layout>
