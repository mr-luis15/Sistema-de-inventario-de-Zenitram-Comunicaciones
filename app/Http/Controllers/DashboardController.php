<?php

namespace App\Http\Controllers;

use App\Models\Suscription;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Product;

// Prueba de commit 
class DashboardController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id', 'desc')->paginate(5);
        $usersCount = User::count();
        $suppliers = Supplier::count();
        $products = Product::count();
        $suscriptions = Suscription::count();

        return view('modules.dashboard')->with([
            'users' => $users,
            'suppliers' => $suppliers,
            'products' => $products,
            'suscriptions' => $suscriptions,
            'usersCount' => $usersCount
        ]);
    }
}
