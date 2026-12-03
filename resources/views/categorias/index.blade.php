<x-app-layout>
<main class="contenido">

        <div class="cabecera">
            <div>
                <h1>Categorías</h1>
                <p>Organiza los productos de tu bar por categorías.</p>
            </div>

            <a href="{{ route('categorias.create') }}" class="boton">
                + Nueva categoría
            </a>
            @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}" class="boton">
                Volver al panel
            </a>@endif
        </div>

        @if (session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
        @endif

        <div class="tabla-contenedor">

            <table>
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
                        <td>{{ $categoria->descripcion ?? '—' }}</td>
                        <td>
                            @if ($categoria->activo)
                            <span class="estado activo">Activo</span>
                            @else
                            <span class="estado inactivo">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <div class="acciones">

                                <a href="{{ route('categorias.edit', $categoria->id) }}"
                                    class="boton-editar">
                                    Editar
                                </a>

                                <form action="{{ route('categorias.destroy', $categoria->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="boton-eliminar"
                                        onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">
                                        Eliminar
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="vacio">
                            Todavía no hay categorías registradas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <x-pagination-summary :paginator="$categorias" />

        </div>

    </main>
</x-app-layout>
