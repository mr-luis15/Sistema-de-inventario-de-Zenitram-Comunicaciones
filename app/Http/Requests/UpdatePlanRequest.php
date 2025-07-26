<?php

namespace App\Http\Requests;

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
            'price' => ['required', 'numeric']
        ];
    }


    public function messages()
    {
        return [
            'name.required' => 'El nombre del plan es obligatorio.',
            'name.unique' => 'Ya hay un plan con este nombre.',
            'description.required' => 'La descripción es obligatoria.',
            'price.required' => 'El precio del plan es obligatorio.',
            'price.numeric' => 'El precio debe ser un número.'
        ];
    }
}
