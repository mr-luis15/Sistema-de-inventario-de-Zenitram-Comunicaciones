<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailRequest;
use Illuminate\Http\Request;
use App\Models\User;

class EmailController extends Controller
{

    public function email()
    {
        $usersData = User::select('name', 'email', 'status')->get();
        return view('email.email', compact('usersData'));
    }


    public function userEmail(User $user)
    {
        return view('email.email', compact('user'));
    }



    /**
     * RECORDATORIO:
     * No usar las validaciones de request separadas e intentar hacer 
     * las mias propias en el controlador
     */

    public function changeEmail()
    {
        //
    }


    public function sendEmail(EmailRequest $request) {}
}
