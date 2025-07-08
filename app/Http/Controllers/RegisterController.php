<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{


    public function index(): View
    {
        return view('auth.register');
    }


    public function create(RegisterRequest $request)
    {

        $validate_data = $request->validated();

        $user = new User();
        $user->name = $validate_data['name'];
        $user->email = $validate_data['email'];
        $user->password = Hash::make($validate_data['password']);
        $user->phone = $validate_data['phone'];
        $user->prefix = $validate_data['prefix'];
        $user->role = 'Cliente';

        try {

            if ($user->save()) {

                return response()->json([
                    'message' => 'Usuario registrado con exito'
                ], 201);
            }

            return response()->json([
                'message' => 'No se pudo crear el usuario'
            ], 500);

        } catch (Exception $e) {

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
