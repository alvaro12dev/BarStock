<x-app-layout>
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
</x-app-layout>
