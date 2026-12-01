<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | BarStock</title>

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

        .boton {
            background-color: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .tabla-contenedor {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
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

        .estado {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .activo {
            background: #dcfce7;
            color: #166534;
        }

        .inactivo {
            background: #fee2e2;
            color: #991b1b;
        }

        .vacio {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .acciones {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .boton-editar,
        .boton-eliminar {
            display: inline-block;
            padding: 7px 12px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .boton-editar {
            background-color: #dbeafe;
            color: #1d4ed8;
        }

        .boton-eliminar {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .boton-editar:hover {
            background-color: #bfdbfe;
        }

        .boton-eliminar:hover {
            background-color: #fecaca;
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
                <h1>Productos</h1>
                <p>Gestiona los productos de tu inventario.</p>
            </div>

            <a href="{{ route('productos.create') }}" class="boton">
                + Nuevo producto
            </a>
            @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}" class="boton">
                Volver al panel
            </a>@endif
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

        <div class="tabla-contenedor">

            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Distribuidor</th>
                        <th>Unidad</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($productos as $producto)
                    <tr>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->categoria->nombre }}</td>
                        <td>{{ $producto->distribuidor->nombre }}</td>
                        <td>{{ $producto->unidad_medida }}</td>
                        <td>
                            @if ($producto->activo)
                            <span class="estado activo">Activo</span>
                            @else
                            <span class="estado inactivo">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <div class="acciones">

                                <a href="{{ route('productos.edit', $producto->id) }}"
                                    class="boton-editar">
                                    Editar
                                </a>

                                <form action="{{ route('productos.destroy', $producto->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="boton-eliminar"
                                        onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                        Eliminar
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="vacio">
                            Todavía no hay productos registrados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </main>

</body>

</html>
