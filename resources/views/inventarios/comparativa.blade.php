<x-app-layout>
<main class="contenido">
        <header class="cabecera">
            <h1>Comparativa mensual</h1>
            <p>Selecciona dos inventarios cerrados para comparar sus variaciones de existencias.</p>
        </header>

        <section class="tarjeta">
            @if ($inventarios->count() < 2)
                <p>Necesitas al menos dos inventarios cerrados para preparar una comparativa.</p>
            @endif

            <form method="POST" action="{{ route('inventarios.comparar') }}">
                @csrf
                <div class="campos">
                    @foreach ([1 => 'Primer inventario', 2 => 'Segundo inventario'] as $numero => $etiqueta)
                    <label for="inventario_{{ $numero }}">{{ $etiqueta }}
                        <select id="inventario_{{ $numero }}" name="inventario_{{ $numero }}" required>
                            <option value="">Selecciona un inventario</option>
                            @foreach ($inventarios as $inventario)
                            <option value="{{ $inventario->id }}" @selected((string) old('inventario_'.$numero) === (string) $inventario->id)>
                                {{ $inventario->nombre }} — {{ $inventario->fecha_inicio->format('d/m/Y') }}
                            </option>
                            @endforeach
                        </select>
                        @error('inventario_'.$numero)<span class="error">{{ $message }}</span>@enderror
                    </label>
                    @endforeach
                </div>
                <p class="aviso">La comparativa muestra variaciones de existencias; no calcula consumo real.</p>
                <div class="acciones">
                    <button type="submit" class="boton" @disabled($inventarios->count() < 2)>Comparar</button>
                    @if (auth()->user()->hasPermission('ver_historico'))<a href="{{ route('inventarios.index') }}" class="boton secundario">Volver a inventarios</a>@endif
                    @if (auth()->user()->hasPermission('ver_panel'))<a href="{{ route('panel') }}" class="boton secundario">Volver al panel</a>@endif
                </div>
            </form>
        </section>
    </main>
</x-app-layout>
