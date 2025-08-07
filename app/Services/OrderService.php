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
        $last_id = Order::max('id') + 1;
        $orderNumber = 'PED-' . str_pad($last_id, 6, '0', STR_PAD_LEFT);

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

            foreach ($data['products'] as $item)
            {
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

}
