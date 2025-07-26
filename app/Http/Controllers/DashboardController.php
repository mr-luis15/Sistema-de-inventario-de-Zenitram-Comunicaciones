<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id', 'desc')->get();
        $suppliers = Supplier::count();
        $products = Product::count();
        $services = Service::count();

        return view('modules.dashboard')->with([
            'users' => $users,
            'suppliers' => $suppliers,
            'products' => $products,
            'services' => $services
        ]);
    }
}
