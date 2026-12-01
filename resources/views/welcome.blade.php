<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BarStock</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto flex min-h-screen max-w-3xl flex-col items-center justify-center px-6 text-center">
        <p class="text-sm font-semibold uppercase tracking-[.2em] text-blue-900">BarStock</p>
        <h1 class="mt-4 text-4xl font-bold tracking-tight">Inventario claro, servicio fluido.</h1>
        <p class="mt-4 max-w-xl text-slate-600">Gestiona productos, distribuidores e inventarios de tu bar desde un solo lugar.</p>
        <a class="mt-8 rounded-lg bg-[#172554] px-5 py-3 font-semibold text-white hover:bg-blue-900" href="{{ route('login') }}">Iniciar sesión</a>
    </main>
</body>
</html>
