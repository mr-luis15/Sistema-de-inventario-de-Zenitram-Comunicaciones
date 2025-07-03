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


    public function login(LoginRequest $request)
    {

        $credentials = $request->validated();
        $credentials['status'] = 1;

        /**
         * Attemp verifica en la tabla usuarios 
         * si estan las credenciales que le pasamos 
         */

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return redirect()->route('login');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login');
    }


    public function index() : View
    {
        return view('auth.login');
    }
}
