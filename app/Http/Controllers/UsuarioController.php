<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    // CONFIGURACIÓN DEL PRIMER ADMINISTRADOR

    private function verificarConfiguracionInicial(): void
    {
        abort_unless(
            app()->environment('local'),
            403,
            'La configuración inicial solo está disponible en el entorno local.'
        );

        abort_if(
            User::where('rol', 'admin')->exists(),
            403,
            'Ya existe un administrador.'
        );

        $clave = config('cafemr.clave_inicial');

        abort_unless(
            is_string($clave) && strlen(trim($clave)) >= 20,
            503,
            'Falta configurar la clave inicial de CaféMR.'
        );
    }

    public function configuracionInicial()
    {
        $this->verificarConfiguracionInicial();

        return view('usuarios.configuracion-inicial');
    }

    public function crearPrimerAdministrador(Request $request)
    {
        $this->verificarConfiguracionInicial();

        $datos = $request->validate([
            'clave' => ['required', 'string'],
        ]);

        $clave = config('cafemr.clave_inicial');

        if (!hash_equals($clave, $datos['clave'])) {
            return back()->withErrors([
                'clave' => 'La clave ingresada es incorrecta.',
            ]);
        }

        $usuario = $request->user();

        $usuario->forceFill([
            'rol' => 'admin',
        ])->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Tu cuenta ahora es administradora.');
    }

    // ADMINISTRACIÓN DE USUARIOS

    public function index(Request $request)
    {
        $datos = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'rol' => [
                'nullable',
                Rule::in([
                    'todos',
                    'admin',
                    'cajero',
                    'cocinero',
                    'cliente',
                ]),
            ],
        ]);

        $buscar = trim($datos['buscar'] ?? '');
        $rol = $datos['rol'] ?? 'todos';

        $consulta = User::query();

        if ($buscar !== '') {
            $consulta->where(function ($query) use ($buscar) {
                $query->where('name', 'like', '%' . $buscar . '%')
                    ->orWhere('email', 'like', '%' . $buscar . '%')
                    ->orWhere('telefono', 'like', '%' . $buscar . '%');
            });
        }

        if ($rol !== 'todos') {
            $consulta->where('rol', $rol);
        }

        $usuarios = $consulta
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('usuarios.index', compact(
            'usuarios',
            'buscar',
            'rol'
        ));
    }

    // FORMULARIO PARA EDITAR UN USUARIO

    public function edit(User $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    // GUARDAR MODIFICACIONES

    public function update(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'rol' => [
                'required',
                Rule::in([
                    'admin',
                    'cajero',
                    'cocinero',
                    'cliente',
                ]),
            ],
        ]);

        // Impedir que un administrador cambie su propio rol
        if (
            $usuario->id === $request->user()->id
            && $datos['rol'] !== $usuario->rol
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'rol' => 'No podés cambiar tu propio rol.',
                ]);
        }

        // Mantener al menos un administrador
        if (
            $usuario->rol === 'admin'
            && $datos['rol'] !== 'admin'
            && User::where('rol', 'admin')->count() <= 1
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'rol' => 'Debe existir al menos un administrador.',
                ]);
        }

        $usuario->forceFill($datos)->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }
}
