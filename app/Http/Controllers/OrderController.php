<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateOrderRequest;
use App\Http\Requests\Delete\DeleteOrderRequest;
use App\Http\Requests\Update\UpdateOrderRequest;
use App\Http\Requests\Update\UpdateStatusRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use App\Services\SaleService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Métodos para devolver las vistas

    public function index(Request $request)
    {
        $orders = Order::query();

        if ($request->filled('search')) {
            $orders->where(function ($query) use ($request) {
                $query->where('order_number', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('client')) {
            $orders->where('client_id', $request->client);
        }

        if ($request->filled('status')) {
            $orders->where('status', $request->status);
        }

        $clients = User::select('id', 'name')->where(['role' => 'Cliente'])->get();

        $orders = $orders->orderBy('id', 'desc')->paginate(5)->appends($request->query());

        return view('modules.orders.orders', compact('orders', 'clients'));
    }


    public function order(Order $order)
    {
        return view('modules.orders.show', compact('order'));
    }


    public function create()
    {
        return view('modules.orders.create');
    }


    public function edit(Order $order)
    {
        $order->load('details.product');
        return view('modules.orders.edit', compact('order'));
    }



    public function show(Order $order)
    {
        dd($order->sale);
    }





    public function update(UpdateOrderRequest $request, Order $order)
    {
        $validated = $request->validated();
        $order = OrderService::updateOrder($order, $validated);

        if ($order) {
            $response = [
                'message' => 'Se actualizó la venta',
                'error' => false,
                'order' => $order
            ];

        } else {
            $response = [
                'message' => 'HUbo un error',
                'error' => true
            ];
        }

        return response()->json($response);
    }






    public function changeStatus(UpdateStatusRequest $request, Order $order)
    {
        $status = $request->validated()['status'];


        if ($order->status !== 'pendiente') {
            $response = ['error' => true, 'message' => 'Este pedido ya fue procesado. No puedes modificarlo'];
            return response()->json($response, 200);
        }


        if ($status === 'rechazado') {

            $order->status = $status;
            $order->save();

            $response = [
                'message' => 'El pedido ha sido marcado como rechazado exitosamente',
                'error' => false,
                'status' => $status
            ];

            return response()->json($response, 200);
        }


        // Si la ejecución llega hasta aqui significa que el pedido
        // esta en visperas de ser aprobado y que cuenta con el
        // estatus de pendiente


        // 1. Primero comprobamos si los productos
        // tienen el stock suficiente para descontarse
        $errors = [];

        foreach ($order->details as $detail) {
            $product = Product::find($detail->product_id);

            if ($product->stock < $detail->quantity)
            {
                $errors[$product->name] = ['El producto ' . $product->name . ' no cuenta con el stock suficiente'];
            };
        }

        if (count($errors) > 0)
        {
            $response = [
                'message' => 'No hay suficiente stock en los productos',
                'error' => true,
                'errors' => $errors
            ];

            return response()->json($response, 422);
        }


        // 2. Intentaremos crear la venta
        $sale = SaleService::storeSaleFromOrder($order);

        if (!$sale)
        {
            $response = [
                'message' => 'No se ha podido generar la venta exitosamente',
                'error' => true
            ];

            return response()->json($response, 400);
        }


        $order->status = $status;
        $order->accepted_at = now()->toDateString();
        $order->save();

        $response = [
            'message' => 'Se ha generado una venta exitosamente',
            'error' => false,
            'status' => $status,
            'sale_id' => $sale->id
        ];

        return response()->json($response, 200);
    }



    public function delete(DeleteOrderRequest $request, Order $order)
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

        if ($order) {
            $status = 201;
            $response = [
                'message' => 'Pedido registrado correctamente',
                'error' => false,
                'order' => $order
            ];
        } else {
            $status = 400;
            $response = [
                'message' => 'Error al registrar pedido',
                'error' => true,
            ];
        }

        return response()->json($response , $status);
    }
}
