<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateUserRequest;
use App\Http\Requests\Delete\DeleteUserRequest;
use App\Http\Requests\Update\UpdateUserRequest;
use App\Models\User;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function index(): View
    {
        $users = User::orderBy('id', 'desc')->paginate(7);
        return view('modules.users.users', compact('users'));
    }






    public function list() : JsonResponse
    {
        $users = User::all();
        return response()->json($users);
    }




    public function client(User $client): View
    {
        return view('modules.users.client', compact('client'));
    }




    public function serarch(Request $request) : JsonResponse
    {
        $search = $request->input('search');
        $users = User::where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%")
            ->orWhere('status', 'like', "%{$search}%")
            ->orWhere('role', 'like', "%{$search}%")
            ->get();

        return response()->json($users);
    }






    // Este metodo será utilizado para intentar obtener los clientes que no tienen un servicio asignado
    public function clientsWithoutServices(): JsonResponse
    {
        $clients = User::where('role', 'cliente')->whereDoesntHave('suscriptions', function ($query) {
                $query->whereIn('status', ['activo', 'suspendido']);
            })
            ->get();

        return response()->json($clients);
    }






    public function clients(): JsonResponse
    {
        $clients = User::select('id', 'name')->where(['role' => 'cliente'])->get();
        return response()->json($clients);
    }


    public function collaborators(): JsonResponse
    {
        $collaborators = User::select('id', 'name')->where(['role' => 'colaborador'])->get();
        return response()->json($collaborators);
    }








    public function create(CreateUserRequest $request)
    {
        $validate = $request->validated();

        $validate['password'] = Hash::make('12345');
        $validate['email'] = strtolower($validate['email']);

        $user = User::create($validate);

        if ($user)
        {
            $message = 'El usuario ha sido registrado exitosamente';
            $error = false;
            $status = 201;
        } else
        {
            $message = 'Hubo un error inesperado. No se ha creado el usuario';
            $error = true;
            $status = 400;
            $user = null;
        }

        return response()->json([
            'message' => $message,
            'error' => $error,
            'user' => $user
        ], $status);

    }






    public function show(User $user): JsonResponse
    {
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'role' => $user->role,
            'email' => $user->email,
            'status' => $user->status,
            'phone' => $user->phone,
            'prefix' => $user->prefix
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

    public function delete(DeleteUserRequest $request, User $user): JsonResponse
    {
        $result = $user->delete();

        if ($result) {
            $error = false;
            $message = 'Usuario eliminado con exito';
            $status = 200;
        } else {
            $error = true;
            $message = 'Error al eliminar el usuario';
            $status = 400;
        }

        return response()->json([
            'error' => $error,
            'message' => $message,
            'status' => $status
        ], $status);
    }
}
