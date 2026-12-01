<x-app-layout>
<main class="contenido">

        <h1>Editar categoría</h1>
        <p class="descripcion">Modifica los datos de esta categoría.</p>

        @if ($errors->any())
        <div class="error">
            Revisa los campos del formulario.
        </div>
        @endif

        <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="grupo">
                <label for="nombre">Nombre *</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre', $categoria->nombre) }}"
                    required>

                @error('nombre')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="descripcion">Descripción</label>
                <textarea
                    id="descripcion"
                    name="descripcion">{{ old('descripcion', $categoria->descripcion) }}</textarea>

                @error('descripcion')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="activo">Estado</label>
                <select id="activo" name="activo">
                    <option value="1" {{ old('activo', $categoria->activo) == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('activo', $categoria->activo) == '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="acciones">
                <button type="submit" class="boton guardar">
                    Actualizar categoría
                </button>

                <a href="{{ route('categorias.index') }}" class="boton volver">
                    Cancelar
                </a>
            </div>

        </form>

    </main>
</x-app-layout>
