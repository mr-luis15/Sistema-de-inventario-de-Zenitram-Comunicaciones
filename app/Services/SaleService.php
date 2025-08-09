<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleDetails;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SaleService
{

    public static function getTotalProfits() 
    {
        $allSales = Sale::all();
        $total_profits_generated = 0;

        foreach ($allSales as $sale) {
            $total_profits_generated += $sale->total;
        }

        return $total_profits_generated;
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

                $product = Product::find($details->product_id);
                $product->stock = $product->stock - $details->quantity;
                $product->save();
            }

            return $sale;
        });
    }

}
