<?php

namespace App\Http\Requests\Create;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class CreateServiceRequest extends FormRequest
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
            'client_id' => ['required',
                'integer',
                'exists:users,id',
                function ($attribute, $value, $fail) {

                    $user = User::find($value);

                    if ($user->role != 'Cliente') {
                        $fail('El cliente que escogisste no tiene el rol de cliente');
                    }

                }],
            'collaborator_id' => ['required', 'integer', 'exists:users,id', function ($attribute, $value, $fail) {

                $user = User::find($value);

                if ($user->role != 'Colaborador') {
                    $fail('El colaborador que escogiste no tiene el rol de colaborador');
                }

            }],
            'address' => 'required|string',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required|date_format:H:i',
            'client_observations' => 'nullable|string'
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'El cliente es obligatorio.',
            'client_id.integer' => 'El cliente debe ser un entero.',
            'client_id.exists' => 'El cliente seleccionado no existe.',
            'collaborator_id.required' => 'El collaborador es obligatorio.',
            'address.required' => 'La dirección ess obligatoria',
            'scheduled_date.required' => 'La fecha es obligatoria',
            'scheduled_date.date' => 'La fecha debe estar en el formato correcto',
        ];
    }
}
