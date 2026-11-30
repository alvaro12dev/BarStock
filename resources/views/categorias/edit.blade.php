<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar categoría - BarStock</title>
</head>

<body>

    <h1>Editar categoría</h1>

    <a href="{{ route('categorias.index') }}">Volver</a>

    @if ($errors->any())
    @foreach ($errors->all() as $error)
    <p>{{ $error }}</p>
    @endforeach
    @endif

    <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre</label>
        <input type="text" name="nombre"
            value="{{ old('nombre', $categoria->nombre) }}" required>

        <br><br>

        <label>Descripción</label>
        <textarea name="descripcion">{{ old('descripcion', $categoria->descripcion) }}</textarea>

        <br><br>

        <label>Estado</label>
        <select name="activo" required>
            <option value="1" {{ old('activo', $categoria->activo) == '1' ? 'selected' : '' }}>Activo</option>
            <option value="0" {{ old('activo', $categoria->activo) == '0' ? 'selected' : '' }}>Inactivo</option>
        </select>

        <br><br>

        <button type="submit">Guardar cambios</button>
    </form>

</body>

</html>