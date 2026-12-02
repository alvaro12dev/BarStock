<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-800">INVENTARIOS</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-950">Nuevo inventario</h1>
            <p class="mt-1 text-sm text-slate-500">Prepara un recuento y registra las existencias de tu bar.</p>
        </div>
    </x-slot>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_19rem] lg:items-start">
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/50">
                <div class="border-b border-slate-100 px-5 py-5 sm:px-7">
                    <div class="flex items-start gap-4">
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-900 ring-1 ring-blue-100">
                            <x-icon name="clipboard" class="h-5 w-5" />
                        </span>
                        <div>
                            <h2 class="font-semibold text-slate-900">Datos del recuento</h2>
                            <p class="mt-1 text-sm leading-5 text-slate-500">Completa la información inicial. Podrás añadir productos y cantidades en el siguiente paso.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('inventarios.store') }}" method="POST" class="space-y-6 p-5 sm:p-7">
                    @csrf

                    <div>
                        <label for="plantilla_id" class="block text-sm font-medium text-slate-800">Plantilla (opcional)</label>
                        <p class="mt-1 text-sm text-slate-500">Déjalo vacío para crear un inventario sin productos.</p>
                        <select id="plantilla_id" name="plantilla_id" class="mt-2 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-800 focus:ring-blue-800">
                            <option value="">Inventario vacío</option>
                            @foreach ($plantillas as $plantilla)<option value="{{ $plantilla->id }}" @selected(old('plantilla_id') == $plantilla->id)>{{ $plantilla->nombre }}</option>@endforeach
                        </select>
                        @error('plantilla_id')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="nombre" class="block text-sm font-medium text-slate-800">Nombre del inventario <span class="text-rose-600" aria-hidden="true">*</span></label>
                        <p id="nombre-ayuda" class="mt-1 text-sm text-slate-500">Usa un nombre que permita reconocer el período o el área.</p>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre') }}"
                            placeholder="Ej. Inventario de diciembre"
                            maxlength="255"
                            autocomplete="off"
                            aria-describedby="nombre-ayuda"
                            @error('nombre') aria-invalid="true" @enderror
                            required
                            class="mt-2 block w-full rounded-lg border-slate-300 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-800 focus:ring-blue-800">
                        @error('nombre')
                            <p class="mt-2 text-sm text-rose-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="fecha_inicio" class="block text-sm font-medium text-slate-800">Fecha de inicio <span class="text-rose-600" aria-hidden="true">*</span></label>
                        <p id="fecha-ayuda" class="mt-1 text-sm text-slate-500">Fecha a la que corresponde este recuento.</p>
                        <input
                            type="date"
                            id="fecha_inicio"
                            name="fecha_inicio"
                            value="{{ old('fecha_inicio', now()->toDateString()) }}"
                            aria-describedby="fecha-ayuda"
                            @error('fecha_inicio') aria-invalid="true" @enderror
                            required
                            class="mt-2 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-800 focus:ring-blue-800 sm:max-w-xs">
                        @error('fecha_inicio')
                            <p class="mt-2 text-sm text-rose-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="observaciones" class="block text-sm font-medium text-slate-800">Observaciones <span class="font-normal text-slate-400">(opcional)</span></label>
                        <p id="observaciones-ayuda" class="mt-1 text-sm text-slate-500">Añade contexto útil para quien realice o revise el inventario.</p>
                        <textarea
                            id="observaciones"
                            name="observaciones"
                            rows="4"
                            aria-describedby="observaciones-ayuda"
                            placeholder="Notas sobre este inventario…"
                            class="mt-2 block w-full resize-y rounded-lg border-slate-300 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-800 focus:ring-blue-800">{{ old('observaciones') }}</textarea>
                        @error('observaciones')
                            <p class="mt-2 text-sm text-rose-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-col gap-2 sm:flex-row">
                            @if (auth()->user()->hasPermission('ver_historico'))
                                <a href="{{ route('inventarios.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:ring-offset-2">Cancelar</a>
                            @endif
                            @if (auth()->user()->hasPermission('ver_panel'))
                                <a href="{{ route('panel') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:ring-offset-2">Volver al panel</a>
                            @endif
                        </div>
                        <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#172554] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:ring-offset-2">
                            Crear inventario <x-icon name="arrow" class="h-4 w-4" />
                        </button>
                    </div>
                </form>
            </section>

            <aside class="space-y-4">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/50">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-800"><x-icon name="spark" class="h-4 w-4" /></span>
                        <h2 class="font-semibold text-slate-900">Qué ocurre después</h2>
                    </div>
                    <ol class="mt-5 space-y-4">
                        <li class="flex gap-3">
                            <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-50 text-xs font-semibold text-blue-900">1</span>
                            <p class="pt-0.5 text-sm leading-5 text-slate-600">El inventario se crea en estado <span class="font-semibold text-emerald-800">abierto</span>.</p>
                        </li>
                        <li class="flex gap-3">
                            <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-50 text-xs font-semibold text-blue-900">2</span>
                            <p class="pt-0.5 text-sm leading-5 text-slate-600">Añade los productos que vas a contar y registra sus cantidades.</p>
                        </li>
                        <li class="flex gap-3">
                            <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-50 text-xs font-semibold text-blue-900">3</span>
                            <p class="pt-0.5 text-sm leading-5 text-slate-600">Cuando termines, cierra el inventario para incorporarlo al histórico.</p>
                        </li>
                    </ol>
                </section>

                <div class="flex gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4 text-sm leading-5 text-blue-950">
                    <x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-blue-800" />
                    <p>Mientras esté abierto podrás corregir cantidades y añadir productos. Al cerrarlo, el recuento quedará disponible para consulta y comparativas.</p>
                </div>
            </aside>
        </div>
    </main>
</x-app-layout>
