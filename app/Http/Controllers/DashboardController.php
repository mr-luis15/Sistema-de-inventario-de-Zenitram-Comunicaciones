<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::select('name','email','phone','role',)
        ->where('status', 'Activo')
        ->limit(3)
        ->orderBy('id', 'desc')
        ->get();

        $user_count = User::count();

        $suppliers = Supplier::count();

        return view('dashboard')->with([
            'users' => $users,
            'user_count' => $user_count,
            'suppliers' => $suppliers
        ]);
    }
}
