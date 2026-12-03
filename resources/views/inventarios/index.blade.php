<x-app-layout>
<main class="contenido">

        <div class="cabecera">
            <div>
                <h1>Inventarios</h1>
                <p>Histórico de inventarios, con los recuentos más recientes primero.</p>
            </div>

            <div class="botones">
                @if (auth()->user()->hasPermission('ver_comparativas'))<a href="{{ route('inventarios.comparativa') }}" class="boton">Comparativas</a>@endif
                @if (auth()->user()->hasPermission('gestionar_inventarios'))<a href="{{ route('inventarios.create') }}" class="boton">
                    + Nuevo inventario
                </a>@endif

                @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}" class="boton boton-volver">
                    Volver al panel
                </a>@endif
            </div>
        </div>

        @if (session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
        @endif

        @if ($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            {{ $errors->first() }}
        </div>
        @endif

        <div class="tabla-contenedor">

            <form method="GET" action="{{ route('inventarios.index') }}" class="filtros">
                <label for="estado">Estado
                    <select id="estado" name="estado">
                        <option value="">Todos</option>
                        <option value="abierto" @selected(old('estado', $filtros['estado'] ?? '') === 'abierto')>Abierto</option>
                        <option value="cerrado" @selected(old('estado', $filtros['estado'] ?? '') === 'cerrado')>Cerrado</option>
                    </select>
                </label>
                <label for="anio">Año
                    <input id="anio" type="number" name="anio" min="1000" max="9999" value="{{ old('anio', $filtros['anio'] ?? '') }}" placeholder="Todos">
                </label>
                <label for="mes">Mes
                    <select id="mes" name="mes">
                        <option value="">Todos</option>
                        @foreach (range(1, 12) as $mes)
                        <option value="{{ $mes }}" @selected((int) old('mes', $filtros['mes'] ?? 0) === $mes)>{{ $mes }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="boton">Filtrar</button>
                <a href="{{ route('inventarios.index') }}" class="boton boton-volver">Limpiar</a>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Fecha de inicio</th>
                        <th>Fecha de cierre</th>
                        <th>Estado</th>
                        <th>Productos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($inventarios as $inventario)
                    <tr class="{{ $inventario->estado === 'abierto' ? 'fila-abierta' : 'fila-cerrada' }}">
                        <td>{{ $inventario->nombre }}</td>

                        <td>
                            {{ $inventario->fecha_inicio->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $inventario->fecha_cierre ? $inventario->fecha_cierre->format('d/m/Y') : '—' }}
                        </td>

                        <td>
                            @if ($inventario->estado === 'abierto')
                            <span class="estado abierto">Abierto</span>
                            @else
                            <span class="estado cerrado">Cerrado</span>
                            @endif
                        </td>
                        <td>{{ $inventario->detalles_count }}</td>
                        <td>@if (auth()->user()->hasPermission('gestionar_inventarios'))<a href="{{ route('inventarios.show', $inventario->id) }}" class="accion">Ver detalle</a>@else<span>Sin permiso de gestión</span>@endif</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="vacio">
                            Todavía no hay inventarios registrados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <x-pagination-summary :paginator="$inventarios" />

        </div>

    </main>
</x-app-layout>
