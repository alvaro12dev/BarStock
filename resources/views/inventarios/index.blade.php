<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventarios | BarStock</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }

        .contenido {
            padding: 35px;
        }

        .cabecera {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .cabecera h1 {
            font-size: 28px;
            color: #1e293b;
        }

        .cabecera p {
            color: #64748b;
            margin-top: 8px;
        }

        .botones {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .boton {
            background-color: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .boton-volver {
            background-color: #e2e8f0;
            color: #334155;
        }

        .tabla-contenedor {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        .filtros { display: flex; align-items: end; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }
        .filtros label { display: grid; gap: 6px; color: #475569; font-size: 13px; font-weight: bold; }
        .filtros select, .filtros input { min-width: 130px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; background: white; color: #334155; }
        .fila-abierta { background: #f0fdf4; }
        .fila-cerrada { background: #f8fafc; }
        .accion { display: inline-block; background: #2563eb; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none; white-space: nowrap; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            color: #64748b;
            font-size: 13px;
            text-transform: uppercase;
        }

        .estado {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .abierto {
            background: #dcfce7;
            color: #166534;
        }

        .cerrado {
            background: #e2e8f0;
            color: #475569;
        }

        .vacio {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        @media (max-width: 700px) {
            .contenido {
                padding: 20px;
            }

            .cabecera {
                align-items: flex-start;
                gap: 20px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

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

        </div>

    </main>

</body>

</html>
