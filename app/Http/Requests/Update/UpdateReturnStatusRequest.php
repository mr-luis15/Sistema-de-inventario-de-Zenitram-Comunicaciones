<?php

namespace App\Http\Requests\Update;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReturnStatusRequest extends FormRequest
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
            'status' => ['required', function ($attribute, $value, $fail) {

                if (!in_array($value, ['aprobado', 'no aprobado']))
                {
                    $fail('El estatus no es valido');
                }

            }]
        ];
    }


    public function messages() : array
    {
        return [
            'status.required' => 'El estatus no se recició.'
        ];
    }
}
