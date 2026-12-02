<x-app-layout>
<main class="contenido">

        <h1>Nuevo producto</h1>
        <p class="descripcion">Introduce los datos del nuevo producto.</p>

        @if ($distribuidores->isEmpty() || $categorias->isEmpty())
        <div class="aviso">
            Necesitas al menos un distribuidor y una categoría activos
            para registrar un producto.
        </div>
        @endif

        @if ($errors->any())
        <div class="error">
            Revisa los campos del formulario.
        </div>
        @endif

        <form action="{{ route('productos.store') }}" method="POST">

            @csrf

            <div class="grupo">
                <label for="nombre">Nombre del producto *</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    placeholder="Ej. Cerveza Mahou"
                    required>
                @error('nombre')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="distribuidor_id">Distribuidor *</label>
                <select id="distribuidor_id" name="distribuidor_id" required>
                    <option value="">Selecciona un distribuidor</option>
                    @foreach ($distribuidores as $distribuidor)
                    <option value="{{ $distribuidor->id }}"
                        {{ old('distribuidor_id') == $distribuidor->id ? 'selected' : '' }}>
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
                    <option value="">Selecciona una categoría</option>
                    @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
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
                    <option value="">Selecciona una unidad</option>
                    @foreach (['kg', 'g', 'L', 'ml', 'unidades'] as $unidad)
                    <option value="{{ $unidad }}"
                        {{ old('unidad_medida') == $unidad ? 'selected' : '' }}>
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
                <input type="number" id="stock_minimo" name="stock_minimo" min="0" step="0.001" value="{{ old('stock_minimo') }}">
                @error('stock_minimo')<p class="error">{{ $message }}</p>@enderror
            </div>

            <div class="grupo">
                <label for="observaciones">Observaciones</label>
                <textarea
                    id="observaciones"
                    name="observaciones">{{ old('observaciones') }}</textarea>
                @error('observaciones')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="activo">Estado</label>
                <select id="activo" name="activo" required>
                    <option value="1" {{ old('activo', '1') == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('activo') == '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="acciones">
                <button
                    type="submit"
                    class="boton guardar"
                    {{ $distribuidores->isEmpty() || $categorias->isEmpty() ? 'disabled' : '' }}>
                    Guardar producto
                </button>

                <a href="{{ route('productos.index') }}" class="boton volver">
                    Cancelar
                </a>
            </div>

        </form>

    </main>
</x-app-layout>
