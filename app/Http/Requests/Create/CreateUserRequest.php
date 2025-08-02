<?php

namespace App\Http\Requests\Create;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['required', 'digits:10', 'numeric', 'unique:users,phone'],
            'prefix' => ['required', 'max:4'],
            'status' => 'required',

                function ($attribute, $value, $fail)
                {
                    if (!in_array($value, ['Activo', 'No activo']))
                    {
                        $fail('El estatus solo puede ser "Activo" o "No activo"');
                    }
                },

            'role' => [
                'required',

                function ($attribute, $value, $fail)
                {
                    if (!in_array($value, ['Administrador', 'Colaborador', 'Cliente']))
                    {
                        $fail('El rol ' . strtolower($value) . ' no es valido');
                    }
                },
            ]

        ];
    }


    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligatorio',
            'email.required' => 'El correo es obligatorio',
            'phone.required' => 'El teléfono es obligarotio',
            'prefix.required' => 'El prefijo telefonico es obligatorio',
            'role.required' => 'El rol es obligatorio',
            'status.required' => 'El estatus es obligatorio',
            'email.email' => 'El correo no esta en el formato de correo electrónico',
            'email.unique' => 'Este correo electrónico ya está registrado',
            'phone.unique' => 'Este teléfono ya está registrado',
            'phone.digits' => 'El teléfono debe de tener 10 digitos',
            'phone.numeric' => 'El teléfono debe contener solo números'
        ];
    }
}
