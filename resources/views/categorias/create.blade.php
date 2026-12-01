<x-app-layout>
<main class="contenido">

        <h1>Nueva categoría</h1>
        <p class="descripcion">Introduce los datos de la nueva categoría.</p>

        @if ($errors->any())
        <div class="error">
            Revisa los campos del formulario.
        </div>
        @endif

        <form action="{{ route('categorias.store') }}" method="POST">

            @csrf

            <div class="grupo">
                <label for="nombre">Nombre *</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    required>

                @error('nombre')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="descripcion">Descripción</label>
                <textarea
                    id="descripcion"
                    name="descripcion">{{ old('descripcion') }}</textarea>

                @error('descripcion')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grupo">
                <label for="activo">Estado</label>
                <select id="activo" name="activo">
                    <option value="1" {{ old('activo', '1') == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('activo') == '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="acciones">
                <button type="submit" class="boton guardar">
                    Guardar categoría
                </button>

                <a href="{{ route('categorias.index') }}" class="boton volver">
                    Cancelar
                </a>

                @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}" class="boton volver">
                    Volver al panel
                </a>@endif
            </div>

        </form>

    </main>
</x-app-layout>
