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

class UserController extends Controller
{

    public function index(): View
    {
        $users = User::select('id', 'name', 'email', 'prefix', 'phone', 'role', 'status')
            ->orderBy('id', 'desc')
            ->get();

        return view('users.index')->with([
            'users' => $users
        ]);
    }


    public function create(CreateUserRequest $request)
    {
        $user = new User();

        $validateData = $request->validated();

        $user->name = $validateData['name'];
        $user->email = strtolower($validateData['email']);
        $user->phone = $validateData['phone'];
        $user->prefix = $validateData['prefix'];
        $user->role = $validateData['role'];
        $user->status = $validateData['status'];
        $user->password = Hash::make('12345');

        $result = $user->save();

        try {

            if ($result) {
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

        $user->name = $validate['name'];
        $user->email = $validate['email'];
        $user->prefix = $validate['prefix'];
        $user->phone = $validate['phone'];
        $user->status = $validate['status'];
        $user->role = $validate['role'];

        try {

            $result = $user->update();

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

        } catch (Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error inesperado: ' . $e->getMessage(),
                'errors' => $e->getMessage()
            ], 500);
        }


        return response()->json([
            'user' => $user,
            'validate-data' => $validate
        ]);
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
                'message' => 'No puedes eliminar  tu propio usuario.',
                'error' => true
            ], 401);
        }

        try {
            
            if ($user->delete()) {
                return response()->json([
                    'message' => 'Usuario eliminado exitosamente.',
                    'error' => false
                ], 200);
            }

            return response()->json([
                'message' => 'No se pudo eliminar al usuario',
                'error' => true
            ], 400);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Hubo un error: ' . $e->getMessage(),
                'error' => true
            ], 500);
        }
    }
}
