<x-app-layout>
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
                <label for="stock_minimo">Stock mínimo (opcional)</label>
                <input type="number" id="stock_minimo" name="stock_minimo" min="0" step="0.001" value="{{ old('stock_minimo', $producto->stock_minimo) }}">
                @error('stock_minimo')<p class="error">{{ $message }}</p>@enderror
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
</x-app-layout>
