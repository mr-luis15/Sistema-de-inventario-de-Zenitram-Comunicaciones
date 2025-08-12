<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InventoryMovements;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryMovements::with(['product', 'user']);

        if ($request->filled('start') && $request->filled('end')) {
            $query->whereBetween('movement_date', [$request->start, $request->end]);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $movements = $query->orderBy('movement_date', 'desc')->paginate(15);

        return view('inventory_movements.index', compact('movements'));
    }
}
