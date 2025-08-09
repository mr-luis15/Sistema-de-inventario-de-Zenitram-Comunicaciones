<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Order;
use App\Services\SaleService;
use Illuminate\Http\Request;

class SaleController extends Controller
{

    /**
     * Indicar que la fecha de venta se marque como "en proceso" hasta que la vennta sea marcada
     * como aceptada y una vez que sea aceptada marcar la fecha de venta como now()
     */

    // Metodo para retornar la tabla de ventas
    public function index()
    {
        $total_profits_generated = SaleService::getTotalProfits();
        $sales = Sale::orderBy('id', 'desc')->paginate(5);

        return view('modules.sales.sales', compact('sales', 'total_profits_generated'));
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
