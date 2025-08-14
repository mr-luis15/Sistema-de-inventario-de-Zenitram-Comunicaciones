<?php

namespace App\Http\Requests\Create;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Sale;
use App\Models\SaleDetails;

class CreateReturnRequest extends FormRequest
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
        $sale = Sale::findOrFail($this->input('sale_id'));

        return [
            'sale_id' => 'required|exists:sales,id',
            'reason' => 'required|string',
            'products' => 'required|array|min:1',
            'products.*.id' => ['required', 'integer', 'exists:products,id', function ($attribute, $value, $fail) use ($sale) {

                    $productExistsInSaleDetails = SaleDetails::where(['sale_id' => $sale->id])->where(['product_id' => $value])->exists();

                    if (!$productExistsInSaleDetails) {
                        $fail('Uno de los productos no escogidos no esta asociado a la venta que seleccionaste');
                        return;
                    }
                }
            ],
            'products.*.quantity' => 'required|integer|min:0',
        ];
    }


    public function messages(): array
    {
        return [
            'sale_id.required' => 'El ID de la venta es obligatorio',
            'sale_id.exists' => 'La venta relacionada no existe',
            'reason.required' => 'Debes de incluir la razón de la devolución',
            'reason.string' => 'La razón de la devolución debe ser un texto',
            'products.*.id.required' => 'No se recibió uno de los productos',
            'products.*.id.integer' => 'El ID de los productos deben ser números',
            'products.*.id.exists' => 'Uno de los productos que solicitasde devolver no existe',
            'products.*.quantity.required' => 'La cantidad de los productos a devolver es obligatoria',
            'products.*.quantity.integer' => 'La cantidad de los productos a devolver deben ser numeros enteros',
            'products.*.quantity.min' => 'La cantidad de los productos a devolver no puede ser menor a cero'
        ];
    }
}
