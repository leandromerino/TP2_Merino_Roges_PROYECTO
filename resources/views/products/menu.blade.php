
@extends('layouts.app')

@section('content')

<style>
    .productos-pagina {
        max-width: 1150px;
        margin: 0 auto;
        padding: 40px 20px 75px;
    }

    .productos-volver {
        display: inline-block;
        color: #a65d2e;
        text-decoration: none;
        font-weight: bold;
        margin-bottom: 25px;
    }

    .productos-volver:hover {
        text-decoration: underline;
    }

    .productos-pagina h1 {
        color: #342015;
        font-size: 36px;
        margin: 0 0 12px;
    }

    .productos-descripcion {
        color: #70594b;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    .productos-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
    }

    .producto-card {
        display: flex;
        flex-direction: column;
        background: white;
        border: 1px solid #e2cbbb;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(59, 36, 24, 0.05);
    }

    .producto-foto {
        width: 100%;
        height: 240px;
        object-fit: cover;
        display: block;
        background: #e0c6b0;
    }

    .producto-info {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 23px;
    }

    .producto-info h2 {
        color: #342015;
        font-size: 21px;
        margin: 0 0 12px;
    }

    .producto-descripcion {
        color: #70594b;
        line-height: 1.6;
        margin: 0 0 18px;
    }

    .producto-precio {
        display: block;
        color: #a65d2e;
        font-size: 24px;
        font-weight: bold;
        margin-top: auto;
        margin-bottom: 20px;
    }

    .producto-formulario {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .producto-formulario label {
        color: #342015;
        font-weight: bold;
        font-size: 14px;
    }

    .producto-formulario input {
        width: 85px;
        padding: 10px;
        border: 1px solid #d7bfae;
        border-radius: 7px;
        font: inherit;
    }

    .producto-boton {
        display: inline-block;
        padding: 12px 18px;
        background: #a65d2e;
        color: white;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        font: inherit;
        font-weight: bold;
        cursor: pointer;
    }

    .producto-boton:hover {
        background: #874820;
    }

    .producto-aviso {
        color: #765f51;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .productos-paginacion {
        margin-top: 30px;
    }

    @media (max-width: 900px) {
        .productos-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .productos-grid {
            grid-template-columns: 1fr;
        }

        .productos-pagina h1 {
            font-size: 30px;
        }

        .producto-foto {
            height: 230px;
        }
    }
</style>

<section class="productos-pagina">

    <a
        href="{{ route('products.categories') }}"
        class="productos-volver"
    >
        ← Volver al menú
    </a>

    <h1>{{ $category->name }}</h1>

    <p class="productos-descripcion">
        {{ $category->description }}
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

    <div class="productos-grid">

        @forelse($products as $product)

            <article class="producto-card">

                <!-- IMAGEN INDIVIDUAL -->
                <img
                    src="{{ $product->imageUrl() }}"
                    alt="{{ $product->name }}"
                    class="producto-foto"
                    loading="lazy"
                >

                <div class="producto-info">

                    <h2>{{ $product->name }}</h2>

                    <p class="producto-descripcion">
                        {{ $product->description }}
                    </p>

                    <span class="producto-precio">
                        ${{ number_format((float) $product->price, 2, ',', '.') }}
                    </span>

                    <!-- VISITANTES SIN SESIÓN -->
                    @guest

                        <p class="producto-aviso">
                            Iniciá sesión para realizar pedidos.
                        </p>

                        <a
                            href="{{ route('login') }}"
                            class="producto-boton"
                        >
                            Iniciar sesión
                        </a>

                    @endguest

                    <!-- USUARIOS CON SESIÓN -->
                    @auth

                        @if(auth()->user()->esCliente())

                            <form
                                action="{{ route('carrito.agregar') }}"
                                method="POST"
                                class="producto-formulario"
                            >
                                @csrf

                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="{{ $product->id }}"
                                >

                                <label for="cantidad-{{ $product->id }}">
                                    Cantidad
                                </label>

                                <input
                                    type="number"
                                    name="cantidad"
                                    id="cantidad-{{ $product->id }}"
                                    value="1"
                                    min="1"
                                    max="20"
                                    required
                                >

                                <button
                                    type="submit"
                                    class="producto-boton"
                                >
                                    Agregar al carrito
                                </button>

                            </form>

                        @else

                            <p class="producto-aviso">
                                Los pedidos se realizan desde cuentas de clientes.
                            </p>

                        @endif

                    @endauth

                </div>

            </article>

        @empty

            <p>
                No hay productos disponibles en esta categoría.
            </p>

        @endforelse

    </div>

    @if(method_exists($products, 'links'))
        <div class="productos-paginacion">
            {{ $products->links() }}
        </div>
    @endif

</section>

@endsection
