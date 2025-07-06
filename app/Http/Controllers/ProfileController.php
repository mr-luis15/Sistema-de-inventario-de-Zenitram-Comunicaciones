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
    

    /**
     * RECORDATORIO:
     * No usar las validaciones de request separadas e intentar hacer 
     * las mias propias en el controlador
     */

    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $current_password = $request->input('current_password');
        $new_password = $request->input('new_password');
        $new_password_confirmation = $request->input('new_password_confirmation');


        $errors = false;
        $errors_current_password = [];
        $errors_new_password = [];

        if (is_null($current_password) || !Hash::check($current_password, $user->password)) 
        {
            $errors = true;
            $errors_current_password = ['current_password' => 'La contraseña actual no coincide'];
        }

        if ($new_password != $new_password_confirmation) 
        {
            $errors = true;
            $errors_new_password = ['new_password' => 'La nueva contraseña no coincide con la confirmacion'];
        }


        if ($errors) 
        {
            $all_errors = array_merge($errors_current_password, $errors_new_password);

            return response()->json([
                'status' => 'error',
                'errors' => $all_errors
            ], 422);
        }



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
            ], 422);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Ha ocurrido un error: ' . $e->getMessage()
            ], 500);
        }
    }
}
