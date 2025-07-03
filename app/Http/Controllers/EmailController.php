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


    public function sendEmail(EmailRequest $request) 
    {

    }
}
