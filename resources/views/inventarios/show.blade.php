<x-app-layout>
<div class="contenedor">

        {{-- Mensajes de confirmación y error --}}

        @if (session('success'))
        <div class="mensaje exito">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="mensaje error">
            {{ session('error') }}
        </div>
        @endif

        {{-- Cabecera del inventario --}}

        <div class="cabecera">

            <div>
                <h1>{{ $inventario->nombre }}</h1>

                <p class="subtitulo">
                    Gestión del recuento mensual del bar.
                </p>
            </div>

            <div>
                @if ($inventario->estado === 'abierto')
                <span class="estado abierto">Abierto</span>
                @else
                <span class="estado cerrado">Cerrado</span>
                @endif
            </div>

        </div>

        {{-- Información general --}}

        <div class="informacion">

            <p>
                <strong>Fecha de inicio:</strong>
                {{ $inventario->fecha_inicio->format('d/m/Y') }}
            </p>

            <p>
                <strong>Fecha de cierre:</strong>
                {{ $inventario->fecha_cierre ? $inventario->fecha_cierre->format('d/m/Y') : 'Pendiente' }}
            </p>

            <p>
                <strong>Observaciones:</strong>
                {{ $inventario->observaciones ?: 'Sin observaciones' }}
            </p>

        </div>

        <hr class="separador">

        {{-- Productos del inventario --}}

        <div class="cabecera">

            <div>
                <h2>Productos del inventario</h2>

                <p class="subtitulo">
                    Productos registrados: {{ $inventario->detalles->count() }}
                </p>
            </div>

            @if ($inventario->estado === 'abierto')
            <a href="{{ route('inventarios.productos', $inventario->id) }}"
                class="boton">
                + Añadir productos
            </a>
            @endif
            <div class="mt-3 flex flex-wrap gap-2">
                <a class="boton secundario" href="{{ route('informes.inventario.excel', $inventario) }}">Exportar Excel</a>
                <a class="boton secundario" href="{{ route('informes.inventario.pdf', $inventario) }}">Exportar PDF</a>
            </div>

        </div>

        {{-- Formulario para guardar cantidades --}}

        @if ($inventario->estado === 'abierto')
        <form action="{{ route('inventarios.actualizarCantidades', $inventario->id) }}" method="POST">
            @csrf
            @method('PUT')
        @endif

            <div class="tabla-contenedor">

                <table>

                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Stock confirmado</th>
                            <th>Distribuidor</th>
                            <th>Cantidad / observaciones</th>
                            @if ($inventario->estado === 'abierto')<th>Acción</th>@endif
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($grupos as $distribuidorNombre => $detalles)
                        <tr><th colspan="{{ $inventario->estado === 'abierto' ? 5 : 4 }}" class="bg-slate-100 px-4 py-2 text-left font-semibold">{{ $distribuidorNombre }}</th></tr>
                        @foreach ($detalles as $detalle)

                        <tr>

                            <td>
                                <strong>{{ $detalle->producto->nombre }}</strong>
                            </td>
                            <td><x-stock-indicator :cantidad="$stocks->get($detalle->producto_id)?->cantidad" :stock-minimo="$detalle->producto->stock_minimo" :unidad="$detalle->producto->unidad_medida" :pendiente="!$stocks->has($detalle->producto_id)" /></td>
                            <td>
                                {{ $detalle->producto->distribuidor?->nombre ?? 'Sin distribuidor' }}
                            </td>
                            <td>

                                @if ($inventario->estado === 'abierto')

                                <input
                                    type="number"
                                    name="cantidades[{{ $detalle->id }}]"
                                    value="{{ old('cantidades.' . $detalle->id, $detalle->cantidad) }}"
                                    min="0"
                                    max="9999999.999"
                                    step="0.001"
                                    required>

                                {{ $detalle->producto->unidad_medida }}
                                <textarea class="mt-2 block w-full rounded border-slate-300 text-sm" name="observaciones[{{ $detalle->id }}]" placeholder="Observaciones">{{ old('observaciones.' . $detalle->id, $detalle->observaciones) }}</textarea>

                                @else

                                {{ $detalle->cantidad }}
                                {{ $detalle->producto->unidad_medida }}
                                @if($detalle->observaciones)<p class="mt-1 text-sm text-slate-500">{{ $detalle->observaciones }}</p>@endif

                                @endif

                            </td>
                            @if ($inventario->estado === 'abierto')<td><button type="submit" form="quitar-detalle-{{ $detalle->id }}" class="text-sm font-medium text-rose-700 underline">Quitar</button></td>@endif

                        </tr>

                        @endforeach
                        @empty

                        <tr>
                            <td colspan="{{ $inventario->estado === 'abierto' ? 5 : 4 }}" class="vacio">
                                Todavía no hay productos en este inventario.
                                Pulsa «Añadir productos» para comenzar.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        @if ($inventario->estado === 'abierto')
            @if ($inventario->detalles->isNotEmpty())
            <div class="acciones">
                <button type="submit" class="boton">Guardar cantidades</button>
            </div>
            @endif
        </form>
        @endif

        @if ($inventario->estado === 'abierto')
            @foreach ($inventario->detalles as $detalle)
                <form id="quitar-detalle-{{ $detalle->id }}" action="{{ route('inventarios.quitarProducto', [$inventario, $detalle]) }}" method="POST" onsubmit="return confirm('¿Quitar este producto del inventario abierto?');" class="hidden">@csrf @method('DELETE')</form>
            @endforeach
        @endif

            {{-- Botones de acción --}}

            <div class="acciones">

                @if ($inventario->estado === 'abierto')
                <form action="{{ route('inventarios.cerrar', $inventario->id) }}"
                    method="POST"
                    onsubmit="return confirm('¿Estás seguro de cerrar este inventario? Ya no podrás modificar sus cantidades.');">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="boton"
                        style="background:#16a34a;">
                        Cerrar inventario
                    </button>
                </form>
                @endif

                @if (auth()->user()->hasPermission('ver_historico'))<a href="{{ route('inventarios.index') }}"
                    class="boton secundario">
                    Volver a inventarios
                </a>@endif

                @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}"
                    class="boton secundario">
                    Volver al panel
                </a>@endif

            </div>

    </div>
</x-app-layout>
