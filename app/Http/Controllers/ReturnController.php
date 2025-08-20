<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateReturnRequest;
use App\Http\Requests\Update\UpdateStatusRequest;
use App\Models\InventoryMovement;
use App\Models\Returns;
use App\Models\Sale;
use Illuminate\Http\Request;
use App\Services\ReturnService;
use App\Models\Product;
use App\Models\SaleDetails;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\ReturnDetails;
use App\Models\User;


class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $returns = Returns::query();

        if ($request->filled('search')) {
            $returns->where('return_number', $request->input('search'));
        }


        if ($request->filled('client')) {
            $returns->where('client_id', $request->input('client'));
        }


        if ($request->filled('status')) {
            $returns->where('status', $request->input('status'));
        }


        $clients = User::select('id', 'name')->where('role', 'Cliente')->get();
        $returns = $returns->orderBy('id', 'desc')->paginate(5);


        // return response()->json($returns);


        return view('modules.returns.returns', compact('returns', 'clients'));
    }






    public function create(Request $request)
    {
        $saleSelected = null;

        if ($request->filled('number_sale')) {
            $saleSelected = Sale::where('sale_number', $request->number_sale)->first();
        }

        return view('modules.returns.create', compact('saleSelected'));
    }






    public function info(Returns $return)
    {
        $returns = Returns::paginate(5);
        return view('modules.returns.show', compact('return', 'returns'));
    }







    public function store(CreateReturnRequest $request)
    {
        $validated = $request->validated();
        $return = ReturnService::storeReturn($validated);

        if ($return) {

            $path = '/returns/return/' . $return->id;
            $status = 201;
            $response = [
                'error' => false,
                'message' => 'La devolución ha sido registrada con estatus PENDIENTE',
                'return' => $return,
                'path' => $path
            ];

            return response()->json($response, $status);
        }

        $status = 400;
        $response = [
            'error' => true,
            'message' => 'Ha habido un error inesperado'
        ];

        return response()->json($response, $status);
    }









    public function modifyStatus(UpdateStatusRequest $request, Returns $return)
    {
        $validated = $request->validated();
        $status = $validated['status'];

        // return response()->json($return->details[0]->saleDetail->product_id);


        if ($status === Returns::STATUS_APROBADO) {

            try {

                DB::transaction(function () use ($return) {

                    foreach ($return->details as $detail) {

                        $saleId = $return->sale_id;
                        $productId = $detail->saleDetail->product_id;
                        $product = Product::findOrFail($productId);


                        $soldQuantity = SaleDetails::where('sale_id', $saleId)->where('product_id', $productId)->value('quantity');


                        $saleDetailIds = SaleDetails::where('sale_id', $saleId)
                            ->where('product_id', $productId)
                            ->pluck('id');


                        $alreadyReturnedQuantity = ReturnDetails::whereHas('return', function ($query) use ($saleId, $return) {
                            $query->where('sale_id', $saleId)
                                ->where('status', 'aprobado')
                                ->where('id', '!=', $return->id);
                        })
                            ->whereIn('sale_details_id', $saleDetailIds)
                            ->sum('quantity_returned');



                        $newQuantity = $detail->quantity_returned;

                        if (($alreadyReturnedQuantity ?? 0) + $newQuantity > $soldQuantity) {
                            throw new \Exception(
                                "No se puede aprobar. La cantidad que queremos devolver del producto '{$product->name}' supera la cantidad vendida disponible."
                            );
                        }

                        InventoryMovement::create([
                            'return_id' => $return->id,
                            'user_id' => Auth::id(),
                            'product_id' => $product->id,
                            'type' => InventoryMovement::TYPE_ENTRADA,
                            'quantity' => $newQuantity,
                            'stock_before' => $product->stock,
                            'stock_after' => $product->stock + $newQuantity,
                            'reason' => InventoryMovement::REASON_DEVOLUCION,
                            'movement_date' => now()
                        ]);

                        $product->increment('stock', $newQuantity);
                    }


                    $return->update([
                        'status' => Returns::STATUS_APROBADO,
                        'approved_by' => Auth::id(),
                        'approved_at' => now(),
                    ]);
                });


                

                return response()->json([
                    'error'   => false,
                    'message' => 'Devolución aprobada correctamente.',
                ], 200);



            } catch (\Exception $e) {

                return response()->json([
                    'error'   => true,
                    'message' => $e->getMessage(),
                ], 422);
            }
        }

        if ($status === Returns::STATUS_RECHAZADO) {
            $return->update(['status' => $status]);

            return response()->json([
                'error'   => false,
                'message' => 'Devolución cancelada correctamente.',
                'status'  => $status
            ], 200);
        }

        return response()->json([
            'error'   => true,
            'message' => 'El estatus no es válido.'
        ], 400);
    }
}
