@props([
    'cantidad' => null,
    'stockMinimo' => null,
    'unidad' => null,
    'pendiente' => false,
    'mostrarCantidad' => true,
])

@php
    if ($pendiente || $cantidad === null) {
        $estado = 'Pendiente de control';
        $classes = 'bg-slate-100 text-slate-700 ring-slate-200';
        $cantidadTexto = null;
    } else {
        $cantidadNumero = (float) $cantidad;
        $cantidadTexto = rtrim(rtrim(number_format($cantidadNumero, 3, ',', '.'), '0'), ',');

        if ($cantidadNumero <= 0) {
            $estado = 'Sin existencias';
            $classes = 'bg-rose-100 text-rose-800 ring-rose-200';
        } elseif ($stockMinimo === null) {
            $estado = 'Sin mínimo configurado';
            $classes = 'bg-slate-100 text-slate-700 ring-slate-200';
        } elseif ($cantidadNumero < (float) $stockMinimo) {
            $estado = 'Por debajo del mínimo';
            $classes = 'bg-rose-100 text-rose-800 ring-rose-200';
        } elseif ($cantidadNumero === (float) $stockMinimo) {
            $estado = 'En el mínimo';
            $classes = 'bg-orange-100 text-orange-900 ring-orange-200';
        } else {
            $estado = 'Por encima del mínimo';
            $classes = 'bg-emerald-100 text-emerald-800 ring-emerald-200';
        }
    }

    $ariaText = $estado;
    if ($mostrarCantidad && $cantidadTexto !== null) {
        $ariaText .= ': '.$cantidadTexto.' '.($unidad ?? '');
    }
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex max-w-full items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset '.$classes]) }} role="status" aria-label="{{ $ariaText }}" title="{{ $ariaText }}">
    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current" aria-hidden="true"></span>
    <span>{{ $estado }}</span>
    @if ($mostrarCantidad && $cantidadTexto !== null)
        <span class="font-normal">· {{ $cantidadTexto }} {{ $unidad }}</span>
    @endif
</span>
