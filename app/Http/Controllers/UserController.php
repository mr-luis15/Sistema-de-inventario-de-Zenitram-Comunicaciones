<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use App\Models\User;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $users = User::select(
            'id',
            'name',
            'email',
            'prefix',
            'phone',
            'role',
            'status'
        )
            ->orderBy('id', 'desc')
            ->get();

        return view('users.index')->with([
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //$user = new User();

        // Validaciones de los datos

        $validateData = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'prefix' => 'required',
            //'password' => 'required',
            'role' => 'required',
            'status' => 'required'
        ]);

        //dd($validateData);

        return response()->json([
            $validateData
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'name' => $user->name,
            'role' => $user->role,
            'email' => $user->email,
            'status' => $user->status,
            'phone' => $user->phone,
            'prefix' => $user->prefix
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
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
        try {
            if ($user->delete()) {
                return response()->json([
                    'message' => 'Usuario eliminado exitosamente.'
                ], 200);
            }

            return response()->json([
                'message' => 'No se pudo eliminar al usuario'
            ], 400);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Hubo un error: ' . $e->getMessage()
            ], 500);
        }
    }
}
