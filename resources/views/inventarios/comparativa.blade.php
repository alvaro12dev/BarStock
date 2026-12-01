<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comparativa mensual | BarStock</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; color: #333; }
        .contenido { max-width: 900px; margin: 0 auto; padding: 35px; }
        .cabecera { margin-bottom: 25px; }
        h1 { font-size: 28px; color: #1e293b; }
        .cabecera p { color: #64748b; margin-top: 8px; }
        .tarjeta { background: white; border-radius: 10px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
        .campos { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        label { display: grid; gap: 8px; color: #475569; font-weight: bold; }
        select { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: white; color: #334155; }
        .acciones { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px; }
        .boton { display: inline-block; border: 0; background: #2563eb; color: white; padding: 12px 18px; border-radius: 6px; text-decoration: none; font-weight: bold; cursor: pointer; }
        .secundario { background: #e2e8f0; color: #334155; }
        .error { color: #991b1b; font-size: 13px; font-weight: normal; }
        .aviso { margin-top: 18px; padding: 14px; border-radius: 6px; background: #eff6ff; color: #1e40af; }
        @media (max-width: 650px) { .contenido { padding: 20px; } .campos { grid-template-columns: 1fr; } }
    </style>
</head>

<body>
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
</body>

</html>
