<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir productos | BarStock</title>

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
            max-width: 950px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
        }

        h1 {
            color: #1e293b;
        }

        .subtitulo {
            color: #64748b;
            margin-bottom: 25px;
        }

        .producto {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .producto input {
            width: 18px;
            height: 18px;
        }

        .info {
            flex: 1;
        }

        .nombre {
            font-weight: bold;
        }

        .detalle {
            color: #64748b;
            font-size: 13px;
            margin-top: 5px;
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
        }

        .secundario {
            background: #e2e8f0;
            color: #334155;
        }

        .vacio {
            padding: 25px;
            text-align: center;
            color: #64748b;
        }
    </style>
</head>

<body>

    <div class="contenedor">

        <h1>Añadir productos</h1>

        <p class="subtitulo">
            Inventario: <strong>{{ $inventario->nombre }}</strong>
        </p>

        <form action="{{ route('inventarios.guardarProductos', $inventario->id) }}" method="POST">
            @csrf

            @forelse ($productos as $producto)

            <label class="producto">
                <input
                    type="checkbox"
                    name="productos[]"
                    value="{{ $producto->id }}"
                    {{ in_array($producto->id, $productosRegistrados) ? 'checked disabled' : '' }}>

                <div class="info">
                    <div class="nombre">{{ $producto->nombre }}</div>

                    <div class="detalle">
                        Distribuidor: {{ $producto->distribuidor->nombre }}
                        |
                        Categoría: {{ $producto->categoria->nombre }}
                        |
                        Unidad: {{ $producto->unidad_medida }}
                    </div>
                </div>

                @if (in_array($producto->id, $productosRegistrados))
                <span style="color:#16a34a; font-size:13px;">
                    Ya añadido
                </span>
                @endif
            </label>

            @empty
            <div class="vacio">
                No hay productos activos registrados.
                Primero debes crear productos en BarStock.
            </div>
            @endforelse

            <div class="acciones">
                <button type="submit" class="boton">
                    Añadir seleccionados
                </button>

                <a href="{{ route('inventarios.show', $inventario->id) }}"
                    class="boton secundario">
                    Cancelar
                </a>

                @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}"
                    class="boton secundario">
                    Volver al panel
                </a>@endif
            </div>

        </form>

    </div>

</body>

</html>
