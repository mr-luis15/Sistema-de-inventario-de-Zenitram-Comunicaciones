<?php

namespace App\Http\Requests\Create;

use Illuminate\Foundation\Http\FormRequest;

class CreateSupplierRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:suppliers,email',
            'phone' => 'unique:suppliers,phone|integer|digits:10',
            'address' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'prefix' => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del proveedor es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe ser una dirección válida.',
            'email.unique' => 'El correo electrónico ya está en uso.',
            'phone.integer' => 'El telefono debe ser un número entero.',
            'phone.digits' => 'El telefono debe contener 10 digitos',
            'phone.unique' => 'Este telefono ya esta registrado con otro proveedor',
            'country.required' => 'El país es obligatorio.',
            'state.required' => 'El estado es obligatorio.',
            'city.required' => 'La ciudad es obligatoria.',
            'prefix.required' => 'El prefijo es obligatorio.',
            'address.required' => 'El direccion es obligatoria.'
        ];
    }
}
