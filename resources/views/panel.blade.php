<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f3f5f9;
            color: #1e293b;
        }

        header {
            background-color: #172554;
            color: white;
            padding: 25px 35px;
        }

        header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }

        header p {
            color: #cbd5e1;
        }

        main {
            padding: 35px;
        }

        .bienvenida {
            margin-bottom: 30px;
        }

        .bienvenida h2 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .bienvenida p {
            color: #64748b;
        }

        .resumen {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .tarjeta {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .tarjeta h3 {
            color: #64748b;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .tarjeta p {
            font-size: 32px;
            font-weight: bold;
            color: #172554;
        }

        @media (max-width: 768px) {
            main {
                padding: 20px;
            }

            .resumen {
                grid-template-columns: 1fr;
            }
        }

        .contenedor {
            display: flex;
            min-height: 100vh;
        }

        .menu {
            width: 240px;
            background-color: #172554;
            color: white;
            padding: 25px 20px;
        }

        .menu h2 {
            font-size: 22px;
            margin-bottom: 35px;
        }

        .menu ul {
            list-style: none;
        }

        .menu li {
            margin-bottom: 12px;
        }

        .menu a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
        }

        .menu a:hover,
        .menu a.activo {
            background-color: #1e40af;
            color: white;
        }

        .contenido {
            flex: 1;
            min-width: 0;
        }

        @media (max-width: 768px) {
            .contenedor {
                flex-direction: column;
            }

            .menu {
                width: 100%;
            }

            .menu ul {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu li {
                margin-bottom: 0;
            }
        }
    </style>

    <title>BarStock - Panel de control</title>
</head>

<body>

    <div class="contenedor">

        <aside class="menu">

            <h2>BarStock</h2>

            <nav>
                <ul>
                    @if (auth()->user()->hasPermission('ver_panel'))<li><a href="{{ route('panel') }}" class="activo">Panel de control</a></li>@endif
                    @if (auth()->user()->hasPermission('ver_historico'))<li><a href="{{ route('inventarios.index') }}">Inventarios</a></li>
                    @elseif (auth()->user()->hasPermission('gestionar_inventarios'))<li><a href="{{ route('inventarios.create') }}">Nuevo inventario</a></li>@endif
                    @if (auth()->user()->hasPermission('gestionar_productos'))<li><a href="{{ route('productos.index') }}">Productos</a></li>@endif
                    @if (auth()->user()->hasPermission('gestionar_distribuidores'))<li><a href="{{ route('distribuidores.index') }}">Distribuidores</a></li>@endif
                    @if (auth()->user()->hasPermission('gestionar_categorias'))<li><a href="{{ route('categorias.index') }}">Categorías</a></li>@endif
                    @if (auth()->user()->hasPermission('ver_comparativas'))<li><a href="{{ route('inventarios.comparativa') }}">Comparativas</a></li>@endif
                    @if (auth()->user()->isAdmin())<li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>@endif
                </ul>
            </nav>

        </aside>

        <div class="contenido">
            <header>
                <h1>Panel de control</h1>
                <p>Resumen general de tu inventario</p>
            </header>

            <main>

                <section class="bienvenida">
                    <h2>Panel de control</h2>
                    <p>Bienvenido a BarStock. Aquí puedes gestionar el inventario de tu bar.</p>
                </section>

                <section>
                    <h2>Resumen del inventario</h2>

                    <div class="resumen">

                        <div class="tarjeta">
                            <h3>Productos registrados</h3>
                            <p>{{ $totalProductos }}</p>
                        </div>

                        <div class="tarjeta">
                            <h3>Distribuidores</h3>
                            <p>{{ $totalDistribuidores }}</p>
                        </div>

                        <div class="tarjeta">
                            <h3>Inventarios realizados</h3>
                            <p>{{ $totalInventarios }}</p>
                        </div>

                    </div>
                </section>

            </main>

        </div>

    </div>

</body>

</html>
