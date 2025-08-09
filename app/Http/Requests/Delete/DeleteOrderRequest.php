<?php

namespace App\Http\Requests\Delete;

use Illuminate\Foundation\Http\FormRequest;

class DeleteOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    protected function prepareForValidation(): void
    {
        $this->merge([
            'order' => $this->route('order'),
        ]);
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order' => [
                'required',
                function ($attribute, $order, $fail)
                {                    
                    if ($order->status != 'rechazado')
                    {
                        $fail('No puedes eliminar una orden pendiente o aprobada. Solo ordenes rechazadas');
                    }
                }
            ]
        ];
    }


    public function messages() : array
    {
        return [
            'order.required' => 'No se ha recibido la orden para eliminar'
        ];
    }
}
