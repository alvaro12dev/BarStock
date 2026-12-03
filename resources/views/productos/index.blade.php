<x-app-layout>
<main class="contenido">

        <div class="cabecera">
            <div>
                <h1>Productos</h1>
                <p>Gestiona los productos de tu inventario.</p>
            </div>

            <a href="{{ route('productos.create') }}" class="boton">
                + Nuevo producto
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
                        <th>Categoría</th>
                        <th>Distribuidor</th>
                        <th>Unidad</th>
                        <th>Stock confirmado</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($productos as $producto)
                    <tr>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->categoria->nombre }}</td>
                        <td>{{ $producto->distribuidor->nombre }}</td>
                        <td>{{ $producto->unidad_medida }}</td>
                        <td><x-stock-indicator :cantidad="$stocks->get($producto->id)?->cantidad" :stock-minimo="$producto->stock_minimo" :unidad="$producto->unidad_medida" :pendiente="!$stocks->has($producto->id)" /></td>
                        <td>
                            @if ($producto->activo)
                            <span class="estado activo">Activo</span>
                            @else
                            <span class="estado inactivo">Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <div class="acciones">

                                <a href="{{ route('productos.edit', $producto->id) }}"
                                    class="boton-editar">
                                    Editar
                                </a>

                                <form action="{{ route('productos.destroy', $producto->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="boton-eliminar"
                                        onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                        Eliminar
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="vacio">
                            Todavía no hay productos registrados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <x-pagination-summary :paginator="$productos" />

        </div>

    </main>
</x-app-layout>
