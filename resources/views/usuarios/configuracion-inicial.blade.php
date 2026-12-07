
@extends('layouts.app')

@section('content')

<section class="admin-section">
    <div class="admin-header">
        <h1>Configuración inicial de CaféMR</h1>
        <p>Activar la primera cuenta administradora.</p>
    </div>

    <div class="formulario-contenedor">
        <div class="admin-card">

            <p>
                Esta pantalla solo está disponible durante
                la configuración inicial del proyecto.
            </p>

            <form
                action="{{ route('configuracion.inicial.guardar') }}"
                method="POST"
                class="formulario"
            >
                @csrf

                <div class="campo-formulario">
                    <label for="clave">
                        Clave de configuración
                    </label>

                    <input
                        type="password"
                        name="clave"
                        id="clave"
                        required
                        autocomplete="off"
                        placeholder="Ingresá tu clave privada"
                    >

                    @error('clave')
                        <p class="mensaje-error">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="formulario-acciones">
                    <button
                        type="submit"
                        class="boton-principal"
                    >
                        Activar administrador
                    </button>
                </div>
            </form>

        </div>
    </div>
</section>

@endsection
