<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Order;
use App\Services\SaleService;
use Illuminate\Http\Request;
use App\Models\User;

class SaleController extends Controller
{

    /**
     * Indicar que la fecha de venta se marque como "en proceso" hasta que la vennta sea marcada
     * como aceptada y una vez que sea aceptada marcar la fecha de venta como now()
     */

    // Metodo para retornar la tabla de ventas
    public function index(Request $request)
    {
        $sales = Sale::query();

        if ($request->filled('search')) {
            $sales->where(function ($query) use ($request) {
                $query->where('sale_number', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('client')) {
            $sales->where('client_id', $request->client);
        }

        if ($request->filled('status')) {
            $sales->where('status', $request->status);
        }

        if ($request->filled('year'))
        {
            $sales->whereYear('created_at', $request->year);
        }

        if ($request->filled('month'))
        {
            $sales->whereMonth('created_at', $request->month);
        }

        // return response()->json($request);

        $clients = User::select('id', 'name')->where(['role' => 'Cliente'])->get();
        $sales = $sales->orderBy('id', 'desc')->paginate(5)->appends($request->query());
        // $total_profits_generated = SaleService::getTotalProfits();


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




        return view('modules.sales.sales', compact('sales', 'clients', 'years', 'months'));
    }







    /**
     * Obtener los años disponibles para el filtro
     */
    private function getAvailableYears()
    {
        // Obtener el año del primer movimiento
        $firstSale = Sale::orderBy('created_at', 'asc')->first();
        $startYear = $firstSale ? $firstSale->created_at->year : date('Y');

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










    // Metodo para retornar la vista de una venta en particular
    public function sale(Sale $sale)
    {
        return view('modules.sales.show', compact('sale'));
    }


    // Metodo para retornar una venta a traves de un pedido aprobado
    public function getSaleByOrder(Order $order)
    {
        $sale = $order->sale;
        return view('modules.sales.show', compact('sale'));
    }



    // Metodo para generar  uns factura
    public function generateInvoice(Sale $sale) 
    {
        // Metodo to generte a invoice
    }


    // Ests metodo será utilizado para obtener los datos y relaciones d euna venta para generar su factura
    public function getInvoiceData(Sale $sale)
    {
        $sale->load('client', 'details.product');
        return response()->json($sale);
    }



    // Get a sale
    public function show(Sale $sale)
    {
        $sale->load('client', 'details');
        return response()->json($sale);
    }


}
