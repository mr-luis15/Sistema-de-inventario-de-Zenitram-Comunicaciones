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
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'digits:10', 'numeric', 'unique:users,phone'],
            'prefix' => ['required', 'max:4'],
            'status' => 'required',
                function ($attribute, $value, $fail) {
                    if (!in_array($value, ['Activo', 'No activo'])) {
                        $fail('El estatus solo puede ser "Activo" o "No activo"');
                    }
                },
            'role' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!in_array($value, ['Administrador', 'Colaborador', 'Cliente'])) {
                        $fail('El rol ' . strtolower($value) . ' no es valido');
                    }
                },
            ]

        ];
    }


    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligarotio',
            'email.required' => 'El correo es obligarotio',
            'phone.required' => 'El telefono es obligarotio',
            'prefix.required' => 'El prefijo telefonico es obligarotio',
            'role.required' => 'El rol es obligarotio',
            'status.required' => 'El estatus es obligarotio',
            'email.email' => 'El correo no esta en el formato de correo electronico',
            'email.unique' => 'Este correo electronico ya está registrado',
            'phone.unique' => 'Este telefono ya está registrado',
            'phone.digits' => 'El telefono debe de tener 10 digitos',
            'phone.numeric' => 'El telefono debe contener solo números'
        ];
    }
}
