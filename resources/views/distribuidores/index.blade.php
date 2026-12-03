<x-app-layout>
<main class="contenido">

        <div class="cabecera">
            <div>
                <h1>Distribuidores</h1>
                <p>Gestiona los proveedores de productos de tu bar.</p>
            </div>

            <a href="{{ route('distribuidores.create') }}" class="boton">
                + Nuevo distribuidor
            </a>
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
                        <th>Contacto</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($distribuidores as $distribuidor)
                    <tr>
                        <td>{{ $distribuidor->nombre }}</td>
                        <td>{{ $distribuidor->contacto ?? '—' }}</td>
                        <td>{{ $distribuidor->telefono ?? '—' }}</td>
                        <td>
                            @if ($distribuidor->activo)
                            <span class="estado activo">Activo</span>
                            @else
                            <span class="estado inactivo">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <div class="acciones">

                                <a href="{{ route('distribuidores.edit', $distribuidor->id) }}"
                                    class="boton-editar">
                                    Editar
                                </a>

                                <form action="{{ route('distribuidores.destroy', $distribuidor->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="boton-eliminar"
                                        onclick="return confirm('¿Estás seguro de eliminar este distribuidor?')">
                                        Eliminar
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="vacio">
                            Todavía no hay distribuidores registrados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <x-pagination-summary :paginator="$distribuidores" />

        </div>

    </main>
</x-app-layout>
