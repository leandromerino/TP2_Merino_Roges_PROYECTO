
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
                Bienvenido nuevamente
            </span>

            <h2>
                Tu café favorito te está esperando.
            </h2>

            <p>
                Iniciá sesión para hacer tus pedidos,
                consultar su estado y disfrutar de
                nuestra cafetería.
            </p>

        </div>

        <div class="auth-formulario-contenedor">

            <h1 class="auth-titulo">
                Iniciar sesión
            </h1>

            <p class="auth-descripcion">
                Ingresá con tu correo electrónico y contraseña.
            </p>

            @if(session('status'))
                <div class="auth-alerta auth-alerta-exito">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="auth-alerta auth-alerta-error">
                    No pudimos iniciar sesión. Revisá los datos ingresados.
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('login.store') }}"
                class="auth-formulario"
            >
                @csrf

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
                        required
                        autofocus
                    >

                    @error('email')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-campo">
                    <label for="password">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Ingresá tu contraseña"
                        autocomplete="current-password"
                        required
                    >

                    @error('password')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-opciones">

                    <label class="auth-recordarme">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                        >
                        Recordarme
                    </label>

                    @if(Route::has('password.request'))
                        <a
                            href="{{ route('password.request') }}"
                            class="auth-enlace"
                        >
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif

                </div>

                <button type="submit" class="auth-boton">
                    Iniciar sesión
                </button>

            </form>

            <div class="auth-pie-formulario">
                ¿Todavía no tenés cuenta?

                <a href="{{ route('register') }}" class="auth-enlace">
                    Registrarte
                </a>
            </div>

        </div>

    </div>

</section>

@endsection
