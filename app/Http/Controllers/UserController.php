<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Throwable;

class UserController extends Controller
{


    public function index(): View
    {
        $users = User::orderBy('id', 'desc')->get();
        return view('modules.users.users', compact('users'));
    }


    public function create(CreateUserRequest $request)
    {
        $validate = $request->validated();
        $validate['password'] = Hash::make('12345');
        $validate['email'] = strtolower($validate['email']);
        $user = User::create($validate);

        try {

            if ($user) {
                return response()->json([
                    'message' => 'Usuario agregado con exito',
                    'error' => false,
                    'user' => $user
                ], 201);
            }

            return response()->json([
                'message' => 'Usuario no creado',
                'error' => true
            ], 400);
        } catch (Exception $e) {

            return response()->json([
                'message' => 'Error inesparado: ' . $e->getMessage(),
                'error' => true
            ], 500);
        }
    }


    public function show(User $user): JsonResponse
    {
        return response()->json([
            'name' => $user->name,
            'role' => $user->role,
            'email' => $user->email,
            'status' => $user->status,
            'phone' => $user->phone,
            'prefix' => $user->prefix,
            'id' => $user->id
        ], 200);
    }


    public function update(UpdateUserRequest $request, User $user)
    {
        /**
         * Buscar la forma de devolver un json UNICAMENTE
         * con los datos que fueron actualizados
         */

        $validate = $request->validated();
        $validate['email'] = strtolower($validate['email']);
        $result = $user->update($validate);

        try {

            if ($result) {
                return response()->json([
                    'error' => false,
                    'message' => 'Usuario actualizado con exito',
                    'user' => $user
                ], 200);
            }

            return response()->json([
                'error' => true,
                'message' => 'Hubo un error inesperado y no se actualizó el usuario',
            ], 400);

        } catch (Throwable $e) {

            return response()->json([
                'error' => true,
                'message' => 'Error inesperado: ' . $e->getMessage(),
                'errors' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Usar este metodo unicamente despues de hacer ciertas validaciones
     * que confirmen que no tiene datos relacionados en otras trablas
     */
    public function destroy(User $user)
    {
        //
    }



    /**
     * findOrFail(): regresa una respuesta 404
     * si el usuario no existe o el objeto no se crea
     *
     * find(): regresa un objeto nulo, no una respuesta
     * y se puede validar de forma personalizada
     */

    public function delete(User $user): JsonResponse
    {
        if ($user->id === Auth::id()) {
            return response()->json([
                'error' => true,
                'message' => 'No se puede eliminar el usuario'
            ]);
        }

        $result = $user->delete();

        if ($result) {
            $error = false;
            $message = 'Usuario eliminado con exito';
        } else {
            $error = true;
            $message = 'Error al eliminar el usuario';
        }

        return response()->json([
            'error' => $error,
            'message' => $message,
        ]);
    }
}
