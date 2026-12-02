@php
    $usuarioActual = auth()->user();
    $enlaceMarca = $usuarioActual->hasPermission('ver_panel')
        ? route('panel')
        : ($usuarioActual->hasPermission('ver_historico')
            ? route('inventarios.index')
            : ($usuarioActual->hasPermission('gestionar_inventarios')
                ? route('inventarios.create')
                : ($usuarioActual->hasPermission('gestionar_productos')
                    ? route('productos.index')
                    : ($usuarioActual->hasPermission('gestionar_distribuidores')
                        ? route('distribuidores.index')
                        : ($usuarioActual->hasPermission('gestionar_categorias')
                            ? route('categorias.index')
                            : route('profile.edit'))))));
@endphp

<nav x-data="{ open: false }" class="border-b border-blue-950 bg-[#172554] text-white">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex h-full items-center gap-8">
            <a href="{{ $enlaceMarca }}" class="text-xl font-bold tracking-wide text-white">BarStock</a>
            <div class="hidden h-full items-center gap-5 xl:flex">
                @if ($usuarioActual->hasPermission('ver_panel'))
                    <x-nav-link :href="route('panel')" :active="request()->routeIs('panel')">Panel</x-nav-link>
                @endif
                @if ($usuarioActual->hasPermission('ver_historico'))
                    <x-nav-link :href="route('inventarios.index')" :active="request()->routeIs('inventarios.*') && !request()->routeIs('inventarios.comparativa', 'inventarios.comparar')">Inventarios</x-nav-link>
                @elseif ($usuarioActual->hasPermission('gestionar_inventarios'))
                    <x-nav-link :href="route('inventarios.create')" :active="request()->routeIs('inventarios.*') && !request()->routeIs('inventarios.comparativa', 'inventarios.comparar')">Inventarios</x-nav-link>
                @endif
                @if ($usuarioActual->hasPermission('gestionar_productos'))
                    <x-nav-link :href="route('productos.index')" :active="request()->routeIs('productos.*')">Productos</x-nav-link>
                @endif
                @if ($usuarioActual->hasPermission('gestionar_distribuidores'))
                    <x-nav-link :href="route('distribuidores.index')" :active="request()->routeIs('distribuidores.*')">Distribuidores</x-nav-link>
                @endif
                @if ($usuarioActual->hasPermission('gestionar_categorias'))
                    <x-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.*')">Categorías</x-nav-link>
                @endif
                @if ($usuarioActual->hasPermission('ver_comparativas'))
                    <x-nav-link :href="route('inventarios.comparativa')" :active="request()->routeIs('inventarios.comparativa')">Comparativas</x-nav-link>
                @endif
                @if ($usuarioActual->hasPermission('ver_alertas_existencias'))<x-nav-link :href="route('existencias.alertas')" :active="request()->routeIs('existencias.*')">Alertas de existencias</x-nav-link>@endif
                @if ($usuarioActual->hasPermission('gestionar_plantillas'))<x-nav-link :href="route('plantillas.index')" :active="request()->routeIs('plantillas.*')">Plantillas</x-nav-link>@endif
                @if ($usuarioActual->isAdmin())
                    <x-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.*')">Usuarios</x-nav-link>
                @endif
            </div>
        </div>

        <div class="hidden xl:block">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="inline-flex items-center gap-2 rounded-md bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-amber-400">
                        {{ $usuarioActual->name }}
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                    </button>
                </x-slot>
                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">Mi perfil</x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Cerrar sesión</x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>

        <button type="button" @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-blue-100 hover:bg-blue-900 xl:hidden" aria-label="Abrir navegación">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div x-show="open" x-cloak class="border-t border-blue-900 px-4 pb-4 pt-2 xl:hidden">
        <div class="space-y-1">
            @if ($usuarioActual->hasPermission('ver_panel'))<x-responsive-nav-link :href="route('panel')" :active="request()->routeIs('panel')">Panel</x-responsive-nav-link>@endif
            @if ($usuarioActual->hasPermission('ver_historico'))
                <x-responsive-nav-link :href="route('inventarios.index')" :active="request()->routeIs('inventarios.*') && !request()->routeIs('inventarios.comparativa', 'inventarios.comparar')">Inventarios</x-responsive-nav-link>
            @elseif ($usuarioActual->hasPermission('gestionar_inventarios'))
                <x-responsive-nav-link :href="route('inventarios.create')" :active="request()->routeIs('inventarios.*') && !request()->routeIs('inventarios.comparativa', 'inventarios.comparar')">Inventarios</x-responsive-nav-link>
            @endif
            @if ($usuarioActual->hasPermission('gestionar_productos'))<x-responsive-nav-link :href="route('productos.index')" :active="request()->routeIs('productos.*')">Productos</x-responsive-nav-link>@endif
            @if ($usuarioActual->hasPermission('gestionar_distribuidores'))<x-responsive-nav-link :href="route('distribuidores.index')" :active="request()->routeIs('distribuidores.*')">Distribuidores</x-responsive-nav-link>@endif
            @if ($usuarioActual->hasPermission('gestionar_categorias'))<x-responsive-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.*')">Categorías</x-responsive-nav-link>@endif
            @if ($usuarioActual->hasPermission('ver_comparativas'))<x-responsive-nav-link :href="route('inventarios.comparativa')" :active="request()->routeIs('inventarios.comparativa')">Comparativas</x-responsive-nav-link>@endif
            @if ($usuarioActual->hasPermission('ver_alertas_existencias'))<x-responsive-nav-link :href="route('existencias.alertas')" :active="request()->routeIs('existencias.*')">Alertas de existencias</x-responsive-nav-link>@endif
            @if ($usuarioActual->hasPermission('gestionar_plantillas'))<x-responsive-nav-link :href="route('plantillas.index')" :active="request()->routeIs('plantillas.*')">Plantillas</x-responsive-nav-link>@endif
            @if ($usuarioActual->isAdmin())<x-responsive-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.*')">Usuarios</x-responsive-nav-link>@endif
        </div>
        <div class="mt-4 border-t border-blue-900 pt-4">
            <div class="px-3 text-sm font-semibold text-white">{{ $usuarioActual->name }}</div>
            <div class="px-3 text-xs text-blue-200">{{ $usuarioActual->email }}</div>
            <div class="mt-2 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Mi perfil</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Cerrar sesión</x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
