<?php

namespace App\Http\Requests\Update;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlanRequest extends FormRequest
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
            'name' => ['required', Rule::unique('plans')->ignore($this->route('plan')?->id)],
            'description' => ['required'],
            'price' => ['required', 'numeric'],
            'speed' => ['required', 'numeric', 'gt:0']
        ];
    }


    public function messages()
    {
        return [
            'name.required' => 'El nombre del plan es obligatorio.',
            'name.unique' => 'Ya hay un plan con este nombre.',
            'description.required' => 'La descripción es obligatoria.',
            'price.required' => 'El precio del plan es obligatorio.',
            'price.numeric' => 'El precio debe ser un número.',
            'speed.required' => 'El speed del plan es obligatorio.',
            'speed.numeric' => 'El speed debe ser un numero.',
            'speed.gt' => 'El speed debe ser mayor que 0.'
        ];
    }
}
