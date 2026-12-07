
@extends('layouts.app')

@section('content')

<style>
    .panel-separador {
        margin-top: 35px;
    }

    .panel-descripcion {
        margin: 12px 0 22px;
        color: #634c3f;
    }

    .panel-bloque {
        margin-bottom: 28px;
    }

    .panel-formulario {
        background: #faf7f3;
        border: 1px solid #e2ccba;
        border-radius: 10px;
        padding: 22px;
        margin-top: 16px;
    }

    .panel-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .panel-campo {
        display: flex;
        flex-direction: column;
        gap: 7px;
        margin-bottom: 15px;
    }

    .panel-campo label {
        font-weight: bold;
        color: #392318;
    }

    .panel-campo input,
    .panel-campo select,
    .panel-campo textarea {
        width: 100%;
        padding: 11px;
        border: 1px solid #d7bfae;
        border-radius: 7px;
        background: white;
        font: inherit;
    }

    .panel-campo textarea {
        min-height: 90px;
        resize: vertical;
    }

    .panel-checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 8px 0 20px;
    }

    .panel-checkbox input {
        width: auto;
    }

    .panel-acciones {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .panel-detalles summary {
        cursor: pointer;
        list-style: none;
        display: inline-block;
    }

    .panel-detalles summary::-webkit-details-marker {
        display: none;
    }

    .panel-imagen {
        width: 75px;
        height: 65px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e2ccba;
    }

    .panel-sin-imagen {
        font-size: 12px;
        color: #777;
    }

    .panel-disponible {
        color: #24723a;
        font-weight: bold;
    }

    .panel-no-disponible {
        color: #a32828;
        font-weight: bold;
    }

    .panel-paginacion {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 24px;
    }

    .panel-error {
        color: #a32828;
        font-size: 13px;
    }

    .panel-tabla td {
        vertical-align: middle;
    }

    .panel-tabla .panel-formulario {
        min-width: 300px;
    }

    @media(max-width: 700px) {
        .panel-grid {
            grid-template-columns: 1fr;
        }

        .panel-formulario {
            padding: 14px;
        }
    }
</style>

<section class="admin-section">

    <div class="admin-header">
        <h1>Panel de administración</h1>
        <p>Gestioná las categorías y productos de CaféMR.</p>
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
            <strong>Revisá los datos ingresados:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- GESTIÓN DE CATEGORÍAS -->
    <div class="admin-card panel-bloque" id="categorias">

        <h2>Gestión de categorías</h2>

        <p class="panel-descripcion">
            Creá, editá o eliminá las categorías del menú.
        </p>

        <div style="margin-bottom: 24px;">
            <a
                href="{{ route('admin.categories.create') }}"
                class="boton-principal"
            >
                + Nueva categoría
            </a>
        </div>

        <div class="tabla-contenedor">
            <table class="tabla-admin panel-tabla">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Categoría</th>
                        <th>Descripción</th>
                        <th>Productos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td>{{ $category->products_count }}</td>

                            <td>
                                <div class="acciones-tabla">
                                    <a
                                        href="{{ route('admin.categories.edit', $category) }}"
                                        class="boton-secundario"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Eliminar esta categoría?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="boton-eliminar"
                                        >
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                No hay categorías registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="panel-paginacion">
            @if($categories->previousPageUrl())
                <a
                    href="{{ $categories->previousPageUrl() }}#categorias"
                    class="boton-secundario"
                >
                    Anterior
                </a>
            @endif

            <span>
                Página {{ $categories->currentPage() }}
                de {{ $categories->lastPage() }}
            </span>

            @if($categories->nextPageUrl())
                <a
                    href="{{ $categories->nextPageUrl() }}#categorias"
                    class="boton-secundario"
                >
                    Siguiente
                </a>
            @endif
        </div>

    </div>

    <!-- GESTIÓN DE PRODUCTOS -->
    <div class="admin-card panel-separador" id="productos">

        <h2>Gestión de productos</h2>

        <p class="panel-descripcion">
            Agregá productos, modificá sus precios, cambiá las imágenes
            y controlá cuáles aparecen en el menú.
        </p>

        <!-- AGREGAR PRODUCTO -->
        <details
            class="panel-detalles"
            id="nuevo-producto"
            @if(old('_form') === 'crear_producto') open @endif
        >
            <summary class="boton-principal">
                + Agregar producto
            </summary>

            <form
                action="{{ route('admin.products.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="panel-formulario"
            >
                @csrf

                <input
                    type="hidden"
                    name="_form"
                    value="crear_producto"
                >

                <h3>Nuevo producto</h3>

                <div class="panel-grid">

                    <div class="panel-campo">
                        <label for="nuevo-nombre">
                            Nombre del producto
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="nuevo-nombre"
                            value="{{ old('_form') === 'crear_producto' ? old('name') : '' }}"
                            required
                            maxlength="255"
                        >
                    </div>

                    <div class="panel-campo">
                        <label for="nueva-categoria">
                            Categoría
                        </label>

                        <select
                            name="category_id"
                            id="nueva-categoria"
                            required
                        >
                            <option value="">
                                Seleccionar categoría
                            </option>

                            @foreach($categoriesForProducts as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(
                                        old('_form') === 'crear_producto'
                                        && old('category_id') == $category->id
                                    )
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="panel-campo">
                        <label for="nuevo-precio">
                            Precio ($)
                        </label>

                        <input
                            type="number"
                            name="price"
                            id="nuevo-precio"
                            min="0"
                            step="0.01"
                            value="{{ old('_form') === 'crear_producto' ? old('price') : '' }}"
                            required
                        >
                    </div>

                    <div class="panel-campo">
                        <label for="nueva-imagen">
                            Imagen del producto
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="nueva-imagen"
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                    </div>
                </div>

                <div class="panel-campo">
                    <label for="nueva-descripcion">
                        Descripción
                    </label>

                    <textarea
                        name="description"
                        id="nueva-descripcion"
                        maxlength="2000"
                    >{{ old('_form') === 'crear_producto' ? old('description') : '' }}</textarea>
                </div>

                <div class="panel-checkbox">
                    <input
                        type="hidden"
                        name="available"
                        value="0"
                    >

                    <input
                        type="checkbox"
                        name="available"
                        id="nuevo-disponible"
                        value="1"
                        @checked(
                            old('_form') !== 'crear_producto'
                            || old('available') == '1'
                        )
                    >

                    <label for="nuevo-disponible">
                        Disponible en el menú
                    </label>
                </div>

                <button type="submit" class="boton-principal">
                    Guardar producto
                </button>

            </form>
        </details>

        <!-- LISTADO DE PRODUCTOS -->
        <div class="tabla-contenedor" style="margin-top: 28px;">

            <table class="tabla-admin panel-tabla">

                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Disponible</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr id="producto-{{ $product->id }}">

                            <td>
                                @if(
                                    $product->image
                                    && is_file(public_path('img/' . $product->image))
                                )
                                    <img
                                        src="{{ asset('img/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="panel-imagen"
                                    >
                                @else
                                    <span class="panel-sin-imagen">
                                        Sin imagen
                                    </span>
                                @endif
                            </td>

                            <td>{{ $product->name }}</td>

                            <td>
                                {{ $product->category?->name ?? '-' }}
                            </td>

                            <td>
                                ${{ number_format($product->price, 2, ',', '.') }}
                            </td>

                            <td>
                                @if($product->available)
                                    <span class="panel-disponible">
                                        Sí
                                    </span>
                                @else
                                    <span class="panel-no-disponible">
                                        No
                                    </span>
                                @endif
                            </td>

                            <td>
                                @php
                                    $edicionFallida =
                                        (string) old('_producto_id')
                                        === (string) $product->id;
                                @endphp

                                <div class="panel-acciones">

                                    <!-- EDITAR PRODUCTO -->
                                    <details
                                        class="panel-detalles"
                                        @if($edicionFallida) open @endif
                                    >
                                        <summary class="boton-secundario">
                                            Editar
                                        </summary>

                                        <form
                                            action="{{ route('admin.products.update', $product) }}"
                                            method="POST"
                                            enctype="multipart/form-data"
                                            class="panel-formulario"
                                        >
                                            @csrf
                                            @method('PUT')

                                            <input
                                                type="hidden"
                                                name="_producto_id"
                                                value="{{ $product->id }}"
                                            >

                                            <h3>Editar producto</h3>

                                            <div class="panel-campo">
                                                <label>
                                                    Nombre
                                                </label>

                                                <input
                                                    type="text"
                                                    name="name"
                                                    value="{{ $edicionFallida ? old('name') : $product->name }}"
                                                    required
                                                    maxlength="255"
                                                >
                                            </div>

                                            <div class="panel-campo">
                                                <label>
                                                    Categoría
                                                </label>

                                                <select
                                                    name="category_id"
                                                    required
                                                >
                                                    @foreach($categoriesForProducts as $category)
                                                        <option
                                                            value="{{ $category->id }}"
                                                            @selected(
                                                                ($edicionFallida
                                                                    ? old('category_id')
                                                                    : $product->category_id
                                                                ) == $category->id
                                                            )
                                                        >
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="panel-campo">
                                                <label>
                                                    Precio ($)
                                                </label>

                                                <input
                                                    type="number"
                                                    name="price"
                                                    min="0"
                                                    step="0.01"
                                                    value="{{ $edicionFallida ? old('price') : $product->price }}"
                                                    required
                                                >
                                            </div>

                                            <div class="panel-campo">
                                                <label>
                                                    Descripción
                                                </label>

                                                <textarea
                                                    name="description"
                                                    maxlength="2000"
                                                >{{ $edicionFallida ? old('description') : $product->description }}</textarea>
                                            </div>

                                            <div class="panel-campo">
                                                <label>
                                                    Cambiar imagen
                                                </label>

                                                <input
                                                    type="file"
                                                    name="image"
                                                    accept=".jpg,.jpeg,.png,.webp"
                                                >

                                                <small>
                                                    Dejá este campo vacío para
                                                    conservar la imagen actual.
                                                </small>
                                            </div>

                                            <div class="panel-checkbox">
                                                <input
                                                    type="hidden"
                                                    name="available"
                                                    value="0"
                                                >

                                                <input
                                                    type="checkbox"
                                                    name="available"
                                                    id="disponible-{{ $product->id }}"
                                                    value="1"
                                                    @checked(
                                                        $edicionFallida
                                                            ? old('available') == '1'
                                                            : $product->available
                                                    )
                                                >

                                                <label for="disponible-{{ $product->id }}">
                                                    Disponible en el menú
                                                </label>
                                            </div>

                                            <button
                                                type="submit"
                                                class="boton-principal"
                                            >
                                                Guardar cambios
                                            </button>

                                        </form>
                                    </details>

                                    <!-- ELIMINAR PRODUCTO -->
                                    <form
                                        action="{{ route('admin.products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Seguro que querés eliminar este producto?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="boton-eliminar"
                                        >
                                            Eliminar
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                Todavía no hay productos cargados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <!-- PAGINACIÓN DE PRODUCTOS -->
        <div class="panel-paginacion">

            @if($products->previousPageUrl())
                <a
                    href="{{ $products->previousPageUrl() }}#productos"
                    class="boton-secundario"
                >
                    Anterior
                </a>
            @endif

            <span>
                Página {{ $products->currentPage() }}
                de {{ $products->lastPage() }}
            </span>

            @if($products->nextPageUrl())
                <a
                    href="{{ $products->nextPageUrl() }}#productos"
                    class="boton-secundario"
                >
                    Siguiente
                </a>
            @endif

        </div>

    </div>

</section>

@endsection
