
@extends('layouts.app')

@section('content')

<style>
    .gestion-pedidos {
        max-width: 1100px;
        margin: 0 auto;
        padding: 40px 20px 70px;
    }

    .gestion-pedidos h1 {
        color: #3b2418;
        margin-bottom: 10px;
    }

    .gestion-descripcion {
        color: #654d3d;
        margin-bottom: 25px;
    }

    .gestion-filtro {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px;
        margin-bottom: 25px;
        background: white;
        border: 1px solid #dfc9b7;
        border-radius: 12px;
    }

    .gestion-filtro label {
        display: block;
        margin-bottom: 7px;
        font-weight: bold;
    }

    .gestion-filtro select {
        min-width: 190px;
        padding: 11px;
        border: 1px solid #d7bfae;
        border-radius: 7px;
        background: white;
    }

    .gestion-tarjeta {
        background: white;
        border: 1px solid #dfc9b7;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .gestion-encabezado {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .gestion-numero {
        font-size: 23px;
        font-weight: bold;
        color: #3b2418;
        margin-bottom: 6px;
    }

    .gestion-dato {
        color: #654d3d;
        margin: 5px 0;
        font-size: 14px;
    }

    .gestion-estado {
        display: inline-block;
        border-radius: 7px;
        padding: 9px 13px;
        font-weight: bold;
        font-size: 14px;
        background: #f1e4d7;
        color: #654124;
    }

    .estado-pendiente {
        background: #fff0c2;
        color: #815200;
    }

    .estado-en_preparacion {
        background: #dceafb;
        color: #22578c;
    }

    .estado-disponible {
        background: #d5f0dd;
        color: #226d3c;
    }

    .estado-entregado {
        background: #e2e8e1;
        color: #35513b;
    }

    .estado-cancelado {
        background: #f9dddd;
        color: #982a2a;
    }

    .gestion-detalles {
        border-top: 1px solid #eadbcf;
        padding-top: 15px;
    }

    .gestion-item {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 9px 0;
    }

    .gestion-total {
        border-top: 1px solid #eadbcf;
        margin-top: 15px;
        padding-top: 15px;
        text-align: right;
        font-size: 20px;
        font-weight: bold;
        color: #3b2418;
    }

    .gestion-acciones {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 22px;
    }

    .gestion-acciones form {
        margin: 0;
    }

    .gestion-boton {
        background: #a65d2e;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 11px 16px;
        cursor: pointer;
        font-weight: bold;
    }

    .gestion-boton:hover {
        background: #874820;
    }

    .gestion-cancelar {
        background: #9e3030;
    }

    .gestion-cancelar:hover {
        background: #7d2424;
    }

    .gestion-sin-acciones {
        color: #76665d;
        font-size: 14px;
        margin-top: 18px;
    }

    .gestion-paginacion {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 25px;
    }
</style>

<section class="gestion-pedidos">

    <h1>Gestión de pedidos</h1>

    <p class="gestion-descripcion">
        Consultá los pedidos de CaféMR y actualizá sus estados.
    </p>

    @if(session('success'))
        <div class="mensaje-exito">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mensaje-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mensaje-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @php
        $nombresEstados = [
            'pendiente' => 'Pendiente',
            'en_preparacion' => 'En preparación',
            'disponible' => 'Disponible',
            'entregado' => 'Entregado',
            'cancelado' => 'Cancelado',
        ];
    @endphp

    <!-- FILTRO DE PEDIDOS -->
    <form
        action="{{ route('gestion.pedidos.index') }}"
        method="GET"
        class="gestion-filtro"
    >
        <div>
            <label for="estado">
                Filtrar por estado
            </label>

            <select name="estado" id="estado">
                <option value="todos" @selected($estado === 'todos')>
                    Todos los pedidos
                </option>

                @foreach($nombresEstados as $valor => $nombre)
                    <option
                        value="{{ $valor }}"
                        @selected($estado === $valor)
                    >
                        {{ $nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="gestion-boton">
            Filtrar
        </button>

        <a
            href="{{ route('gestion.pedidos.index') }}"
            class="boton-secundario"
        >
            Limpiar filtro
        </a>
    </form>

    <!-- LISTADO -->
    @forelse($pedidos as $pedido)

        <article class="gestion-tarjeta">

            <div class="gestion-encabezado">

                <div>
                    <div class="gestion-numero">
                        Pedido {{ $pedido->numero }}
                    </div>

                    <p class="gestion-dato">
                        Cliente:
                        {{ $pedido->usuario?->name ?? 'Usuario no disponible' }}
                    </p>

                    <p class="gestion-dato">
                        Fecha:
                        {{ $pedido->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                <span class="gestion-estado estado-{{ $pedido->estado }}">
                    {{ $nombresEstados[$pedido->estado] ?? $pedido->estado }}
                </span>

            </div>

            <!-- PRODUCTOS DEL PEDIDO -->
            <div class="gestion-detalles">

                <h3>Productos solicitados</h3>

                @foreach($pedido->items as $item)
                    <div class="gestion-item">

                        <span>
                            {{ $item->cantidad }} ×
                            {{ $item->nombre_producto }}
                        </span>

                        <span>
                            ${{ number_format($item->subtotal, 2, ',', '.') }}
                        </span>

                    </div>
                @endforeach

                <div class="gestion-total">
                    Total:
                    ${{ number_format($pedido->total, 2, ',', '.') }}
                </div>

            </div>

            <!-- ACCIONES SEGÚN ROL Y ESTADO -->
            @php
                $opciones = $acciones[$pedido->estado] ?? [];
            @endphp

            @if(count($opciones) > 0)

                <div class="gestion-acciones">

                    @foreach($opciones as $nuevoEstado)

                        <form
                            action="{{ route('gestion.pedidos.estado', $pedido) }}"
                            method="POST"
                            @if($nuevoEstado === 'cancelado')
                                onsubmit="return confirm('¿Seguro que querés cancelar este pedido?');"
                            @endif
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="estado"
                                value="{{ $nuevoEstado }}"
                            >

                            <button
                                type="submit"
                                class="gestion-boton {{ $nuevoEstado === 'cancelado' ? 'gestion-cancelar' : '' }}"
                            >
                                @if($nuevoEstado === 'en_preparacion')
                                    Enviar a preparación
                                @elseif($nuevoEstado === 'disponible')
                                    Marcar como disponible
                                @elseif($nuevoEstado === 'entregado')
                                    Marcar como entregado
                                @elseif($nuevoEstado === 'cancelado')
                                    Cancelar pedido
                                @endif
                            </button>

                        </form>

                    @endforeach

                </div>

            @else

                <p class="gestion-sin-acciones">
                    No hay acciones disponibles para este pedido
                    con tu rol actual.
                </p>

            @endif

        </article>

    @empty

        <div class="gestion-tarjeta">
            <h2>No hay pedidos para mostrar</h2>
            <p>
                Cuando los clientes realicen pedidos,
                aparecerán en esta sección.
            </p>
        </div>

    @endforelse

    <!-- PAGINACIÓN -->
    @if($pedidos->hasPages())

        <div class="gestion-paginacion">

            @if($pedidos->previousPageUrl())
                <a
                    href="{{ $pedidos->previousPageUrl() }}"
                    class="boton-secundario"
                >
                    Anterior
                </a>
            @endif

            <span>
                Página {{ $pedidos->currentPage() }}
                de {{ $pedidos->lastPage() }}
            </span>

            @if($pedidos->nextPageUrl())
                <a
                    href="{{ $pedidos->nextPageUrl() }}"
                    class="boton-secundario"
                >
                    Siguiente
                </a>
            @endif

        </div>

    @endif

</section>

@endsection
