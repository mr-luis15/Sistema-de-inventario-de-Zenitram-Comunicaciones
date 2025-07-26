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
        return view('modules.users.profile', compact('user'));
    }


    /**
     * RECORDATORIO:
     * No usar las validaciones de request separadas e intentar hacer 
     * las mias propias en el controlador
     */

    public function changePassword(ChangePasswordRequest $request)
    {

        $user = Auth::user();
        $new_password = $request->input('new_password');

        try {

            $user->password = Hash::make($new_password);

            if ($user->save()) {
                return response()->json([
                    'message' => 'Contraseña actualizada con exito',
                    'error' => false
                ], 200);
            }

            return response()->json([
                'message' => 'Ha habido un error al cambiar la contraseña',
                'error' => true
            ], 422);
            
        } catch (Exception $e) {

            return response()->json([
                'message' => 'Ha ocurrido un error: ' . $e->getMessage(),
                'error' => true
            ], 500);
        }
    }
}
