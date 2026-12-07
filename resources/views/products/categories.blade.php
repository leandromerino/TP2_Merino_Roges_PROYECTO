
@extends('layouts.app')

@section('content')

<style>
    .categorias-pagina {
        max-width: 1150px;
        margin: 0 auto;
        padding: 45px 20px 75px;
    }

    .categorias-encabezado {
        text-align: center;
        margin-bottom: 35px;
    }

    .categorias-encabezado h1 {
        color: #342015;
        font-size: 36px;
        margin-bottom: 12px;
    }

    .categorias-encabezado p {
        color: #70594b;
    }

    .categorias-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
    }

    .categoria-tarjeta {
        background: #fff;
        border: 1px solid #e2cbbb;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 16px rgba(59, 36, 24, .06);
        transition: transform .2s ease;
    }

    .categoria-tarjeta:hover {
        transform: translateY(-5px);
    }

    .categoria-foto {
        width: 100%;
        height: 250px;
        object-fit: cover;
        display: block;
        background: #dfc8b5;
    }

    .categoria-contenido {
        padding: 25px;
    }

    .categoria-contenido h2 {
        margin: 0 0 12px;
        color: #342015;
        font-size: 25px;
    }

    .categoria-contenido p {
        color: #6d5647;
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .categoria-cantidad {
        display: block;
        font-size: 13px;
        color: #8a6a55;
        margin-bottom: 22px;
    }

    .categoria-enlace {
        display: inline-block;
        background: #a65d2e;
        color: #fff;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
    }

    .categoria-enlace:hover {
        background: #874820;
    }

    @media (max-width: 700px) {
        .categorias-grid {
            grid-template-columns: 1fr;
        }

        .categoria-foto {
            height: 220px;
        }
    }
</style>

<section class="categorias-pagina">

    <div class="categorias-encabezado">

        <h1>Nuestro menú</h1>

        <p>
            Explorá nuestras categorías
            y encontrá algo que te guste.
        </p>

    </div>

    <div class="categorias-grid">

        @forelse($categories as $category)

            @php
                $nombre = \Illuminate\Support\Str::lower($category->name);

                if (
                    \Illuminate\Support\Str::contains(
                        $nombre,
                        ['helado', 'frío', 'frio']
                    )
                ) {
                    $imagen = 'categoria_helado.jpg.avif';

                } elseif (
                    \Illuminate\Support\Str::contains(
                        $nombre,
                        ['bakery', 'dulce', 'pastelería', 'panadería']
                    )
                ) {
                    $imagen = 'categoria_bakery.jpg.avif';

                } elseif (
                    \Illuminate\Support\Str::contains(
                        $nombre,
                        ['sánguche', 'sanguche', 'sandwich', 'preparado']
                    )
                ) {
                    $imagen = 'categoria_sanguches.jpg.avif';

                } else {
                    $imagen = 'categoria_caliente.jpg.avif';
                }
            @endphp

            <article class="categoria-tarjeta">

                <a href="{{ route('products.index', $category) }}">

                    <img
                        src="{{ asset('img/' . $imagen) }}"
                        alt="{{ $category->name }}"
                        class="categoria-foto"
                        loading="lazy"
                    >

                </a>

                <div class="categoria-contenido">

                    <h2>{{ $category->name }}</h2>

                    <p>
                        {{ $category->description }}
                    </p>

                    <span class="categoria-cantidad">
                        {{ $category->products_count }}
                        productos disponibles
                    </span>

                    <a
                        href="{{ route('products.index', $category) }}"
                        class="categoria-enlace"
                    >
                        Ver productos
                    </a>

                </div>

            </article>

        @empty

            <p>
                Todavía no tenemos categorías disponibles.
            </p>

        @endforelse

    </div>

</section>

@endsection
