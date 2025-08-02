<?php

namespace App\Http\Requests\Update;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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

        $userId = $this->route('user')->id;

        return [
            'id' => ['required',
                function ($attribute, $value, $fail) use ($userId)
                {
                    if ($userId === Auth::id())
                    {
                        $fail('No puedes cambiar el estado de tu propio usuario');
                    }
                }
            ],
            'name' => ['required', 'max:255'],
            'prefix' => ['required'],
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($userId)
            ],
            'role' => [
                'required',
                function ($attribute, $value, $fail)
                {
                    if (!in_array($value, ['Administrador', 'Colaborador', 'Cliente']))
                    {
                        $fail('El rol ' . strtolower($value) . ' no es valido');
                    }
                }
            ],
            'phone' => [
                'required',
                'digits:10',
                'integer',
                Rule::unique('users')->ignore($userId)
            ],
            'status' => [
                'required',
                function($attribute, $value, $fail)
                {

                    if (!in_array($value, ['Activo', 'No activo']))
                    {
                        $fail('El estatus no es valido');
                    }


                    $user = $this->route('user');
                    $userHaveActiveService = $user->suscriptions()
                        ->where('status', 'Activo')
                        ->orWhere('status', 'Suspendido')
                        ->exists();


                    if ($value === 'No activo' && $userHaveActiveService && $user->suscriptions()->count() > 0)
                    {
                        $fail(
                            'Este usuario tiene una suscripción no terminada.
                            No puedes cambiar su estatus hasta que la suscripción haya finalizado'
                        );
                    }
                }
            ]
        ];
    }


    public function messages() {
        return [
            'name.required' => 'El nombre e sun campo obligatorio',
            'name.max' => 'No puede tener mas de 255 caracteres',
            'prefix.required' => 'EL prefijo telefonico es obligatorio',
            'email.required' => 'El correo electronico es obligatorio',
            'email.email' => 'El correo debe tener el formato de un correo electronico ejemplo@dominio.com',
            'email.unique' => 'Este correo electronico ya está registrado con otro usuario',
            'phone.required' => 'El telefono es obligatorio',
            'phone.integer' => 'El telefono solo puede contener numeros',
            'phone.digits' => 'El telefono debe contener 10 digitos obligatoriamente',
            'phone.unique' => 'Este telefono ya esta registrado con otro usuario',
            'status.required' => 'El estatus del usuario es obligatorio'
        ];
    }
}
