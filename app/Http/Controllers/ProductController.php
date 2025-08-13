<?php

namespace App\Http\Controllers;

use App\Http\Requests\Create\CreateProductRequest;
use App\Http\Requests\Update\UpdateProductRequest;
use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query();

        if ($request->filled('search')) {
            $products->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('price', 'like', '%' . $request->search . '%')
                    ->orWhere('stock', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $products->where('category_id', $request->category);
        }

        if ($request->filled('supplier')) {
            $products->where('supplier_id', $request->supplier);
        }

        $categories = Category::select('id', 'name')->get();
        $suppliers = Supplier::select('id', 'name')->get();

        $products = $products->orderBy('id', 'desc')->paginate(5)->appends($request->query());

        return view('modules.products.products', compact('products', 'categories', 'suppliers'));
    }





    public function list(): JsonResponse
    {
        $products = Product::select('id', 'name', 'price', 'stock')->get();
        return response()->json($products);
    }








    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();
        $diferencia = $validated['stock'] - $product->stock;
        $actual_stock = $product->stock;


        if ($diferencia > 0) 
        {
            $cantidad = $diferencia;
            $type = InventoryMovement::TYPE_ENTRADA;
        } 
        else if ($diferencia < 0) 
        {
            $type = InventoryMovement::TYPE_SALIDA;
            $cantidad = abs($diferencia);
        }
        else 
        {
            $product->update($validated);

            $response = [
                'error' => false,
                'message' => 'Producto actualizado sin cambios en stock',
                'product' => $this->formatProductResponse($product)
            ];

            return response()->json($response, 200);
        }

        $product->update($validated);

        InventoryMovement::create([
            'product_id' => $product->id,
            'type' => $type,
            'quantity' => $cantidad,
            'stock_before' => $actual_stock,
            'stock_after' => $product->stock,
            'user_id' => Auth::id(),
            'reason' => InventoryMovement::REASON_AJUSTE,
            'movement_date' => now(),
        ]);


        return response()->json([
            'error' => false,
            'message' => 'Producto actualizado con éxito',
            'product' => $this->formatProductResponse($product)
        ], 200);
    }



    private function formatProductResponse(Product $product)
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'stock' => $product->stock,
            'price' => $product->price,
            'category' => $product->category->name ?? null,
            'supplier' => $product->supplier->name ?? null
        ];
    }









    public function show(Product $product)
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'stock' => $product->stock,
            'supplier_id' => $product->supplier?->id,
            'category_id' => $product->category?->id
        ]);
    }


    public function create(CreateProductRequest $request)
    {
        $validated = $request->validated();
        $validated['price'] = floatval($validated['price']);
        $userId = Auth::id();


        return DB::transaction(function () use ($validated, $userId) {

            $product = Product::create($validated);

            $movement = InventoryMovement::create([
                'product_id' => $product->id,
                'type' => InventoryMovement::TYPE_ENTRADA,
                'reason' => InventoryMovement::REASON_FIRST_ADD,
                'quantity' => $product->stock,
                'stock_before' => 0,
                'stock_after' => $product->stock,
                'user_id' => $userId
            ]);


            if ($product && $movement) {

                $response = [
                    'error' => false,
                    'message' => 'Producto creado con exito',
                    'product' => $this->formatProductResponse($product)
                ];

                return response()->json($response, 201);
            }

            $response = [
                'error' => true,
                'message' => 'Error al crear el producto'
            ];

            return response()->json($response, 500);
        });
    }


    public function delete(Product $product)
    {
        if ($product->sales()->count() > 0 || $product->orders()->count() > 0) {
            $response = [
                'error' => true,
                'message' => 'El producto tiene pedidos relacionados. No se puede eliminar'
            ];

            return response()->json($response, 400);
        }

        if ($product->stock !== 0) {
            $response = [
                'message' => 'No puedes eliminar un producto a menos que tenga un stock de CERO',
                'error' => true
            ];

            return response()->json($response, 400);
        }

        $result = $product->delete();

        if ($result) {

            InventoryMovement::create([
                'product_id' => $product->id,
                'movement_date' => now(),
                'reason' => 'Dado de baja',
                'quantity' => 0,
                'type' => InventoryMovement::TYPE_SALIDA,
                'stock_before' => $product->stock,
                'stock_after' => $product->stock,
                'user_id' => Auth::id()
            ]);


            $error = false;
            $message = 'Producto eliminado exitosamente';
            $status = 200;
        } else {
            $error = true;
            $message = 'Error al eliminar el producto';
            $status = 400;
        }

        return response()->json([
            'error' => $error,
            'message' => $message
        ], $status);
    }
}
