<?php

namespace App\Http\Requests\Update;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class UpdateServiceRequest extends FormRequest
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
            'client_id' => ['required', 'integer', 'exists:users,id', function ($attribute, $value, $fail) {

                $user = User::find($value);

                if ($user->role != 'Cliente') {
                    $fail('El cliente que escogiste no tiene el rol de cliente');
                }

            }],
            'collaborator_id' => ['required', 'integer', 'exists:users,id', function ($attribute, $value, $fail) {

                $user = User::find($value);

                if ($user->role != 'Colaborador') {
                    $fail('El colaborador que escogiste no tiene el rol de colaborador');
                }

            }],
            'address' => 'required|string',
            'scheduled_at' => 'required|date',
            'status' => 'required',
            'observations' => 'nullable|string',
        ];
    }


    public function messages(): array
    {
        return [
            'client_id.required' => 'El cliente es obligatorio.',
            'client_id.exists' => 'El cliente seleccionado no existe.',
            'collaborator_id.required' => 'El collaborador es obligatorio.',
            'collaborator_id.exists' => 'El collaborador seleccionado no existe.',
            'address.required' => 'La direción es obligatoria.',
            'scheduled_at.required' => 'La fecha es obligatoria.',
            'scheduled_at.date' => 'La fecha programada debe estar en formato de fecha',
            'status.required' => 'El estado es obligatorio.',
            'observations.string' => 'Las observaciones es deben ser un texto',
        ];
    }
}
