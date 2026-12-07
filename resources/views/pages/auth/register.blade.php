
@extends('layouts.app')

@section('content')

<section class="auth-pagina">

    <a href="{{ route('home') }}" class="auth-volver">
        ← Volver a CaféMR
    </a>

    <div class="auth-contenedor">

        <div class="auth-presentacion">

            <div class="auth-logo">
                CaféMR
            </div>

            <span class="auth-etiqueta">
                Tu cafetería online
            </span>

            <h2>
                Tu próximo café empieza acá.
            </h2>

            <p>
                Creá tu cuenta para explorar nuestro menú,
                elegir tus productos favoritos y realizar
                pedidos de manera sencilla.
            </p>

        </div>

        <div class="auth-formulario-contenedor">

            <h1 class="auth-titulo">
                Crear cuenta
            </h1>

            <p class="auth-descripcion">
                Completá tus datos para registrarte en CaféMR.
            </p>

            @if($errors->any())
                <div class="auth-alerta auth-alerta-error">
                    Revisá los datos ingresados e intentá nuevamente.
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('register.store') }}"
                class="auth-formulario"
            >
                @csrf

                <div class="auth-campo">
                    <label for="name">
                        Nombre y apellido
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        placeholder="Ingresá tu nombre y apellido"
                        autocomplete="name"
                        maxlength="255"
                        required
                        autofocus
                    >

                    @error('name')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-campo">
                    <label for="email">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        placeholder="ejemplo@gmail.com"
                        autocomplete="email"
                        maxlength="255"
                        required
                    >

                    @error('email')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-fila">

                    <div class="auth-campo">
                        <label for="telefono">
                            Teléfono
                        </label>

                        <input
                            type="tel"
                            name="telefono"
                            id="telefono"
                            value="{{ old('telefono') }}"
                            placeholder="1123456789"
                            autocomplete="tel"
                            maxlength="30"
                            required
                        >

                        @error('telefono')
                            <p class="auth-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-campo">
                        <label for="direccion">
                            Dirección
                        </label>

                        <input
                            type="text"
                            name="direccion"
                            id="direccion"
                            value="{{ old('direccion') }}"
                            placeholder="Calle y número"
                            autocomplete="street-address"
                            maxlength="255"
                            required
                        >

                        @error('direccion')
                            <p class="auth-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="auth-fila">

                    <div class="auth-campo">
                        <label for="password">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Ingresá una contraseña"
                            autocomplete="new-password"
                            required
                        >

                        @error('password')
                            <p class="auth-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-campo">
                        <label for="password_confirmation">
                            Confirmar contraseña
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            placeholder="Repetí la contraseña"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                </div>

                <button type="submit" class="auth-boton">
                    Crear cuenta
                </button>

            </form>

            <div class="auth-pie-formulario">
                ¿Ya tenés una cuenta?

                <a href="{{ route('login') }}" class="auth-enlace">
                    Iniciar sesión
                </a>
            </div>

        </div>

    </div>

</section>

@endsection
