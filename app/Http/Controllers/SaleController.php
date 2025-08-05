<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{

    /**
     * ndicar que la fecha de venta se marque como "en proceso" hasta que la vennta sea marcada
     * como aceptada y una vez que sea aceptada marcar la fecha de venta como now()
     */

    public function index()
    {
        $sales = Sale::orderBy('id', 'desc')->paginate(10);
        return view('modules.sales.sales', compact('sales'));
    }


    public function orders()
    {
        $sales = Sale::orderBy('id', 'desc')->paginate(10);
        return view('modules.sales.orders', compact('sales'));
    }



    public function store(Request $request) {

        /*
        $request->validate([
            'client_id' => 'required|exists:users,id',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required|exists:productos,id',
            'products.*.quiantity' => 'required|integer|min:1',
        ]);
        */

        return response()->json($request);

    }



    public function create()
    {
        return view('modules.sales.create');
    }
}
