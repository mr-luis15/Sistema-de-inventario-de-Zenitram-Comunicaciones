<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailRequest;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Supplier;

class EmailController extends Controller
{

    public function usersEmail()
    {
        $recivers = User::select('name', 'email', 'status')->get();
        return view('modules.mail.email')->with(['recivers' => $recivers, 'role' => 'Usuario']);
    }


    public function suppliersEmail()
    {
        $recivers = Supplier::select('name', 'email')->get();
        return view('modules.mail.email')->with(['recivers' => $recivers, 'role' => 'Proveedor']);
    }


    // public function supplierEmail();



    /**
     * RECORDATORIO:
     * No usar las validaciones de request separadas e intentar hacer 
     * las mias propias en el controlador
     */

    // public function changeEmail()
    // {
        
    // }


    // public function sendEmail(EmailRequest $request) {}
}
