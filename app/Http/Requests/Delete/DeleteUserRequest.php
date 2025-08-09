<?php

namespace App\Http\Requests\Delete;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DeleteUserRequest extends FormRequest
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
            'user' => $this->route('user'),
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
            'user' => [
                'required',

                function ($attribute, $user, $fail) {

                    if ($user->id === Auth::id())
                    {
                        $fail('No puedes eliminar tu propio usuario');
                    }


                    $status = $user->suscriptions()
                        ->where('status', 'Activo')
                        ->orWhere('status', 'Suspendido')
                        ->exists();

                    if ($status)
                    {
                        $fail('No puedes eliminar este cliente porque cuenta con una suscripción que no ha finalizado');
                    }

                }
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'user.required' => 'El usuario no se recibió'
        ];
    }
}
