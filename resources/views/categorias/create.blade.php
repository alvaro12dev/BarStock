<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva categoría - BarStock</title>
</head>

<body>

    <h1>Nueva categoría</h1>

    <a href="{{ route('categorias.index') }}">Volver</a>

    @if ($errors->any())
    @foreach ($errors->all() as $error)
    <p>{{ $error }}</p>
    @endforeach
    @endif

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf

        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" required>

        <br><br>

        <label>Descripción</label>
        <textarea name="descripcion">{{ old('descripcion') }}</textarea>

        <br><br>

        <label>Estado</label>
        <select name="activo" required>
            <option value="1" selected>Activo</option>
            <option value="0">Inactivo</option>
        </select>

        <br><br>

        <button type="submit">Guardar categoría</button>
    </form>

</body>

</html>