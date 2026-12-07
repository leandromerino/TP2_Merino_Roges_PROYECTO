@extends('layouts.app')

@section('content')

<style>
    .horarios-pagina {
        max-width: 1050px;
        margin: 0 auto;
        padding: 40px 20px 70px;
    }

    .horarios-pagina h1 {
        color: #3b2418;
        margin-bottom: 10px;
    }

    .horarios-descripcion {
        color: #675044;
        margin-bottom: 25px;
    }

    .horarios-tarjeta {
        background: white;
        border: 1px solid #dfc9b7;
        border-radius: 12px;
        padding: 25px;
        margin-top: 22px;
    }

    .horarios-estado {
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 22px;
        background: #f4e5d4;
        color: #5b3927;
    }

    .horarios-abierto {
        background: #e0f1e4;
        color: #276438;
    }

    .horarios-tabla-contenedor {
        overflow-x: auto;
    }

    .horarios-tabla {
        width: 100%;
        border-collapse: collapse;
    }

    .horarios-tabla th,
    .horarios-tabla td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eadbcf;
    }

    .horarios-tabla th {
        background: #3b2418;
        color: white;
    }

    .horarios-tabla input[type="time"] {
        padding: 9px;
        border: 1px solid #d7bfae;
        border-radius: 6px;
        font: inherit;
    }

    .horarios-tabla input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #a65d2e;
    }

    .horarios-guardar {
        background: #a65d2e;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 13px 22px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 25px;
    }

    .horarios-guardar:hover {
        background: #874820;
    }

    .horarios-ayuda {
        margin-top: 20px;
        color: #6b5144;
        font-size: 14px;
        line-height: 1.6;
    }
</style>

<section class="horarios-pagina">

    <h1>Horarios de atención</h1>

    <p class="horarios-descripcion">
        Configurá los días y horarios en los que CaféMR
        recibe pedidos.
    </p>

    <div class="horarios-estado {{ $estadoActual['abierto'] ? 'horarios-abierto' : '' }}">
        {{ $estadoActual['mensaje'] }}
    </div>

    @if(session('success'))
        <div class="mensaje-exito">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mensaje-error">
            <strong>Revisá los horarios:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="horarios-tarjeta">

        <h2>Configuración semanal</h2>

        <form
            action="{{ route('admin.horarios.update') }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="horarios-tabla-contenedor">

                <table class="horarios-tabla">
                    <thead>
                        <tr>
                            <th>Día</th>
                            <th>Abierto</th>
                            <th>Hora de apertura</th>
                            <th>Hora de cierre</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($dias as $numero => $nombre)

                            @php
                                $horario = $horarios->get($numero);

                                $activo = old(
                                    "dias.$numero.abierto",
                                    $horario?->abierto ? '1' : '0'
                                );

                                $apertura = old(
                                    "dias.$numero.hora_apertura",
                                    substr(
                                        $horario?->hora_apertura ?? '09:00:00',
                                        0,
                                        5
                                    )
                                );

                                $cierre = old(
                                    "dias.$numero.hora_cierre",
                                    substr(
                                        $horario?->hora_cierre ?? '18:00:00',
                                        0,
                                        5
                                    )
                                );
                            @endphp

                            <tr>
                                <td>
                                    <strong>{{ $nombre }}</strong>
                                </td>

                                <td>
                                    <input
                                        type="hidden"
                                        name="dias[{{ $numero }}][abierto]"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        name="dias[{{ $numero }}][abierto]"
                                        value="1"
                                        @checked($activo == '1')
                                        aria-label="Abrir los {{ $nombre }}"
                                    >
                                </td>

                                <td>
                                    <input
                                        type="time"
                                        name="dias[{{ $numero }}][hora_apertura]"
                                        value="{{ $apertura }}"
                                        required
                                        aria-label="Apertura del {{ $nombre }}"
                                    >
                                </td>

                                <td>
                                    <input
                                        type="time"
                                        name="dias[{{ $numero }}][hora_cierre]"
                                        value="{{ $cierre }}"
                                        required
                                        aria-label="Cierre del {{ $nombre }}"
                                    >
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>

            </div>

            <p class="horarios-ayuda">
                Marcá los días en los que la cafetería abre.
                Los días desmarcados permanecerán cerrados.
                El horario de cierre debe ser posterior al de apertura.
                Se utiliza la hora de Buenos Aires.
            </p>

            <button type="submit" class="horarios-guardar">
                Guardar horarios
            </button>
        </form>

    </div>

</section>

@endsection
