<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class UpdateProductRequest extends FormRequest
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

        $productId = $this->route('product')?->id;

        return [
            'name' => [
                'required',
                Rule::unique('products')->ignore($productId)
            ],
            'description' => ['required'],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'integer', 'exists:categories,id'],
            'supplier' => ['required', 'integer', 'exists:suppliers,id']
        ];
    }


    public function messages()
    {

        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.unique' => 'Ya existe un producto con ese nombre.',
            'description.required' => 'La descripción es obligatoria.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric' => 'El precio debe ser un número.',
            'category.required' => 'La categoría es obligatoria.',
            'category.integer' => 'La categoría no es valida.',
            'category.exists' => 'La categoría seleccionada no existe.',
            'supplier.required' => 'El proveedor es obligatorio.',
            'supplier.integer' => 'El proveedor no es valido.',
            'supplier.exists' => 'El proveedor seleccionado no existe.'
        ];
    }
}
