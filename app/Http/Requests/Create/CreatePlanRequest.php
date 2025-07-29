<?php

namespace App\Http\Requests\Create;

use Illuminate\Foundation\Http\FormRequest;

class CreatePlanRequest extends FormRequest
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
            'name' => ['required', 'unique:plans,name', 'max:255'],
            'description' => ['required'],
            'price' => ['required', 'numeric', 'gt:0'],
            'speed' => ['required', 'numeric', 'gt:0']
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre del plan es obligatorio.',
            'name.unique' => 'Ya hay un plan con este nombre. Escoge otro.',
            'name.max' => 'El nombre es demasiado largo. Debe contener maxico 255 caracteres.',
            'description.required' => 'La descripción del plan es obligatoria.',
            'price.required' => 'El precio del plan es obligatorio.',
            'price.numeric' => 'El precio del plan debe ser un numero.',
            'price.gt' => 'El precio del plan no puede ser menor a cero.',
            'speed.required' => 'La velocidad del plan es obligatorio.',
            'speed.numeric' => 'La velocidad del plan debe ser un numero.',
            'speed.gt' => 'La velocidad debe ser mayor a cero.'
        ];
    }
}
