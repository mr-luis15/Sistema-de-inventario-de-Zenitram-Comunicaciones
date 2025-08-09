<?php

namespace App\Http\Requests\Update;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class UpdateOrderRequest extends FormRequest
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



    protected function prepareForValidation(): void
    {
        $this->merge([
            'order' => $this->route('order'),
        ]);
    }




    public function rules(): array
    {
        return [
            'order' => [
                'required',
                function ($attribute, $order, $fail) {

                    if ($order->status != 'pendiente')
                    {
                        $fail('No puedes modificar este pedido por que ya fue procesado');
                        return;
                    }

                }
            ],
            'client_id' => ['required', 'integer', 'exists:users,id', function ($attribute, $value, $fail) {

                if (!User::where(['id' => $value, 'role' => 'Cliente'])->exists()) {
                    $fail('El cliente que escogiste para el pedido no cuenta con el estatus de cliente');
                }

            }],
            'products' => ['required', 'array', 'min:1'],
            'products.*.id' => ['required', 'integer', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'El cliente es obligatorio',
            'client_id.integer' => 'El cliente es obligatorio',
            'client_id.exists' => 'El cliente seleccionado no existe',
            'products.required' => 'No hay productos incluidos en el pedido',
            'products.array' => 'El producto es obligatorio',
            'products.*.id.required' => 'El producto es obligatorio',
            'products.*.id.integer' => 'El producto es obligatorio',
            'products.*.quantity.required' => 'El producto es obligatorio',
            'products.*.quantity.integer' => 'El producto es obligatorio',
            'products.*.quantity.min' => 'El producto es obligatorio'
        ];
    }
}
