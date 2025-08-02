<?php

namespace App\Http\Requests\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSuscriptionRequest extends FormRequest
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
            'plan_id' => 'required|exists:plans,id',
            'status' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'plan_id.required' => 'No se seleccionó el plan.',
            'plan_id.exists' => 'El plan seleccionado no existe.',
            'status.required' => 'El status es obligatorio.'
        ];
    }
}
