<?php

namespace App\Http\Requests\Delete;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Supplier;

class DeleteSupplierRequest extends FormRequest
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
            'supplier' => $this->route('supplier'),
        ]);
    }

    public function rules(): array
    {
        return [
            'supplier' => [
                'required',
                function($attribute, $supplier, $fail) {

                    if (!Supplier::where(['id' => $supplier->id])->exists()) {
                        $fail('El proveesor recibido no existe ');
                        return;
                    }

                    if ($supplier->products()->count() > 0) {
                        $fail('No puedes eliminar este proveedor porque tiene productos relacionados');
                    }
                }
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'supplier.required' => 'No se recibió el proveedor',
            // 'supplier.exists' => 'EL proveedor recibido no existe'
        ];
    }
}
