<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Exception;
use App\Http\Requests\ChangePasswordRequest;

class ProfileController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('users.profile', compact('user'));
    }


    public function changeEmail() 
    {
        //
    }


    public function changePassword(ChangePasswordRequest $request)
    {
        $new_password = $request->input('new_password');
        $user = Auth::user();
        try {
            $user->password = Hash::make($new_password);

            if ($user->save()) {
                return response()->json([
                    'message' => 'Contraseña actualizada con exito',
                    'status' => 200
                ], 200);
            }

            return response()->json([
                'message' => 'Ha habido un error al cambiar la contraseña',
                'status' => 422
            ]);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Ha ocurrido un error: ' . $e->getMessage()
            ]);
        }
    }
}
