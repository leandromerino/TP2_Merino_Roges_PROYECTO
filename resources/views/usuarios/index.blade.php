
@extends('layouts.app')

@section('content')

<style>
    .usuarios-filtros {
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        gap: 15px;
        margin-bottom: 25px;
    }

    .usuarios-campo {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .usuarios-campo label {
        font-weight: bold;
        color: #3b2418;
    }

    .usuarios-campo input,
    .usuarios-campo select {
        padding: 11px;
        border: 1px solid #d7bfae;
        border-radius: 7px;
        background: white;
        font: inherit;
        min-width: 180px;
    }

    .usuarios-boton {
        background: #a65d2e;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 12px 18px;
        font-weight: bold;
        cursor: pointer;
    }

    .usuarios-boton:hover {
        background: #874820;
    }

    .usuarios-rol {
        display: inline-block;
        border-radius: 6px;
        background: #f4e5d4;
        color: #6c4129;
        padding: 7px 10px;
        font-weight: bold;
        font-size: 13px;
    }

    .usuarios-acciones {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .usuarios-paginacion {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 25px;
    }
</style>

<section class="admin-section">

    <div class="admin-header">
        <h1>Administración de usuarios</h1>

        <p>
            Consultá los usuarios registrados y administrá sus datos y permisos.
        </p>
    </div>

    @if(session('success'))
        <div class="mensaje-exito">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-card">

        <h2>Buscar usuarios</h2>

        <form
            action="{{ route('admin.users.index') }}"
            method="GET"
            class="usuarios-filtros"
        >

            <div class="usuarios-campo">
                <label for="buscar">
                    Nombre, email o teléfono
                </label>

                <input
                    type="text"
                    name="buscar"
                    id="buscar"
                    value="{{ $buscar }}"
                    placeholder="Buscar usuario..."
                    maxlength="100"
                >
            </div>

            <div class="usuarios-campo">
                <label for="rol">
                    Filtrar por rol
                </label>

                <select name="rol" id="rol">

                    <option value="todos" @selected($rol === 'todos')>
                        Todos los roles
                    </option>

                    <option value="admin" @selected($rol === 'admin')>
                        Administrador
                    </option>

                    <option value="cajero" @selected($rol === 'cajero')>
                        Cajero
                    </option>

                    <option value="cocinero" @selected($rol === 'cocinero')>
                        Cocinero
                    </option>

                    <option value="cliente" @selected($rol === 'cliente')>
                        Cliente
                    </option>

                </select>
            </div>

            <button type="submit" class="usuarios-boton">
                Buscar
            </button>

            <a
                href="{{ route('admin.users.index') }}"
                class="boton-secundario"
            >
                Limpiar
            </a>

        </form>

        <div class="tabla-contenedor">

            <table class="tabla-admin">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($usuarios as $usuario)

                        <tr>
                            <td>{{ $usuario->id }}</td>

                            <td>{{ $usuario->name }}</td>

                            <td>{{ $usuario->email }}</td>

                            <td>{{ $usuario->telefono ?? '-' }}</td>

                            <td>{{ $usuario->direccion ?? '-' }}</td>

                            <td>
                                <span class="usuarios-rol">
                                    {{ ucfirst($usuario->rol) }}
                                </span>
                            </td>

                            <td>
                                <div class="usuarios-acciones">

                                    <a
                                        href="{{ route('admin.users.edit', $usuario) }}"
                                        class="boton-secundario"
                                    >
                                        Editar
                                    </a>

                                    @if(auth()->id() === $usuario->id)
                                        <small>Tu cuenta</small>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                No se encontraron usuarios.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="usuarios-paginacion">

            @if($usuarios->previousPageUrl())
                <a
                    href="{{ $usuarios->previousPageUrl() }}"
                    class="boton-secundario"
                >
                    Anterior
                </a>
            @endif

            <span>
                Página {{ $usuarios->currentPage() }}
                de {{ $usuarios->lastPage() }}
            </span>

            @if($usuarios->nextPageUrl())
                <a
                    href="{{ $usuarios->nextPageUrl() }}"
                    class="boton-secundario"
                >
                    Siguiente
                </a>
            @endif

        </div>

    </div>

</section>

@endsection
