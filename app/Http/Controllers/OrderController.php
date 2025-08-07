<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateOrderRequest;
use App\Http\Requests\Update\UpdateStatusRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use App\Services\SaleService;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    // Métodos para devolver las vistas
    public function index()
    {
        $orders = Order::orderBy('id', 'desc')->paginate(5);
        return view('modules.orders.orders', compact('orders'));
    }

    public function order(Order $order)
    {
        return view('modules.orders.show', compact('order'));
    }


    public function create()
    {
        return view('modules.orders.create');
    }


    public function changeStatus(UpdateStatusRequest $request, Order $order)
    {
        $validated = $request->validated();
        $status = $validated['status'];


        if ($order->status !== 'pendiente') {
            $response = ['error' => true, 'message' => 'Este pedido ya fue procesado. No puedes modificarlo'];
            return response()->json($response , 200);
        }


        if ($status === 'rechazado') {

            $order->status = $status;
            $order->save();

            $response = [
                'message' => 'El pedido ha sido marcado como rechazado exitosamente',
                'error' => false,
                'status' => $status
            ];

            return response()->json($response , 200);
        }


        /**
         * SI llega hasta esta parte es
         * por que el estatus escogido es 'aprobado'
         */

        // Primero comprobaremos si hay suficiente stock
        $errors = [];

        foreach ($order->details as $detail) {

            $product = Product::find($detail->product_id);

            if ($product->stock < $detail->quantity) {
                $errors[$product->name] = ['El producto ' . $product->name . ' no cuenta con el stock suficiente'];

            };
        }

        if (count($errors) > 0) {
            $response = [
                'message' => 'No hay suficiente stock',
                'error' => true,
                'errors' => $errors
            ];

            return response()->json($response , 422);
        }


        // Intentaremos crear la venta
        $sale = SaleService::storeSaleFromOrder($order);

        if ($sale) {

            $order->status = $status;
            $order->accepted_at = now()->toDateString();
            $order->save();

            $response = [
                'message' => 'Se ha generado una venta exitosamente',
                'error' => false,
                'status' => $status
            ];
            return response()->json($response , 200);
        }

        $response = [
            'message' => 'No se ha podido generar la venta exitosamente',
            'error' => true
        ];

        return response()->json($response , 400);
    }



    public function delete(Order $order)
    {
        if ($order->delete()) {
            $message = 'Pedido eliminado correctamente';
            $error = false;
            $status = 200;
        } else {
            $message = 'Error al eliminar pedido';
            $error = true;
            $status = 400;
        }

        return response()->json([
            'message' => $message,
            'error' => $error,
        ], $status);
    }



    // Métodos de Api json
    public function store(CreateOrderRequest $request)
    {
        $validated = $request->validated();
        $order = OrderService::createOrder($validated);

        return response()->json([
            'error' => false,
            'message' => 'Orden registrada correctamente',
            'order' => $order
        ], 201);
    }
}
