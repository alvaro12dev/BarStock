<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BarStock') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10 bg-slate-100">
            <div class="mb-6 text-center">
                <a href="{{ route('login') }}" class="text-3xl font-bold tracking-tight text-[#172554]">
                    BarStock
                </a>
                <p class="mt-2 text-sm text-slate-600">Gestión de inventario para tu bar</p>
            </div>

            <div class="w-full sm:max-w-md px-6 py-7 bg-white shadow-lg shadow-slate-200/70 border border-slate-200 overflow-hidden rounded-xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
