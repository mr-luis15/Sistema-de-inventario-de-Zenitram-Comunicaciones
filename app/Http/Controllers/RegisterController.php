<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Exception;
use Illuminate\Contracts\View\View;

class RegisterController extends Controller
{

    
    public function index() : View 
    {
        return view('auth.register');
    }


    public function create(RegisterRequest $request) : String
    {
        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->phone = $request->phone;

        try {

            if ($user->save()) {
                return "Guardado con exito";
            }
            return "Huno un error";

        } catch (Exception $e) {

            return $e->getMessage();
        }

    }

}
