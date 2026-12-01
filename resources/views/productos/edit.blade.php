<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto | BarStock</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .contenido {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        h1 {
            color: #1e293b;
            margin-bottom: 10px;
        }

        .descripcion {
            color: #64748b;
            margin-bottom: 30px;
        }

        .grupo {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .acciones {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .boton {
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .guardar {
            background: #2563eb;
            color: white;
        }

        .volver {
            background: #e2e8f0;
            color: #334155;
        }

        @media (max-width: 600px) {
            .contenido {
                margin: 15px;
                padding: 20px;
            }

            .acciones {
                flex-direction: column;
            }

            .boton {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <main class="contenido">

        <h1>Editar producto</h1>
        <p class="descripcion">Modifica los datos del producto seleccionado.</p>

        @if ($errors->any())
        <div class="error">
            Revisa los campos del formulario.
        </div>
        @endif

        <form action="{{ route('productos.update', $producto->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="grupo">
                <label for="nombre">Nombre del producto *</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre', $producto->nombre) }}"
                    required>
                @error('nombre')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="distribuidor_id">Distribuidor *</label>
                <select id="distribuidor_id" name="distribuidor_id" required>
                    @foreach ($distribuidores as $distribuidor)
                    <option value="{{ $distribuidor->id }}"
                        {{ old('distribuidor_id', $producto->distribuidor_id) == $distribuidor->id ? 'selected' : '' }}>
                        {{ $distribuidor->nombre }}
                    </option>
                    @endforeach
                </select>
                @error('distribuidor_id')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="categoria_id">Categoría *</label>
                <select id="categoria_id" name="categoria_id" required>
                    @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                    @endforeach
                </select>
                @error('categoria_id')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="unidad_medida">Unidad de medida *</label>
                <select id="unidad_medida" name="unidad_medida" required>
                    @foreach (['kg', 'g', 'L', 'ml', 'unidades'] as $unidad)
                    <option value="{{ $unidad }}"
                        {{ old('unidad_medida', $producto->unidad_medida) == $unidad ? 'selected' : '' }}>
                        {{ $unidad }}
                    </option>
                    @endforeach
                </select>
                @error('unidad_medida')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="observaciones">Observaciones</label>
                <textarea id="observaciones" name="observaciones">{{ old('observaciones', $producto->observaciones) }}</textarea>
                @error('observaciones')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="activo">Estado</label>
                <select id="activo" name="activo" required>
                    <option value="1" {{ old('activo', $producto->activo) == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('activo', $producto->activo) == '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="acciones">
                <button type="submit" class="boton guardar">
                    Guardar cambios
                </button>

                <a href="{{ route('productos.index') }}" class="boton volver">
                    Cancelar
                </a>

                @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}" class="boton volver">
                    Volver al panel
                </a>@endif
            </div>

        </form>

    </main>

</body>

</html>
