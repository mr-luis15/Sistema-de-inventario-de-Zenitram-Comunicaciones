<?php

namespace App\Services;

use App\Models\InventoryMovement;
use Illuminate\Support\Facades\Auth;
use App\Models\Sale;
use App\Models\Returns;
use App\Models\SaleDetails;
use App\Models\Product;
use App\Models\ReturnDetails;
use Illuminate\Support\Facades\DB;

class ReturnService
{
    public static function generateReturnNumber()
    {
        $last_id = Returns::max('id') + 1;
        $returnNumber = 'RETURN-' . str_pad($last_id, 6, '0', STR_PAD_LEFT);

        return $returnNumber;
    }






    public static function storeReturn($data)
    {
        return DB::transaction(function () use ($data) {

            $products = [];
            foreach ($data['products'] as $product) {
                if (intval($product['quantity']) !== 0) {
                    $products[] = ['id' => $product['id'], 'quantity' => $product['quantity']];
                }
            }

            $sale = Sale::findOrFail($data['sale_id']);

            $return = Returns::create([
                'return_number' => self::generateReturnNumber(),
                'sale_id' => $sale->id,
                'reason' => $data['reason'],
                'status' => Returns::STATUS_PENDIENTE,
            ]);

            $total = 0;

            foreach ($products as $product) {

                $saleDetail = SaleDetails::where('sale_id', $sale->id)->where('product_id', $product['id'])->first();
                $subtotal = intval($product['quantity']) * $saleDetail->unit_price;


                ReturnDetails::create([
                    'return_id' => $return->id,
                    'sale_details_id' => $saleDetail->id,
                    'quantity_returned' => $product['quantity'],
                    'unit_price' => $saleDetail->unit_price,
                    'subtotal' => $subtotal
                ]);

                $total += $subtotal;
            }

            $return->total = $total;
            $return->save();

            return $return;
        });
    }





    public function veirifyIfReturnIsValid($data)
    {
        // Verificar si no ha habido devoluciones aprobadas antes
        // que hayan reducido el numero de productos disponibles
        // para devolver

        $approvedReturns = Returns::where('sale_id', $data['sale_id'])
            ->where('status', Returns::STATUS_APROBADO);

        foreach ($approvedReturns as $approvedReturn) {

            //

        }
    }
}
