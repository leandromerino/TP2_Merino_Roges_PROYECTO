
@extends('layouts.app')

@section('content')

<style>
    .pagina-pedidos {
        max-width: 1050px;
        margin: auto;
        padding: 40px 20px 70px;
    }

    .tarjeta-pedido {
        background: white;
        border: 1px solid #dfc9b7;
        border-radius: 12px;
        padding: 25px;
        margin: 22px 0;
    }

    .cabecera-pedido {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .numero-pedido {
        color: #4a2c1a;
        font-size: 23px;
        font-weight: bold;
    }

    .estado-pedido {
        background: #f4e5d4;
        color: #7f481f;
        border-radius: 6px;
        padding: 8px 12px;
        display: inline-block;
        font-weight: bold;
    }

    .detalle-pedido {
        width: 100%;
        border-collapse: collapse;
    }

    .detalle-pedido th,
    .detalle-pedido td {
        text-align: left;
        border-bottom: 1px solid #eadbcf;
        padding: 12px;
    }

    .total-pedido {
        text-align: right;
        font-weight: bold;
        font-size: 20px;
        margin-top: 20px;
    }

    .paginacion-pedidos {
        display: flex;
        gap: 16px;
        align-items: center;
        justify-content: center;
        margin-top: 24px;
    }
</style>

<section class="pagina-pedidos">

    <h1>Mis pedidos</h1>

    <p>
        Consultá tus pedidos realizados en CaféMR.
    </p>

    @if(session('success'))
        <div class="mensaje-exito">
            {{ session('success') }}
        </div>
    @endif

    @forelse($pedidos as $pedido)

        <article class="tarjeta-pedido">

            <div class="cabecera-pedido">

                <div>
                    <span class="numero-pedido">
                        Pedido {{ $pedido->numero }}
                    </span>

                    <p>
                        {{ $pedido->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                <div>
                    <span class="estado-pedido">
                        {{ ucfirst($pedido->estado) }}
                    </span>
                </div>

            </div>

            <div class="tabla-contenedor">

                <table class="detalle-pedido">

                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pedido->items as $item)

                            <tr>
                                <td>{{ $item->nombre_producto }}</td>

                                <td>{{ $item->cantidad }}</td>

                                <td>
                                    ${{ number_format($item->precio_unitario, 2, ',', '.') }}
                                </td>

                                <td>
                                    ${{ number_format($item->subtotal, 2, ',', '.') }}
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>

            </div>

            <div class="total-pedido">
                Total: ${{ number_format($pedido->total, 2, ',', '.') }}
            </div>

        </article>

    @empty

        <div class="tarjeta-pedido">
            <h2>Todavía no realizaste pedidos</h2>

            <p>Visitá nuestro menú para elegir algo rico.</p>

            <a
                href="{{ route('products.categories') }}"
                class="boton-principal"
            >
                Ver menú
            </a>
        </div>

    @endforelse

    @if($pedidos->hasPages())
        <div class="paginacion-pedidos">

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
