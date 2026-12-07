<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validar y registrar un nuevo cliente de CafeMR.
     *
     * @param array<string, mixed> $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'telefono' => ['required', 'string', 'max:30'],
            'direccion' => ['required', 'string', 'max:255'],
            'password' => $this->passwordRules(),
        ], [
            'name.required' => 'El nombre y apellido son obligatorios.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresá un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'direccion.required' => 'La dirección es obligatoria.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ])->validate();

        $usuario = new User([
            'name' => $input['name'],
            'email' => $input['email'],
            'telefono' => $input['telefono'],
            'direccion' => $input['direccion'],
            'password' => $input['password'],
        ]);

        // Todos los usuarios que se registran son clientes.
        $usuario->rol = 'cliente';

        $usuario->save();

        return $usuario;
    }
}
