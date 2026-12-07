
@extends('layouts.app')

@section('content')

<style>
    .usuario-editar {
        max-width: 800px;
        margin: 0 auto;
        padding: 40px 20px 70px;
    }

    .usuario-editar h1 {
        color: #3b2418;
        margin-bottom: 12px;
    }

    .usuario-editar-card {
        background: white;
        border: 1px solid #dfc9b7;
        border-radius: 12px;
        padding: 30px;
        margin-top: 25px;
    }

    .usuario-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .usuario-campo {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }

    .usuario-campo label {
        font-weight: bold;
        color: #3b2418;
    }

    .usuario-campo input,
    .usuario-campo select {
        padding: 12px;
        border: 1px solid #d7bfae;
        border-radius: 8px;
        font: inherit;
        background: white;
        width: 100%;
        box-sizing: border-box;
    }

    .usuario-campo input[readonly] {
        background: #f1ebe6;
        color: #67564c;
    }

    .usuario-error {
        color: #a32828;
        font-size: 13px;
    }

    .usuario-ayuda {
        color: #765e4d;
        font-size: 13px;
    }

    .usuario-botones {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 12px;
    }

    @media(max-width: 650px) {
        .usuario-grid {
            grid-template-columns: 1fr;
        }

        .usuario-editar-card {
            padding: 20px;
        }
    }
</style>

<section class="usuario-editar">

    <h1>Editar usuario</h1>

    <p>
        Modificá los datos y permisos del usuario seleccionado.
    </p>

    <div class="usuario-editar-card">

        <h2>{{ $usuario->name }}</h2>

        <p>
            Usuario #{{ $usuario->id }}
        </p>

        @if($errors->any())
            <div class="mensaje-error">
                Revisá los campos marcados antes de guardar.
            </div>
        @endif

        <form
            action="{{ route('admin.users.update', $usuario) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="usuario-campo">
                <label for="name">
                    Nombre y apellido
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $usuario->name) }}"
                    maxlength="255"
                    required
                >

                @error('name')
                    <span class="usuario-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="usuario-campo">
                <label for="email">
                    Correo electrónico
                </label>

                <input
                    type="email"
                    id="email"
                    value="{{ $usuario->email }}"
                    readonly
                >

                <small class="usuario-ayuda">
                    El correo se mantiene sin cambios para
                    conservar la verificación de la cuenta.
                </small>
            </div>

            <div class="usuario-grid">

                <div class="usuario-campo">
                    <label for="telefono">
                        Teléfono
                    </label>

                    <input
                        type="tel"
                        name="telefono"
                        id="telefono"
                        value="{{ old('telefono', $usuario->telefono) }}"
                        maxlength="30"
                        placeholder="Ej: 1123456789"
                    >

                    @error('telefono')
                        <span class="usuario-error">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="usuario-campo">
                    <label for="direccion">
                        Dirección
                    </label>

                    <input
                        type="text"
                        name="direccion"
                        id="direccion"
                        value="{{ old('direccion', $usuario->direccion) }}"
                        maxlength="255"
                        placeholder="Calle y número"
                    >

                    @error('direccion')
                        <span class="usuario-error">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

            </div>

            <div class="usuario-campo">
                <label for="rol">
                    Rol del usuario
                </label>

                <select name="rol" id="rol" required>

                    <option
                        value="cliente"
                        @selected(old('rol', $usuario->rol) === 'cliente')
                    >
                        Cliente
                    </option>

                    <option
                        value="cajero"
                        @selected(old('rol', $usuario->rol) === 'cajero')
                    >
                        Cajero
                    </option>

                    <option
                        value="cocinero"
                        @selected(old('rol', $usuario->rol) === 'cocinero')
                    >
                        Cocinero
                    </option>

                    <option
                        value="admin"
                        @selected(old('rol', $usuario->rol) === 'admin')
                    >
                        Administrador
                    </option>

                </select>

                @if(auth()->id() === $usuario->id)
                    <small class="usuario-ayuda">
                        No podés modificar tu propio rol.
                    </small>
                @endif

                @error('rol')
                    <span class="usuario-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="usuario-botones">

                <button
                    type="submit"
                    class="boton-principal"
                >
                    Guardar cambios
                </button>

                <a
                    href="{{ route('admin.users.index') }}"
                    class="boton-secundario"
                >
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</section>

@endsection
