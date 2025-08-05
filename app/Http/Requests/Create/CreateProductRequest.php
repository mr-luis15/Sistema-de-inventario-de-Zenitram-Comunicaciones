<?php

namespace App\Http\Requests\Create;

use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:products,name',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|integer|exists:categories,id',
            'supplier_id' => 'required|integer|exists:suppliers,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del producto es obligatorio.',
            'name.unique' => 'Este nombre ya esta registrado en otro producto.',
            'price.required' => 'El precio del producto es obligatorio.',
            'price.numeric' => 'El precio del producto tiene que ser numerico.',
            'stock.required' => 'El stock del producto es obligatorio.',
            'stock.integer' => 'El stock del producto tiene que ser un entero.',
            'category_id.required' => 'La categoría del producto es obligatoria.',
            'supplier_id.required' => 'El proveedor del producto es obligatorio.',
            'category_id.integer' => 'La categoria es invalida',
            'supplier_id.integer' => 'El proveedor es invalido'
        ];
    }
}
