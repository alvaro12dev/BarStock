<x-app-layout>
<main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-center justify-between gap-4"><div><h1 class="text-2xl font-semibold">Plantillas de inventario</h1><p class="mt-1 text-sm text-slate-500">Selecciones reutilizables de productos.</p></div><a class="rounded-lg bg-blue-950 px-4 py-2 text-white" href="{{ route('plantillas.create') }}">Nueva plantilla</a></div>
    @if (session('success'))<p class="my-4 rounded-lg bg-emerald-50 p-3 text-emerald-800">{{ session('success') }}</p>@endif
    <div class="mt-6 overflow-x-auto rounded-xl border bg-white"><table class="min-w-full text-left text-sm"><thead class="bg-slate-50"><tr><th class="p-3">Nombre</th><th class="p-3">Productos</th><th class="p-3">Acciones</th></tr></thead><tbody>
    @forelse($plantillas as $plantilla)<tr class="border-t"><td class="p-3"><strong>{{ $plantilla->nombre }}</strong><div class="text-slate-500">{{ $plantilla->descripcion }}</div></td><td class="p-3">{{ $plantilla->productos_count }}</td><td class="p-3"><div class="flex gap-3"><a class="text-blue-900 underline" href="{{ route('plantillas.edit',$plantilla) }}">Editar y ver productos</a><form method="POST" action="{{ route('plantillas.duplicar',$plantilla) }}">@csrf<button class="text-blue-900 underline">Duplicar</button></form><form method="POST" action="{{ route('plantillas.destroy',$plantilla) }}">@csrf @method('DELETE')<button class="text-rose-700 underline">Eliminar</button></form></div></td></tr>@empty<tr><td colspan="3" class="p-6 text-center text-slate-500">Aún no hay plantillas.</td></tr>@endforelse
    </tbody></table></div>
</main>
</x-app-layout>
