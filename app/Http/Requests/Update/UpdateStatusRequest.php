<?php

namespace App\Http\Requests\Update;

use App\Services\OrderService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusRequest extends FormRequest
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
            'status' => ['required', 'string', function ($attribute, $value, $fail) {
                if (!in_array($value, ['aprobado', 'rechazado'])) {
                    $fail('El pedido solo puede tener un estatus aprobado o rechazado. Por favor ingresa un estatus valido para el pedido.');
                }
            }]
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'El status es obligatorio.',
            'status.string' => 'Este estatus no es valido'
        ];
    }
}
