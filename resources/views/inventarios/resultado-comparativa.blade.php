<x-app-layout>
<main class="contenido">
        <h1>Comparativa de inventarios</h1>
        <p class="subtitulo">Variaciones de existencias entre los dos recuentos seleccionados.</p>
        <div class="acciones">
            <a class="boton secundario" href="{{ route('informes.comparativa.excel', ['inventario_1' => $inventario1->id, 'inventario_2' => $inventario2->id]) }}">Exportar Excel</a>
            <a class="boton secundario" href="{{ route('informes.comparativa.pdf', ['inventario_1' => $inventario1->id, 'inventario_2' => $inventario2->id]) }}">Exportar PDF</a>
        </div>
        <section class="tarjeta">
            <div class="inventarios">
                @foreach ([[$inventario1, 'Primer inventario'], [$inventario2, 'Segundo inventario']] as [$inventario, $etiqueta])
                <article class="inventario">
                    <h2>{{ $etiqueta }}: {{ $inventario->nombre }}</h2>
                    <p>Inicio: {{ $inventario->fecha_inicio->format('d/m/Y') }}</p>
                    <p>Cierre: {{ $inventario->fecha_cierre?->format('d/m/Y') ?? '—' }}</p>
                </article>
                @endforeach
            </div>
            <p class="nota">La diferencia es la cantidad del segundo inventario menos la del primero. Estas variaciones reflejan cambios de existencias y no representan consumo real.</p>
            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Distribuidor</th>
                            <th>Categoría</th>
                            <th>Primer inventario: {{ $inventario1->nombre }}</th>
                            <th>Segundo inventario: {{ $inventario2->nombre }}</th>
                            <th>Diferencia absoluta</th>
                            <th>Variación porcentual</th>
                            <th>Resultado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($filas as $fila)
                        @php($producto = $fila['producto'])
                        <tr class="{{ $fila['estado'] }}">
                            <td>{{ $producto->nombre }} <small>({{ $producto->unidad_medida }})</small>
                                <span class="mt-1 block text-xs font-normal text-slate-500">Stock actual confirmado</span>
                                <x-stock-indicator :cantidad="$stocks->get($producto->id)?->cantidad" :stock-minimo="$producto->stock_minimo" :unidad="$producto->unidad_medida" :pendiente="!$stocks->has($producto->id)" />
                                @if ($fila['solo_inventario'])
                                <span class="solo">Solo aparece en {{ $fila['solo_inventario'] === 1 ? 'el primer' : 'el segundo' }} inventario</span>
                                @endif
                            </td>
                            <td>{{ $producto->distribuidor?->nombre ?? '—' }}</td>
                            <td>{{ $producto->categoria?->nombre ?? '—' }}</td>
                            <td>{{ $fila['cantidad1'] === null ? 'No registrado' : number_format($fila['cantidad1'], 3, ',', '.') }}</td>
                            <td>{{ $fila['cantidad2'] === null ? 'No registrado' : number_format($fila['cantidad2'], 3, ',', '.') }}</td>
                            <td>
                                @if ($fila['variacion'] === null) —
                                @elseif ($fila['variacion'] > 0) +{{ number_format($fila['variacion'], 3, ',', '.') }}
                                @else {{ number_format($fila['variacion'], 3, ',', '.') }}
                                @endif
                                @if ($fila['estado'] === 'incompatible')<span class="solo">Unidades distintas: no se compara</span>@endif
                                @if ($fila['estado'] === 'solo_uno')<span class="solo">Falta el registro en uno de los inventarios</span>@endif
                            </td>
                            <td>
                                @if ($fila['porcentaje'] !== null)
                                    {{ number_format($fila['porcentaje'], 2, ',', '.') }}%
                                @elseif ($fila['estado'] === 'solo_uno')
                                    No disponible (falta registro)
                                @elseif ($fila['estado'] === 'incompatible')
                                    No comparable
                                @else
                                    No disponible (base cero)
                                @endif
                            </td>
                            <td><span class="estado estado-{{ $fila['estado'] }}">
                                @switch($fila['estado'])
                                    @case('aumento') Aumento @break
                                    @case('disminucion') Disminución @break
                                    @case('incompatible') No comparable @break
                                    @case('solo_uno') Solo en un inventario @break
                                    @default Sin cambios
                                @endswitch
                            </span></td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="vacio">No hay productos registrados en estos inventarios.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="acciones">
                <a href="{{ route('inventarios.comparativa') }}" class="boton">Elegir otros inventarios</a>
                @if (auth()->user()->hasPermission('ver_historico'))<a href="{{ route('inventarios.index') }}" class="boton secundario">Volver a inventarios</a>@endif
                @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}" class="boton secundario">Volver al panel</a>@endif
            </div>
        </section>
    </main>
</x-app-layout>
