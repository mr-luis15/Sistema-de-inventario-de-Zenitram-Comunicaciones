<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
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
            'password' => ['required'],
            'phone' => ['digits:10', 'integer', 'unique:users,phone'],
            'email' => ['email', 'unique:users,email']
        ];
    }

    /**
     * Mensajes de respuesta
     */

     public function messages() : array
     {
        return [
            'name.required' => 'El nombre es obligatorio',
            'password.required' => 'La contraseña es obligatoria',
            'phone.integer' => 'El telefono no cuenta con numeros',
            'phone.unique' => 'Este telefono ya esta registrado',
            'phone.digits' => 'El telefono debe tener 10 digitos',
            'email.email' => 'El correo no tiene el formato de un correo electronico',
            'email.unique' => 'Este correo ya esta registrado'
        ];
     }
}
