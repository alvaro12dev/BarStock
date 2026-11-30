<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar distribuidor | BarStock</title>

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
    </style>
</head>

<body>

    <main class="contenido">

        <h1>Editar distribuidor</h1>
        <p class="descripcion">Modifica los datos del distribuidor seleccionado.</p>

        @if ($errors->any())
        <div class="error">
            Revisa los campos del formulario.
        </div>
        @endif

        <form action="{{ route('distribuidores.update', $distribuidor->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="grupo">
                <label for="nombre">Nombre *</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre', $distribuidor->nombre) }}"
                    required>
                @error('nombre')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="contacto">Persona de contacto</label>
                <input
                    type="text"
                    id="contacto"
                    name="contacto"
                    value="{{ old('contacto', $distribuidor->contacto) }}">
                @error('contacto')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="telefono">Teléfono</label>
                <input
                    type="text"
                    id="telefono"
                    name="telefono"
                    value="{{ old('telefono', $distribuidor->telefono) }}">
                @error('telefono')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="observaciones">Observaciones</label>
                <textarea
                    id="observaciones"
                    name="observaciones">{{ old('observaciones', $distribuidor->observaciones) }}</textarea>
                @error('observaciones')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="activo">Estado</label>
                <select id="activo" name="activo">
                    <option value="1" {{ old('activo', $distribuidor->activo) == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('activo', $distribuidor->activo) == '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="acciones">
                <button type="submit" class="boton guardar">
                    Actualizar distribuidor
                </button>

                <a href="{{ route('distribuidores.index') }}" class="boton volver">
                    Cancelar
                </a>
            </div>

        </form>

    </main>

</body>

</html>