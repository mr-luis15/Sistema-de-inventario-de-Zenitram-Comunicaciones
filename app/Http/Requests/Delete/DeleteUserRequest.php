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

                    if ($user->id === Auth::id()) {
                        $fail('No puedes eliminar tu propio usuario');
                    }


                    if ($user->role === 'Cliente') {

                        $clientHaveASubscription = $user->suscriptions()->count() > 0;

                        if ($clientHaveASubscription)
                        {
                            $fail('No puedes eliminar este cliente porque tiene suscripciones relacionadas');
                        }


                        $userHaveOrders = $user->orders()->count() > 0;

                        if ($userHaveOrders) {
                            $fail('No puedes eliminar este usuario porque tiene pedidos relacionados');
                        }


                        $userHaveSales = $user->sales()->count() > 0;

                        if ($userHaveSales) {
                            $fail('No puedes eliminar este usuario porque tiene ventas relacionadas');
                        }


                        $userHaveServices = $user->services()->count() > 0;

                        if ($userHaveServices) {
                            $fail('No puedes eliminar este usuario porque tiene servicios relacionados');
                        }
                    }



                    if ($user->role === 'Colaborador') {
                        $collaboratorHaveAPendingService = $user->servicesAsCollaborator()
                            ->where(['status' => 'pendiente'])
                            ->orWhere(['status' => 'reprogramado'])
                            ->exists();

                        if ($collaboratorHaveAPendingService) {
                            $fail('No puedes eliminar a este colaborador puesto que tiene un servicio pendiente');
                            return;
                        }

                        if ($user->servicesAsCollaborator()->count() > 0) {
                            $fail('No puedes eliminar este colaborador porque tiene servicios asignados');
                            return;
                        }
                        return;
                    }

                    /*
                    $fail('Prueba si el usuario es administrador');
                    return;
                    */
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
