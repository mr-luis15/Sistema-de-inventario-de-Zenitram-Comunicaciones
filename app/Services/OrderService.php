<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{

    public static function generateOrderNumber()
    {
        $last_order_number = Order::withTrashed()->max('id') ?? 0;
        $next_id = $last_order_number + 1;
        $orderNumber = 'PED-' . str_pad($next_id, 6, '0', STR_PAD_LEFT);

        return $orderNumber;
    }




    public static function createOrder($data)
    {
        return DB::transaction(function () use ($data) {

            $order = Order::create([
                'order_number' => self::generateOrderNumber(),
                'client_id' => $data['client_id']
            ]);

            $total = 0;

            foreach ($data['products'] as $item) {
                $product = Product::find($item['id']);
                $subtotal = $item['quantity'] * $product->price;
                $total += $subtotal;

                $order->details()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal
                ]);
            }

            $order->total = $total;
            $order->save();

            return $order;
        });
    }



    public static function updateOrder($order, $data)
    {
        return DB::transaction(function () use ($order, $data) {

            // 1. Primero eliminamos los detalles anteriores
            foreach ($order->details as $details) {
                $details->delete();
            }

            $total = 0;

            // 2. Ahora creamos los detalles nuevos en base 
            foreach ($data['products'] as $order_data) {
                $product = Product::find($order_data['id']);
                $subtotal = $order_data['quantity'] * $product->price;

                // Usar $order->details()->create Fucnionaria igual, 
                // ya que cuando usamos los parentesis en el metodo de 
                // las relaciones hacemos una consulta directa a la
                // tabla, en este caso creariamos un registro order_details 

                OrderDetails::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'unit_price' => $product->price,
                    'quantity' => $order_data['quantity'],
                    'subtotal' => $subtotal
                ]);

                $total += $subtotal;
            }

            // 3. Ahora actualizamos el clieente y el total de la venta
            $order->client_id = $data['client_id'];
            $order->total = $total;
            $order->save();

            return $order;
        });
    }
}
