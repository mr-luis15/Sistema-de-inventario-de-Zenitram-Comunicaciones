<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Returns;
use App\Models\Sale;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $movements = InventoryMovement::query();

        // Filtros existentes
        if ($request->filled('product')) {
            $movements->where('product_id', $request->product);
        }

        if ($request->filled('sale')) {
            $movements->where('sale_id', $request->sale);
        }

        if ($request->filled('return')) {
            $movements->where('return_id', $request->return);
        }

        if ($request->filled('type')) {
            $movements->where('type', $request->type);
        }

        if ($request->filled('reason')) {
            $movements->where('reason', $request->reason);
        }

        // Nuevos filtros de fecha
        if ($request->filled('year')) {
            $movements->whereYear('movement_date', $request->year);
        }

        if ($request->filled('month')) {
            $movements->whereMonth('movement_date', $request->month);
        }

        // Obtener datos para los selects
        $products = Product::select('id', 'name')->get();
        $sales = Sale::select('id', 'sale_number')->get();
        $returns = Returns::select('id', 'return_number')->get();

        // Generar años disponibles (desde el primer movimiento hasta el año actual)
        $years = $this->getAvailableYears();

        // Meses del año
        $months = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre'
        ];

        $movements = $movements->orderBy('id', 'desc')->paginate(6)->appends($request->query());

        return view('modules.inventory.movements', compact('movements', 'products', 'sales', 'returns', 'years', 'months'));
    }

    /**
     * Obtener los años disponibles para el filtro
     */
    private function getAvailableYears()
    {
        // Obtener el año del primer movimiento
        $firstMovement = InventoryMovement::orderBy('movement_date', 'asc')->first();
        $startYear = $firstMovement ? $firstMovement->movement_date->year : date('Y');

        // Año actual
        $currentYear = date('Y');

        // Generar array de años desde el primer movimiento hasta el año actual
        $years = [];
        for ($year = $startYear; $year <= $currentYear; $year++) {
            $years[] = $year;
        }

        // Si no hay movimientos, al menos incluir el año actual
        if (empty($years)) {
            $years[] = $currentYear;
        }

        // Ordenar de forma descendente (años más recientes primero)
        return array_reverse($years);
    }
}
