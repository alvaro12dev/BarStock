<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $inventario->nombre }} | BarStock</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 30px 15px;
        }

        .contenedor {
            max-width: 1100px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
        }

        .cabecera {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            flex-wrap: wrap;
        }

        h1,
        h2 {
            color: #1e293b;
        }

        h1 {
            margin-top: 0;
        }

        .subtitulo {
            color: #64748b;
            margin-bottom: 20px;
        }

        .estado {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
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

        .informacion {
            margin-top: 20px;
            line-height: 1.8;
        }

        .separador {
            border: 0;
            border-top: 1px solid #e5e7eb;
            margin: 30px 0;
        }

        .tabla-contenedor {
            overflow-x: auto;
            margin-top: 20px;
        }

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

        input[type="number"] {
            width: 120px;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 15px;
        }

        .vacio {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        .acciones {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .boton {
            display: inline-block;
            padding: 12px 18px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .secundario {
            background: #e2e8f0;
            color: #334155;
        }

        .mensaje {
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .exito {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 650px) {
            .contenedor {
                padding: 20px;
            }

            th,
            td {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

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
                            <th>Distribuidor</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($inventario->detalles as $detalle)

                        <tr>

                            <td>
                                <strong>{{ $detalle->producto->nombre }}</strong>
                            </td>

                            <td>
                                {{ $detalle->producto->distribuidor->nombre }}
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

                                @else

                                {{ $detalle->cantidad }}
                                {{ $detalle->producto->unidad_medida }}

                                @endif

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="3" class="vacio">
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

</body>

</html>
