<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-blue-800">Resumen del negocio</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-950">Panel de control</h1>
            </div>
            <p class="text-sm text-slate-500">{{ now()->format('d/m/Y') }}</p>
        </div>
    </x-slot>

    <main class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        <section class="flex flex-col justify-between gap-5 rounded-2xl bg-gradient-to-br from-[#172554] to-blue-900 p-6 text-white shadow-sm sm:flex-row sm:items-center sm:p-8">
            <div class="max-w-2xl">
                <p class="text-sm font-medium text-blue-200">Hola, {{ auth()->user()->name }}</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">Tu inventario, de un vistazo.</h2>
                <p class="mt-2 text-sm leading-6 text-blue-100">Consulta la actividad reciente y continúa con las tareas de tu equipo.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                @if (auth()->user()->hasPermission('gestionar_inventarios'))
                    <a href="{{ route('inventarios.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-blue-950 shadow-sm hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-900">
                        <x-icon name="plus" class="h-4 w-4" /> Nuevo inventario
                    </a>
                @endif
                @if (auth()->user()->hasPermission('ver_historico'))
                    <a href="{{ route('inventarios.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-blue-300/60 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white">
                        Ver histórico <x-icon name="arrow" class="h-4 w-4" />
                    </a>
                @endif
            </div>
        </section>

        <section aria-labelledby="estadisticas-title">
            <div class="mb-4 flex items-end justify-between gap-3">
                <div>
                    <h2 id="estadisticas-title" class="text-lg font-semibold text-slate-900">Estado actual</h2>
                    <p class="mt-1 text-sm text-slate-500">Datos actualizados desde tu inventario.</p>
                </div>
                @if ($ultimoInventario)
                    <p class="hidden text-sm text-slate-500 sm:block">Último inventario: <span class="font-medium text-slate-700">{{ $ultimoInventario->fecha_inicio->format('d/m/Y') }}</span></p>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <x-stat-card label="Productos activos" :value="number_format($productosActivos, 0, ',', '.')" description="Productos disponibles para los recuentos." icon="box" tone="blue" />
                <x-stat-card label="Distribuidores activos" :value="number_format($distribuidoresActivos, 0, ',', '.')" description="Proveedores habilitados en BarStock." icon="truck" tone="emerald" />
                <x-stat-card label="Categorías" :value="number_format($totalCategorias, 0, ',', '.')" description="Categorías registradas para organizar productos." icon="tag" tone="violet" />
                <x-stat-card label="Inventarios realizados" :value="number_format($totalInventarios, 0, ',', '.')" description="Recuentos guardados en el histórico." icon="clipboard" tone="slate" />
                <x-stat-card label="Inventarios abiertos" :value="number_format($inventariosAbiertos, 0, ',', '.')" description="Recuentos que todavía admiten cambios." icon="clock" tone="amber" />
                <x-stat-card label="Último inventario" :value="$ultimoInventario?->fecha_inicio?->format('d/m/Y') ?? '—'" description="Fecha de inicio del recuento más reciente." icon="chart" tone="blue" />
                <x-stat-card label="Productos sin existencias" :value="number_format($sinExistencias, 0, ',', '.')" description="Sin unidades en el último inventario cerrado." icon="box" tone="amber" />
                <x-stat-card label="Por debajo del mínimo" :value="number_format($bajoMinimo, 0, ',', '.')" description="Existencias inferiores al stock mínimo." icon="tag" tone="violet" />
                <x-stat-card label="Pendientes de inventariar" :value="number_format($pendientesInventario, 0, ',', '.')" description="Sin registros en inventarios cerrados." icon="clock" tone="slate" />
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-[minmax(0,1.55fr)_minmax(18rem,0.8fr)]">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/50">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div>
                        <h2 class="font-semibold text-slate-900">Inventarios recientes</h2>
                        <p class="mt-1 text-sm text-slate-500">Actividad más reciente del equipo.</p>
                    </div>
                    @if (auth()->user()->hasPermission('ver_historico'))
                        <a href="{{ route('inventarios.index') }}" class="text-sm font-semibold text-blue-900 hover:text-blue-700">Ver todos</a>
                    @endif
                </div>

                @if ($inventariosRecientes->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr><th class="px-5 py-3 sm:px-6">Inventario</th><th class="px-5 py-3">Fecha</th><th class="px-5 py-3">Productos</th><th class="px-5 py-3">Estado</th><th class="px-5 py-3 text-right">Detalle</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($inventariosRecientes as $inventario)
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-900 sm:px-6">{{ $inventario->nombre }}</td>
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $inventario->fecha_inicio->format('d/m/Y') }}</td>
                                        <td class="px-5 py-4 text-slate-600">{{ $inventario->detalles_count }}</td>
                                        <td class="px-5 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $inventario->estado === 'abierto' ? 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-700 ring-1 ring-slate-200' }}">{{ ucfirst($inventario->estado) }}</span></td>
                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            @if (auth()->user()->hasPermission('gestionar_inventarios'))
                                                <a href="{{ route('inventarios.show', $inventario) }}" class="font-semibold text-blue-900 hover:underline">Abrir</a>
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500"><x-icon name="clipboard" class="h-6 w-6" /></span>
                        <h3 class="mt-4 text-sm font-semibold text-slate-900">Todavía no hay inventarios</h3>
                        <p class="mt-1 text-sm text-slate-500">Crea el primer recuento para empezar a registrar existencias.</p>
                        @if (auth()->user()->hasPermission('gestionar_inventarios'))
                            <a href="{{ route('inventarios.create') }}" class="mt-4 inline-flex items-center gap-2 font-semibold text-blue-900 hover:underline"><x-icon name="plus" class="h-4 w-4" /> Crear inventario</a>
                        @endif
                    </div>
                @endif
            </div>

            <aside class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/50 sm:p-6">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl {{ $inventariosAbiertos > 0 ? 'bg-amber-50 text-amber-800' : 'bg-emerald-50 text-emerald-800' }}"><x-icon :name="$inventariosAbiertos > 0 ? 'clock' : 'spark'" class="h-5 w-5" /></span>
                        <div><h2 class="font-semibold text-slate-900">Seguimiento</h2><p class="text-xs text-slate-500">Estado de los recuentos</p></div>
                    </div>
                    @if ($inventariosAbiertos > 0)
                        <p class="mt-4 text-sm leading-6 text-slate-600">Hay <strong class="text-slate-900">{{ $inventariosAbiertos }} {{ $inventariosAbiertos === 1 ? 'inventario abierto' : 'inventarios abiertos' }}</strong> pendiente{{ $inventariosAbiertos === 1 ? '' : 's' }} de cerrar.</p>
                        @if (auth()->user()->hasPermission('ver_historico'))
                            <a href="{{ route('inventarios.index', ['estado' => 'abierto']) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-blue-900 hover:underline">Revisar abiertos <x-icon name="arrow" class="h-4 w-4" /></a>
                        @elseif (auth()->user()->hasPermission('gestionar_inventarios'))
                            <a href="{{ route('inventarios.create') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-blue-900 hover:underline">Crear inventario <x-icon name="arrow" class="h-4 w-4" /></a>
                        @endif
                    @else
                        <p class="mt-4 text-sm leading-6 text-slate-600">No hay recuentos pendientes. El histórico está al día.</p>
                    @endif
                    @if ($ultimoInventario)
                        <div class="mt-5 border-t border-slate-100 pt-4 text-sm"><span class="text-slate-500">Último recuento</span><p class="mt-1 font-medium text-slate-800">{{ $ultimoInventario->nombre }} · {{ $ultimoInventario->fecha_inicio->format('d/m/Y') }}</p></div>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/50 sm:p-6">
                    <h2 class="font-semibold text-slate-900">Accesos rápidos</h2>
                    <div class="mt-3 divide-y divide-slate-100">
                        @if (auth()->user()->hasPermission('ver_alertas_existencias'))
                            <a href="{{ route('existencias.alertas') }}" class="flex items-center justify-between gap-3 py-3 text-sm text-slate-700 hover:text-blue-900"><span>Consultar alertas de existencias</span><x-icon name="arrow" class="h-4 w-4 text-slate-400" /></a>
                        @endif
                        @if (auth()->user()->hasPermission('gestionar_productos'))
                            <a href="{{ route('productos.create') }}" class="flex items-center justify-between gap-3 py-3 text-sm text-slate-700 hover:text-blue-900"><span class="flex items-center gap-3"><x-icon name="box" class="h-4 w-4 text-slate-400" /> Añadir producto</span><x-icon name="arrow" class="h-4 w-4 text-slate-400" /></a>
                        @endif
                        @if (auth()->user()->hasPermission('gestionar_distribuidores'))
                            <a href="{{ route('distribuidores.create') }}" class="flex items-center justify-between gap-3 py-3 text-sm text-slate-700 hover:text-blue-900"><span class="flex items-center gap-3"><x-icon name="truck" class="h-4 w-4 text-slate-400" /> Añadir distribuidor</span><x-icon name="arrow" class="h-4 w-4 text-slate-400" /></a>
                        @endif
                        @if (auth()->user()->hasPermission('gestionar_categorias'))
                            <a href="{{ route('categorias.create') }}" class="flex items-center justify-between gap-3 py-3 text-sm text-slate-700 hover:text-blue-900"><span class="flex items-center gap-3"><x-icon name="tag" class="h-4 w-4 text-slate-400" /> Añadir categoría</span><x-icon name="arrow" class="h-4 w-4 text-slate-400" /></a>
                        @endif
                        @if (auth()->user()->hasPermission('ver_comparativas'))
                            <a href="{{ route('inventarios.comparativa') }}" class="flex items-center justify-between gap-3 py-3 text-sm text-slate-700 hover:text-blue-900"><span class="flex items-center gap-3"><x-icon name="chart" class="h-4 w-4 text-slate-400" /> Comparar inventarios</span><x-icon name="arrow" class="h-4 w-4 text-slate-400" /></a>
                        @endif
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('usuarios.index') }}" class="flex items-center justify-between gap-3 py-3 text-sm text-slate-700 hover:text-blue-900"><span class="flex items-center gap-3"><x-icon name="users" class="h-4 w-4 text-slate-400" /> Gestionar usuarios</span><x-icon name="arrow" class="h-4 w-4 text-slate-400" /></a>
                        @endif
                        @if (!auth()->user()->hasPermission('gestionar_productos') && !auth()->user()->hasPermission('gestionar_distribuidores') && !auth()->user()->hasPermission('gestionar_categorias') && !auth()->user()->hasPermission('ver_comparativas') && !auth()->user()->isAdmin())
                            <p class="py-3 text-sm text-slate-500">No tienes accesos rápidos asignados.</p>
                        @endif
                    </div>
                </div>
            </aside>
        </section>
    </main>
</x-app-layout>
