<?php

namespace App\Http\Requests\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePasswordRequest extends FormRequest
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
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'confirmed']
        ];
    }


    public function messages(): array
    {
        return [
            'current_password.current_password' => 'La contraseña actual no es correcta',
            'current_password.required' => 'No se recibió la contraseña actual',
            'new_password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
            'new_password.required' => 'No se recibió la nueva contraseña'
        ];
    }
}
