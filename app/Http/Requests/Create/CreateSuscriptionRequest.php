<?php

namespace App\Http\Requests\Create;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\User;

class CreateSuscriptionRequest extends FormRequest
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
            'client_id' => [
                'required',
                'exists:users,id',
                Rule::unique('suscriptions', 'client_id')->where(function ($query) {
                    $query->whereIn('status', ['Activo', 'Suspendido'])->exists();
                }),
                function ($attribute, $value, $fail) {

                    $user = User::find($this->input('client_id'));
                    $status = $user->status;

                    if ($status != 'Activo') {
                        $fail('No puedes registrar una suscripción con este cliente ya que su estatus es ' . strtolower($status));
                    }
                }
            ],
            'plan_id' => 'required|exists:plans,id',
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'El cliente es obligatorio.',
            'client_id.exists' => 'El cliente seleccionado no existe.',
            'client_id.unique' => 'El cliente ya cuenta con un servicio registrado.',
            'plan_id.required' => 'El plan es obligatorio.',
            'plan_id.exists' => 'El plan seleccionado no existe.',
        ];
    }
}
