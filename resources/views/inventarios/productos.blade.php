<x-app-layout>
<div class="contenedor">

        <h1>Añadir productos</h1>

        <p class="subtitulo">
            Inventario: <strong>{{ $inventario->nombre }}</strong>
        </p>

        <form action="{{ route('inventarios.guardarProductos', $inventario->id) }}" method="POST">
            @csrf

            @forelse ($gruposProductos as $nombreDistribuidor => $grupoProductos)
            <h2 class="mt-6 mb-3 font-semibold">{{ $nombreDistribuidor }}</h2>
            @foreach ($grupoProductos as $producto)

            <label class="producto">
                <input
                    type="checkbox"
                    name="productos[]"
                    value="{{ $producto->id }}"
                    {{ in_array($producto->id, $productosRegistrados) ? 'checked disabled' : '' }}>

                <div class="info">
                    <div class="nombre">{{ $producto->nombre }}</div>

                    <div class="detalle">
                        Categoría: {{ $producto->categoria->nombre }}
                        |
                        Unidad: {{ $producto->unidad_medida }}
                    </div>
                    <div class="mt-2"><span class="mr-1 text-xs text-slate-500">Stock confirmado:</span><x-stock-indicator :cantidad="$stocks->get($producto->id)?->cantidad" :stock-minimo="$producto->stock_minimo" :unidad="$producto->unidad_medida" :pendiente="!$stocks->has($producto->id)" /></div>
                </div>

                @if (in_array($producto->id, $productosRegistrados))
                <span style="color:#16a34a; font-size:13px;">
                    Ya añadido
                </span>
                @endif
            </label>
            @endforeach

            @empty
            <div class="vacio">
                No hay productos activos registrados.
                Primero debes crear productos en BarStock.
            </div>
            @endforelse

            <div class="acciones">
                <button type="submit" class="boton">
                    Añadir seleccionados
                </button>

                <a href="{{ route('inventarios.show', $inventario->id) }}"
                    class="boton secundario">
                    Cancelar
                </a>

                @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}"
                    class="boton secundario">
                    Volver al panel
                </a>@endif
            </div>

        </form>

    </div>
</x-app-layout>
