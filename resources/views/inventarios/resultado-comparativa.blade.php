<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comparativa de inventarios | BarStock</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; color: #333; }
        .contenido { padding: 35px; }
        h1 { font-size: 28px; color: #1e293b; margin-bottom: 8px; }
        .subtitulo { color: #64748b; margin-bottom: 20px; }
        .tarjeta { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
        .inventarios { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-bottom: 18px; }
        .inventario { padding: 16px; border-radius: 8px; background: #f8fafc; border: 1px solid #e2e8f0; }
        .inventario h2 { color: #1e293b; font-size: 18px; margin-bottom: 8px; }
        .inventario p { color: #475569; margin-top: 5px; }
        .nota { margin: 14px 0; padding: 12px; border-radius: 6px; background: #eff6ff; color: #1e40af; }
        .tabla-contenedor { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 1000px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { color: #64748b; font-size: 12px; text-transform: uppercase; }
        .aumento { background: #f0fdf4; }
        .disminucion { background: #fef2f2; }
        .sin_cambios { background: #f8fafc; }
        .incompatible { background: #fff7ed; }
        .solo_uno { background: #fffbeb; }
        .estado { display: inline-block; padding: 4px 8px; border-radius: 14px; font-size: 12px; font-weight: bold; }
        .estado-aumento { color: #166534; background: #dcfce7; }
        .estado-disminucion { color: #991b1b; background: #fee2e2; }
        .estado-sin_cambios { color: #475569; background: #e2e8f0; }
        .estado-incompatible { color: #9a3412; background: #ffedd5; }
        .estado-solo_uno { color: #92400e; background: #fef3c7; }
        .solo { display: block; margin-top: 5px; color: #92400e; font-size: 12px; }
        .vacio { padding: 24px; text-align: center; color: #64748b; }
        .acciones { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px; }
        .boton { display: inline-block; background: #2563eb; color: white; padding: 12px 18px; border-radius: 6px; text-decoration: none; font-weight: bold; }
        .secundario { background: #e2e8f0; color: #334155; }
        @media (max-width: 650px) { .contenido { padding: 20px; } .inventarios { grid-template-columns: 1fr; } }
    </style>
</head>

<body>
    <main class="contenido">
        <h1>Comparativa de inventarios</h1>
        <p class="subtitulo">Variaciones de existencias entre los dos recuentos seleccionados.</p>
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
</body>

</html>
