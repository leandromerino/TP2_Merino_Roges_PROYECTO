@extends('layouts.app')

@section('content')

<style>
    .pagina-carrito {
        max-width: 1050px;
        margin: auto;
        padding: 40px 20px 70px;
    }

    .pagina-carrito h1 {
        margin-bottom: 12px;
    }

    .caja-carrito {
        background: white;
        border: 1px solid #dfc9b7;
        border-radius: 12px;
        padding: 24px;
        margin-top: 25px;
    }

    .tabla-carrito {
        width: 100%;
        border-collapse: collapse;
    }

    .tabla-carrito th,
    .tabla-carrito td {
        padding: 16px 10px;
        border-bottom: 1px solid #eadbcf;
        text-align: left;
    }

    .tabla-carrito th {
        color: #4a2c1a;
    }

    .cantidad-carrito {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .cantidad-carrito input {
        width: 65px;
        padding: 9px;
        border: 1px solid #d7bfae;
        border-radius: 6px;
    }

    .total-carrito {
        text-align: right;
        margin-top: 26px;
        font-size: 25px;
        font-weight: bold;
        color: #4a2c1a;
    }

    .acciones-carrito {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 22px;
    }

    .aviso-carrito {
        margin: 16px 0;
        color: #a32828;
    }

    .estado-horario {
        background: #f4e5d4;
        color: #654124;
        padding: 16px;
        border-radius: 9px;
        margin: 24px 0;
        font-weight: bold;
    }

    .estado-horario-abierto {
        background: #e0f1e4;
        color: #276438;
    }

    .carrito-cerrado {
        padding: 14px;
        background: #fff1df;
        border-radius: 8px;
        color: #80491e;
    }
</style>

<section class="pagina-carrito">

    <h1>Mi carrito</h1>

    <p>Revisá los productos antes de confirmar tu pedido.</p>

    <div class="estado-horario {{ $estadoHorario['abierto'] ? 'estado-horario-abierto' : '' }}">
        {{ $estadoHorario['mensaje'] }}
    </div>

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

    <div class="caja-carrito">

        @if(count($items) > 0)

            <div class="tabla-contenedor">

                <table class="tabla-carrito">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($items as $item)

                            <tr>
                                <td>
                                    {{ $item['producto']?->name ?? 'Producto eliminado' }}

                                    @if(!$item['disponible'])
                                        <p class="aviso-carrito">
                                            No disponible
                                        </p>
                                    @endif
                                </td>

                                <td>
                                    @if($item['disponible'])
                                        ${{ number_format($item['producto']->price, 2, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if($item['disponible'])

                                        <form
                                            action="{{ route('carrito.actualizar', $item['id']) }}"
                                            method="POST"
                                            class="cantidad-carrito"
                                        >
                                            @csrf
                                            @method('PUT')

                                            <input
                                                type="number"
                                                name="cantidad"
                                                value="{{ $item['cantidad'] }}"
                                                min="1"
                                                max="20"
                                                required
                                            >

                                            <button
                                                type="submit"
                                                class="boton-secundario"
                                            >
                                                Actualizar
                                            </button>
                                        </form>

                                    @else
                                        {{ $item['cantidad'] }}
                                    @endif
                                </td>

                                <td>
                                    @if($item['disponible'])
                                        ${{ number_format($item['subtotal'], 2, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <form
                                        action="{{ route('carrito.quitar', $item['id']) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="boton-eliminar"
                                        >
                                            Quitar
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>

            </div>

            <div class="total-carrito">
                Total: ${{ number_format($total, 2, ',', '.') }}
            </div>

            @if($hayNoDisponibles)
                <p class="aviso-carrito">
                    Quitá los productos no disponibles antes de confirmar.
                </p>
            @endif

            <div class="acciones-carrito">

                <a
                    href="{{ route('products.categories') }}"
                    class="boton-secundario"
                >
                    Seguir comprando
                </a>

                @if($estadoHorario['abierto'] && !$hayNoDisponibles)

                    <form
                        action="{{ route('pedidos.confirmar') }}"
                        method="POST"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="boton-principal"
                        >
                            Confirmar pedido
                        </button>
                    </form>

                @elseif(!$estadoHorario['abierto'])

                    <div class="carrito-cerrado">
                        Podés conservar tu carrito y confirmar el pedido
                        cuando la cafetería vuelva a abrir.
                    </div>

                @endif

            </div>

        @else

            <h2>Tu carrito está vacío</h2>

            <p>
                Todavía no agregaste productos a tu pedido.
            </p>

            <a
                href="{{ route('products.categories') }}"
                class="boton-principal"
            >
                Ir al menú
            </a>

        @endif

    </div>

</section>

@endsection
