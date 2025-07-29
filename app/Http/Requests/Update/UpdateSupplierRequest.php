<?php

namespace App\Http\Requests\Update;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupplierRequest extends FormRequest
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
        $supplierId = $this->route('supplier')?->id;

        return [
            'name' => ['required',
                Rule::unique('suppliers', 'name')->ignore($supplierId)
            ],
        'email' => [
                'required',
                'email',
                Rule::unique('suppliers', 'email')->ignore($supplierId)
            ],
            'phone' => [
                'required',
                'Integer',
                'digits:10',
                Rule::unique('suppliers', 'phone')->ignore($supplierId)
            ],
            'address' => 'nullable|max:255',
            'city' => 'nullable|max:100',
            'state' => 'nullable|max:100',
            'country' => 'nullable|max:100',
            'prefix' => 'nullable|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.unique' => 'El nombre ya esta registrado con otro proveedor.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El formato del correo electrónico es inválido.',
            'email.unique' => 'Este correo ya se encuentra registrado con otro proveedor.',
            'phone.digits' => 'El número de teléfono solo puede contener 10 caracteres.',
            'phone.unique' => 'Este telefono ya esta registrado con otro proveedor.',
            'address.max' => 'La dirección no puede exceder los 255 caracteres.',
            'city.max' => 'La ciudad no puede exceder los 100 caracteres.',
            'state.max' => 'El estado no puede exceder los 100 caracteres.',
            'country.max' => 'El país no puede exceder los 100 caracteres.',
            'prefix.max' => 'El prefijo no puede exceder los 10 caracteres.'
        ];
    }
}
