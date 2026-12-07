
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CaféMR - Tu cafetería online</title>

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth-cafemr.css') }}">

    <style>
        body {
            margin: 0;
            background: #f5f0e8;
        }

        /* BARRA DE NAVEGACIÓN */

        .sitio-header {
            position: relative;
            z-index: 10;
            background: #2b190f;
            color: white;
        }

        .sitio-header-interior {
            max-width: 1350px;
            min-height: 78px;
            margin: 0 auto;
            padding: 16px 28px;
            box-sizing: border-box;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .sitio-logo {
            display: inline-block;
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0.12em;
            white-space: nowrap;
        }

        .sitio-logo:hover {
            color: #f3d6c0;
        }

        .sitio-nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 20px;
        }

        .sitio-nav a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .sitio-nav a:hover {
            color: #f3d6c0;
        }

        .sitio-usuario {
            color: #f1d3bb;
            font-size: 13px;
        }

        .sitio-cerrar-form {
            margin: 0;
            padding: 0;
        }

        .sitio-cerrar {
            padding: 9px 13px;
            color: white;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .sitio-cerrar:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        /* NAVEGACIÓN SOBRE LA PORTADA */

        body.es-inicio .sitio-header {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            background: linear-gradient(
                to bottom,
                rgba(0, 0, 0, 0.38),
                rgba(0, 0, 0, 0)
            );
        }

        body.es-inicio .sitio-header-interior {
            min-height: 100px;
        }

        /* CONTENIDO */

        .sitio-contenido {
            min-height: 60vh;
        }

        body.es-inicio .sitio-contenido {
            min-height: 0;
        }

        /* PIE */

        .sitio-footer {
            background: #2b190f;
            color: white;
            text-align: center;
            padding: 25px 16px;
        }

        .sitio-footer p {
            margin: 5px 0;
            color: white;
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .sitio-header-interior {
                flex-direction: column;
                justify-content: center;
                gap: 18px;
            }

            .sitio-nav {
                justify-content: center;
                gap: 14px;
            }

            body.es-inicio .sitio-header-interior {
                min-height: 135px;
            }
        }

        @media (max-width: 550px) {
            .sitio-header-interior {
                padding: 20px 12px;
            }

            .sitio-logo {
                font-size: 21px;
            }

            .sitio-nav {
                gap: 12px;
            }

            .sitio-nav a,
            .sitio-usuario {
                font-size: 12px;
            }
        }
    </style>
</head>

<body class="{{ request()->routeIs('home') ? 'es-inicio' : 'es-interna' }}">

    <header class="sitio-header">

        <div class="sitio-header-interior">

            <a
                href="{{ route('home') }}"
                class="sitio-logo"
            >
                CAFÉMR
            </a>

            <nav class="sitio-nav" aria-label="Menú principal">

                <a href="{{ route('home') }}">
                    Inicio
                </a>

                <a href="{{ route('products.categories') }}">
                    Menú
                </a>

                <!-- VISITANTES -->
                @guest

                    <a href="{{ route('login') }}">
                        Iniciar sesión
                    </a>

                    <a href="{{ route('register') }}">
                        Registrarse
                    </a>

                @endguest

                <!-- USUARIOS CON SESIÓN -->
                @auth

                    <span class="sitio-usuario">
                        Hola, {{ auth()->user()->name }}
                    </span>

                    <!-- CLIENTES -->
                    @if(auth()->user()->esCliente())

                        <a href="{{ route('carrito.index') }}">
                            Mi carrito
                        </a>

                        <a href="{{ route('pedidos.index') }}">
                            Mis pedidos
                        </a>

                    @endif

                    <!-- PERSONAL DE CAFÉMR -->
                    @if(
                        auth()->user()->esAdministrador()
                        || auth()->user()->esCajero()
                        || auth()->user()->esCocinero()
                    )

                        <a href="{{ route('gestion.pedidos.index') }}">
                            Gestión de pedidos
                        </a>

                    @endif

                    <!-- ADMINISTRADOR -->
                    @if(auth()->user()->esAdministrador())

                        <a href="{{ route('admin.categories.index') }}">
                            Administración
                        </a>

                        <a href="{{ route('admin.horarios.index') }}">
                            Horarios
                        </a>

                        <a href="{{ route('admin.users.index') }}">
                            Usuarios
                        </a>

                    @endif

                    <!-- CONFIGURACIÓN INICIAL -->
                    @if(
                        app()->environment('local')
                        && !\App\Models\User::where('rol', 'admin')->exists()
                    )

                        <a href="{{ route('configuracion.inicial') }}">
                            Configurar administrador
                        </a>

                    @endif

                    <!-- CERRAR SESIÓN -->
                    <form
                        action="{{ route('logout') }}"
                        method="POST"
                        class="sitio-cerrar-form"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="sitio-cerrar"
                        >
                            Cerrar sesión
                        </button>

                    </form>

                @endauth

            </nav>

        </div>

    </header>

    <main class="sitio-contenido">
        @yield('content')
    </main>

    <footer class="sitio-footer">
        <p>CaféMR - Producción Web</p>
        <p>Merino - Roges</p>
    </footer>

</body>
</html>
