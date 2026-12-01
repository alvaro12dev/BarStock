<x-app-layout>
    @php
        $editando = $usuario !== null;
        $accion = $editando ? route('usuarios.update', $usuario) : route('usuarios.store');
        $permisosAntiguos = session()->hasOldInput('permissions_present');
        $seleccionPrevia = old('permissions', []);
        $seleccionPrevia = is_array($seleccionPrevia) ? $seleccionPrevia : [];
    @endphp

    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">{{ $editando ? 'Editar usuario' : 'Crear usuario' }}</h1>
            <p class="mt-1 text-sm text-slate-600">Gestiona los datos de acceso y los permisos de BarStock.</p>
        </div>
    </x-slot>

    <main class="mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 lg:px-8">
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @if (session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ $accion }}" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($editando) @method('PUT') @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Nombre</label>
                    <input id="name" name="name" value="{{ old('name', $usuario?->name) }}" required maxlength="255" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-800 focus:ring-blue-800">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Correo electrónico</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $usuario?->email) }}" required maxlength="255" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-800 focus:ring-blue-800">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">{{ $editando ? 'Nueva contraseña (opcional)' : 'Contraseña inicial' }}</label>
                    <input id="password" name="password" type="password" {{ $editando ? '' : 'required' }} autocomplete="new-password" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-800 focus:ring-blue-800">
                    @if ($editando)<p class="mt-1 text-xs text-slate-500">Déjala vacía para conservar la contraseña actual.</p>@endif
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirmar contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" {{ $editando ? '' : 'required' }} autocomplete="new-password" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-800 focus:ring-blue-800">
                </div>
                <div class="sm:col-span-2">
                    <label for="role" class="block text-sm font-medium text-slate-700">Rol</label>
                    <select id="role" name="role" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-800 focus:ring-blue-800">
                        <option value="empleado" @selected(old('role', $usuario?->role ?? 'empleado') === 'empleado')>Empleado</option>
                        <option value="administrador" @selected(old('role', $usuario?->role) === 'administrador')>Administrador</option>
                    </select>
                    @if ($usuario?->id === auth()->id())<p class="mt-1 text-xs text-amber-700">No puedes cambiar tu propio rol.</p>@endif
                </div>
            </div>

            <fieldset class="rounded-lg border border-slate-200 p-4">
                <legend class="px-1 text-sm font-semibold text-slate-800">Permisos del empleado</legend>
                <p class="mb-3 text-xs text-slate-500">Los administradores tienen todos los permisos automáticamente.</p>
                <input type="hidden" name="permissions_present" value="1">
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach (\App\Models\User::PERMISSIONS as $clave => $etiqueta)
                        @php
                            $marcado = $permisosAntiguos
                                ? in_array($clave, $seleccionPrevia, true)
                                : (!$usuario || $usuario->hasPermission($clave));
                        @endphp
                        <label class="flex items-center gap-3 rounded-md bg-slate-50 px-3 py-2 text-sm text-slate-700">
                            <input type="checkbox" name="permissions[]" value="{{ $clave }}" @checked($marcado) class="rounded border-slate-300 text-blue-900 focus:ring-blue-800">
                            {{ $etiqueta }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route('usuarios.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancelar</a>
                <button type="submit" class="rounded-lg bg-[#172554] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">Guardar usuario</button>
            </div>
        </form>
    </main>
</x-app-layout>
