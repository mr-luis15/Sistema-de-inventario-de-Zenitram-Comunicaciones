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

    public function index(Request $request)
    {
        $users = User::query();

        if ($request->filled('search')) {
            $users->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('prefix', 'like', '%' . $request->search . '%')
                    ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $users->where('status', $request->status);
        }

        if ($request->filled('role')) {
            $users->where('role', $request->role);
        }

        $users = $users->orderBy('id', 'desc')->paginate(5)->appends($request->query());

        return view('modules.users.users', compact('users'));
    }



    public function list(): JsonResponse
    {
        $users = User::all();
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

        if ($user) {
            $status = 201;
            $response = [
                'message' => 'El usuario ha sido registrado exitosamente',
                'error' => false,
                'user' => $user
            ];
        } else {
            $status = 400;
            $response = [
                'message' => 'Hubo un error al crear el usuario',
                'error' => false,
                'user' => $user
            ];
        }

        return response()->json($response, $status);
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
        $validate = $request->validated();
        $validate['email'] = strtolower($validate['email']);
        $result = $user->update($validate);

        if ($result) {
            $status = 200;
            $response = [
                'error' => false,
                'message' => 'Usuario actualizado con exito',
                'user' => $user
            ];

        } else {
            $status = 400;
            $response = [
                'error' => true,
                'message' => 'Hubo un error inesperado y no se actualizó el usuario',
            ];
        }

        return response()->json($response, $status);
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
        if ($user->forceDelete()) {

            $status = 200;
            $response = [
                'error' => false,
                'message' => 'Usuario eliminado correctamente',
            ];

        } else {
            $status = 400;
            $response = [
                'error' => true,
                'message' => 'Error al eliminar el usaurio',
            ];
        }

        return response()->json($response, $status);
    }






    // Collaborator

    public function getAssignedServices(User $collaborator)
    {
        $assignedServices = $collaborator->servicesAsCollaborator()->orderBy('id', 'desc')->paginate(5);
        return view('modules.services.collaborators.assigned-services', compact('assignedServices'));
    }
}
