<?php

namespace App\Services;

use App\Models\InventoryMovements;
use App\Models\Sale;
use App\Models\SaleDetails;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SaleService
{

    public static function getTotalProfits()
    {
        $profits = Sale::select('total')->where(['status' => 'pagada'])->get();
        return $profits->sum('total');
    }


    public static function generateSaleNumber()
    {
        $last_id = Sale::max('id') + 1;
        $saleNumber = 'VEN-' . str_pad($last_id, 6, '0', STR_PAD_LEFT);

        return $saleNumber;
    }


    public static function storeSaleFromOrder($order) {

        // Primero comprobamos si hay suficiente stock
        // de los productos para poder restarlo

        return DB::transaction(function() use($order) {

            $sale = Sale::create([
                'order_id' => $order->id,
                'client_id' => $order->client_id,
                'total' => $order->total,
                'payment_method' => 'Efectivo',
                'sale_number' => self::generateSaleNumber()
            ]);


            foreach ($order->details as $details) {

                SaleDetails::create([
                    'sale_id' => $sale->id,
                    'product_id' => $details->product_id,
                    'quantity' => $details->quantity,
                    'unit_price' => $details->unit_price,
                    'subtotal' => $details->subtotal
                ]);


                // Aqui hacemos la logica para registrar
                // el movimiento del inventario
                InventoryMovements::create([
                   'sale_id' => $sale->id,
                   'product_id' => $details->product_id,
                   'quantity' => $details->quantity,
                   'type' => 'salida',
                   'notes' => 'Salida de producto por venta generada: #' . $sale->sale_number
                ]);


                $product = Product::find($details->product_id);
                $product->decrement('stock', $details->quantity);
                $product->save();
            }

            return $sale;
        });
    }

}
