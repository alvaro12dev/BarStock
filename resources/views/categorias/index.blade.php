<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Categorías - BarStock</title>
</head>

<body>

    <h1>Gestión de categorías</h1>

    <a href="{{ route('categorias.create') }}">Nueva categoría</a>
    <a href="{{ route('panel') }}">Volver al panel</a>

    @if (session('success'))
    <p>{{ session('success') }}</p>
    @endif

    @if (session('error'))
    <p>{{ session('error') }}</p>
    @endif

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($categorias as $categoria)
            <tr>
                <td>{{ $categoria->nombre }}</td>
                <td>{{ $categoria->descripcion ?? '-' }}</td>
                <td>{{ $categoria->activo ? 'Activo' : 'Inactivo' }}</td>
                <td>
                    <a href="{{ route('categorias.edit', $categoria->id) }}">
                        Editar
                    </a>

                    <form action="{{ route('categorias.destroy', $categoria->id) }}"
                        method="POST"
                        onsubmit="return confirm('¿Eliminar esta categoría?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Todavía no hay categorías registradas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>