
@extends('layouts.app')

@section('content')

<style>
    /* INICIO CAFÉMR */

    body.es-inicio {
        overflow-x: clip;
    }

    body.es-inicio .sitio-contenido {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 0;
    }

    body.es-inicio .sitio-header {
        background: transparent;
        box-shadow: none;
    }

    body.es-inicio .sitio-nav {
        background: transparent;
        box-shadow: none;
        border: none;
        padding: 0;
    }

    body.es-inicio .sitio-header-interior {
        max-width: 1450px;
    }

    /* PORTADA */

    .home-portada {
        position: relative;
        left: 50%;
        width: 100vw;
        margin-left: -50vw;
        min-height: 100vh;
        min-height: 100svh;
        box-sizing: border-box;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 150px 25px 100px;
        overflow: hidden;
        background: #302319;
    }

    .home-portada-imagen {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .home-portada::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to bottom,
            rgba(0, 0, 0, 0.35),
            rgba(0, 0, 0, 0.42),
            rgba(0, 0, 0, 0.50)
        );
    }

    .home-portada-contenido {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1300px;
        text-align: center;
        color: white;
    }

    .home-portada-titulo {
        color: white;
        font-size: clamp(56px, 11vw, 155px);
        font-weight: 800;
        letter-spacing: 0.025em;
        line-height: 1.1;
        margin: 0;
    }

    .home-portada-frase {
        color: white;
        font-size: 20px;
        margin: 22px 0 32px;
    }

    .home-portada-boton {
        display: inline-block;
        padding: 14px 32px;
        background: transparent;
        border: 1px solid white;
        border-radius: 5px;
        color: white;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
    }

    .home-portada-boton:hover {
        background: white;
        color: #302319;
    }

    /* HORARIOS DE ATENCIÓN */

    .home-horarios {
        max-width: 1100px;
        margin: 0 auto;
        padding: 80px 24px 100px;
    }

    .home-horarios-encabezado {
        text-align: center;
        margin-bottom: 32px;
    }

    .home-horarios-encabezado h2 {
        color: #342015;
        font-size: 34px;
        margin: 0 0 12px;
    }

    .home-horarios-encabezado p {
        color: #715d50;
        font-size: 16px;
        margin: 0;
    }

    .home-horarios-contenedor {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        background: white;
        border: 1px solid #dfc9b7;
        border-radius: 12px;
        overflow: hidden;
    }

    .home-horarios-listado {
        padding: 32px;
    }

    .home-horarios-fila {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 15px 8px;
        border-bottom: 1px solid #eee2d8;
        color: #4a2c1a;
        font-size: 15px;
    }

    .home-horarios-fila:last-child {
        border-bottom: none;
    }

    .home-horarios-fila.hoy {
        background: #f8eee6;
        border-radius: 6px;
        font-weight: bold;
    }

    .home-horarios-dia {
        font-weight: 600;
    }

    .home-horarios-hora {
        color: #70594b;
        text-align: right;
        white-space: nowrap;
    }

    .home-horarios-cerrado {
        color: #a04736;
    }

    /* ESTADO ACTUAL */

    .home-horarios-estado {
        background: #3b2418;
        color: white;
        padding: 38px 32px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .home-estado-etiqueta {
        color: #d3ab8d;
        font-size: 12px;
        font-weight: bold;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 18px;
    }

    .home-estado-titulo {
        font-size: 30px;
        line-height: 1.2;
        color: white;
        margin: 0 0 18px;
    }

    .home-estado-texto {
        color: #f0ddd0;
        line-height: 1.7;
        font-size: 15px;
        margin: 0;
    }

    .home-estado-indicador {
        display: inline-block;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #d59c68;
        margin-right: 9px;
    }

    .home-estado-indicador.abierto {
        background: #79d48e;
    }

    .home-horarios-nota {
        text-align: center;
        margin-top: 20px;
        color: #826b5b;
        font-size: 13px;
    }

    /* RESPONSIVE */

    @media (max-width: 800px) {
        .home-horarios-contenedor {
            grid-template-columns: 1fr;
        }

        .home-horarios-estado {
            padding: 30px;
        }
    }

    @media (max-width: 550px) {
        .home-portada {
            min-height: 650px;
            padding: 190px 15px 75px;
        }

        .home-portada-titulo {
            font-size: clamp(45px, 12vw, 70px);
            letter-spacing: 0;
        }

        .home-portada-frase {
            font-size: 16px;
        }

        .home-horarios {
            padding: 55px 16px 65px;
        }

        .home-horarios-encabezado h2 {
            font-size: 28px;
        }

        .home-horarios-listado {
            padding: 15px;
        }

        .home-horarios-fila {
            font-size: 14px;
            gap: 10px;
        }

        .home-horarios-hora {
            font-size: 13px;
        }

        .home-estado-titulo {
            font-size: 25px;
        }
    }
</style>

<!-- PORTADA PRINCIPAL -->

<section class="home-portada">

    <img
        src="{{ asset('img/portada_nueva.jpg.avif') }}"
        alt="Interior de una cafetería"
        class="home-portada-imagen"
        fetchpriority="high"
    >

    <div class="home-portada-contenido">

        <h1 class="home-portada-titulo">
            CAFÉMR
        </h1>

        <p class="home-portada-frase">
            Tu café de todos los días.
        </p>

        <a
            href="{{ route('products.categories') }}"
            class="home-portada-boton"
        >
            Ver menú
        </a>

    </div>

</section>

<!-- HORARIOS DE ATENCIÓN -->

@php
    $dias = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        0 => 'Domingo',
    ];

    $horarios = \App\Models\Horario::all()
        ->keyBy('dia_semana');

    $estadoHorario = \App\Models\Horario::estadoActual();

    $diaActual = \Illuminate\Support\Carbon::now(
        'America/Argentina/Buenos_Aires'
    )->dayOfWeek;
@endphp

<section class="home-horarios">

    <div class="home-horarios-encabezado">

        <h2>Horarios de atención</h2>

        <p>
            Consultá cuándo estamos abiertos para recibir tu pedido.
        </p>

    </div>

    <div class="home-horarios-contenedor">

        <!-- DÍAS Y HORARIOS -->

        <div class="home-horarios-listado">

            @foreach($dias as $numero => $nombre)

                @php
                    $horario = $horarios->get($numero);
                @endphp

                <div class="home-horarios-fila {{ $diaActual === $numero ? 'hoy' : '' }}">

                    <span class="home-horarios-dia">

                        {{ $nombre }}

                        @if($diaActual === $numero)
                            (Hoy)
                        @endif

                    </span>

                    @if($horario && $horario->abierto)

                        <span class="home-horarios-hora">
                            {{ substr($horario->hora_apertura, 0, 5) }}
                            a
                            {{ substr($horario->hora_cierre, 0, 5) }}
                            hs
                        </span>

                    @else

                        <span class="home-horarios-hora home-horarios-cerrado">
                            Cerrado
                        </span>

                    @endif

                </div>

            @endforeach

        </div>

        <!-- ESTADO ACTUAL DE LA CAFETERÍA -->

        <div class="home-horarios-estado">

            <span class="home-estado-etiqueta">
                Estado actual
            </span>

            <h3 class="home-estado-titulo">

                <span class="home-estado-indicador {{ $estadoHorario['abierto'] ? 'abierto' : '' }}"></span>

                @if($estadoHorario['abierto'])
                    Estamos abiertos
                @else
                    Estamos cerrados
                @endif

            </h3>

            <p class="home-estado-texto">
                {{ $estadoHorario['mensaje'] }}
            </p>

        </div>

    </div>

    <p class="home-horarios-nota">
        Horarios correspondientes a Buenos Aires, Argentina.
    </p>

</section>

@endsection
