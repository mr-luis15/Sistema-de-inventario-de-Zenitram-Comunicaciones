<?php

namespace App\Http\Requests\Delete;

use Illuminate\Foundation\Http\FormRequest;

class DeleteSuscriptionRequest extends FormRequest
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
            'suscription' => $this->route('suscription'),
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
            'suscription' => [

                function ($attribute, $suscription, $fail)
                {
                    if ($suscription->status != 'Terminado')
                    {
                        $fail('No puedes eliminar una suscripción activa. Debes marcarla como terminada');
                    }
                }
            ]
        ];
    }

    /*
    public function messages(): array
    {
        return [
            'suscription.required' => 'No se recibió la suscripción'
        ];
    }
    */
}
