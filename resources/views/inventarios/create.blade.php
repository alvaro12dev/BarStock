<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo inventario | BarStock</title>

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

        .formulario {
            max-width: 750px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
        }

        h1 {
            color: #1e293b;
            margin-top: 0;
        }

        p {
            color: #64748b;
        }

        label {
            display: block;
            margin: 20px 0 8px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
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

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <div class="formulario">

        <h1>Nuevo inventario</h1>
        <p>Registra un nuevo recuento mensual para tu bar.</p>

        <form action="{{ route('inventarios.store') }}" method="POST">
            @csrf

            <label for="nombre">Nombre del inventario</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                value="{{ old('nombre') }}"
                placeholder="Ej. Inventario diciembre 2026"
                required>
            @error('nombre')
            <div class="error">{{ $message }}</div>
            @enderror

            <label for="fecha_inicio">Fecha de inicio</label>
            <input
                type="date"
                id="fecha_inicio"
                name="fecha_inicio"
                value="{{ old('fecha_inicio', date('Y-m-d')) }}"
                required>
            @error('fecha_inicio')
            <div class="error">{{ $message }}</div>
            @enderror

            <label for="observaciones">Observaciones</label>
            <textarea
                id="observaciones"
                name="observaciones"
                rows="4"
                placeholder="Notas sobre este inventario...">{{ old('observaciones') }}</textarea>

            <div class="acciones">
                <button type="submit" class="boton">
                    Guardar inventario
                </button>

                @if (auth()->user()->hasPermission('ver_historico'))<a href="{{ route('inventarios.index') }}" class="boton secundario">
                    Cancelar
                </a>@endif

                @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}" class="boton secundario">
                    Volver al panel
                </a>@endif
            </div>

        </form>

    </div>

</body>

</html>
