<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
//use Illuminate\Auth\Support\Authentication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Psy\TabCompletion\AutoCompleter;

class LoginController extends Controller
{

    /**
     * RECORDATORIO:
     * No usar las validaciones de request separadas e intentar hacer
     * las mias propias en el controlador
     */

    public function login(LoginRequest $request)
    {

        $credentials = $request->validated();


        /**
         * Attemp verifica en la tabla usuarios
         * si estan las credenciales que le pasamos
         */

        if (Auth::attempt($credentials)) {

            /**
             * Esto lo hace en automatico el metodo attemp, pero es
             * mejor tenerlo para mantener nosotros el control de la sesion
             * */

            // $request->session()->regenerate();

            $user = Auth::user();

            switch ($user->role) 
            {
                case 'Administrador':
                    return redirect()->route('dashboard');
                    break;

                case 'Colaborador':
                    return redirect()->route('my.assigned.services', ['collaborator' => $user->id]);
                    break;
            }
        }

        return redirect()->route('login');
    }


    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }


    public function index(): View
    {
        return view('modules.auth.login');
    }
}
